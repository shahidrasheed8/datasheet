<?php

namespace Tests\Feature;

use App\Models\Datasheet;
use App\Models\ProductModel;
use App\Models\User;
use App\Notifications\AccountApproved;
use App\Notifications\NewUserAwaitingApproval;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AccountApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['admin.admin_emails' => ['boss@example.com']]);
    }

    private function admin(): User
    {
        return User::factory()->create(['email' => 'boss@example.com']);
    }

    private function verificationLink(User $user): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
    }

    private function datasheetFor(User $user): Datasheet
    {
        $columns = array_diff(Schema::getColumnListing('product_models'), ['id', 'created_at', 'updated_at']);
        $product = ProductModel::create(array_merge(array_fill_keys($columns, '1'), ['product_code' => 'TEST-000']));

        return Datasheet::create([
            'client_name' => 'Client', 'project_name' => 'Project', 'date' => '2027-01-02',
            'fluid_value' => '998.23', 'flow_rate' => '10', 'temperature' => '+80°C',
            'position' => 'P1', 'quantity' => '1', 'model_id' => $product->id, 'user_id' => $user->id,
        ]);
    }

    public function test_admin_is_alerted_only_after_the_user_verifies_their_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'New User', 'email' => 'new@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertRedirect(route('verification.notice'));

        $user = User::firstWhere('email', 'new@example.com');
        $this->assertFalse($user->isApproved());
        Notification::assertSentTo($user, VerifyEmail::class);
        Notification::assertSentOnDemandTimes(NewUserAwaitingApproval::class, 0);

        $link = $this->verificationLink($user);
        $this->actingAs($user)->get($link)->assertRedirect();
        $this->actingAs($user->fresh())->get($link)->assertRedirect();

        Notification::assertSentOnDemandTimes(NewUserAwaitingApproval::class, 1);
        Notification::assertSentOnDemand(NewUserAwaitingApproval::class,
            fn ($n, $channels, $to) => $to->routes['mail'] === ['boss@example.com']);
        $this->actingAs($user->fresh())->get('/datasheet')->assertRedirect(route('approval.notice'));
    }

    public function test_approved_user_who_changes_address_does_not_alert_the_admin(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get($this->verificationLink($user))->assertRedirect();

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        Notification::assertNothingSent();
    }

    public function test_admin_cannot_approve_an_unverified_account(): void
    {
        Notification::fake();
        $user = User::factory()->pending()->unverified()->create();

        $this->actingAs($this->admin())->get('/admin')->assertOk()
            ->assertSee('E-mail non vérifié')->assertDontSee(route('admin.users.approve', $user));
        $this->post(route('admin.users.approve', $user))->assertRedirect()->assertSessionHas('status');

        $this->assertNull($user->fresh()->approved_at);
        Notification::assertNothingSent();
    }

    public function test_pending_user_is_blocked_until_approved(): void
    {
        $user = User::factory()->pending()->create();

        foreach (['/', '/dashboard', '/datasheet', '/pdf?id=1', '/allpdf', '/deleteDatasheet', '/cad/download/1/dwg'] as $url) {
            $this->actingAs($user)->get($url)->assertRedirect(route('approval.notice'));
        }
        $this->actingAs($user)->post('/storeDatasheet')->assertRedirect(route('approval.notice'));
        $this->actingAs($user)->get('/pending-approval')->assertOk()->assertSee('en attente de validation');
    }

    public function test_admin_approves_and_user_is_mailed_once(): void
    {
        Notification::fake();
        $admin = $this->admin();
        $user = User::factory()->pending()->create();

        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee(route('admin.users.approve', $user))->assertDontSee('x-app-layout');
        $this->actingAs($admin)->post(route('admin.users.approve', $user))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.users.approve', $user))->assertRedirect();

        Notification::assertSentToTimes($user, AccountApproved::class, 1);
        $this->actingAs($user->fresh())->get('/datasheet')->assertOk();
    }

    public function test_only_verified_admins_reach_the_admin_area(): void
    {
        $pending = User::factory()->pending()->create();
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->create())->post(route('admin.users.approve', $pending))->assertForbidden();

        // Registering with the admin's address is not enough.
        $fake = User::factory()->unverified()->create(['email' => 'boss@example.com']);
        $this->actingAs($fake)->get('/admin')->assertRedirect(route('verification.notice'));
        $this->assertNull($pending->fresh()->approved_at);
    }

    public function test_mails_render(): void
    {
        $user = User::factory()->pending()->create(['name' => '[click](http://evil.test)']);
        $html = (string) (new NewUserAwaitingApproval($user))->toMail($user)->render();
        $this->assertStringContainsString($user->email, $html);
        $this->assertStringNotContainsString('href="http://evil.test"', $html);
        $this->assertStringContainsString('validé', (string) (new AccountApproved)->toMail($user)->render());
    }

    public function test_pdf_and_cad_belong_to_the_owner_and_serve_the_library_file(): void
    {
        $owner = User::factory()->create();
        $sheet = $this->datasheetFor($owner);
        $cad = route('cad.download', ['id' => $sheet->id, 'format' => 'dwg']);

        $this->actingAs($owner)->get('/pdf?id='.$sheet->id)->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs($owner)->get($cad)->assertNotFound();

        $this->app->useStoragePath($dir = sys_get_temp_dir().'/dbbuilder-cad-'.uniqid());
        File::ensureDirectoryExists($dir.'/app/cad');
        File::put($dir.'/app/cad/TEST-000.dwg', 'drawing');
        try {
            $this->assertSame(['dwg'], array_keys($sheet->product_model->cadFiles()));
            $this->actingAs($owner)->get($cad)->assertOk()->assertDownload('TEST-000.dwg');
            $other = User::factory()->create();
            $this->actingAs($other)->get($cad)->assertNotFound();
            $this->actingAs($other)->get('/pdf?id='.$sheet->id)->assertNotFound();
        } finally {
            File::deleteDirectory($dir);
        }
    }
}
