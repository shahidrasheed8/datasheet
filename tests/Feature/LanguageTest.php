<?php

namespace Tests\Feature;

use App\Models\Datasheet;
use App\Models\ProductModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_is_french_until_another_language_is_chosen(): void
    {
        $this->get('/login')->assertSee('Mot de passe')->assertSee('<html lang="fr">', false);
        $this->from('/login')->get('/language/es')->assertRedirect('/login')->assertCookie('locale', 'es');
        $this->withCookie('locale', 'es')->get('/login')->assertSee('Contraseña');
        $this->app->setLocale('fr');
        $this->withCookie('locale', '../../x')->get('/login')->assertSee('Mot de passe');
        $this->get('/language/xx')->assertNotFound();
    }

    public function test_pdf_language_is_independent_of_the_site_language(): void
    {
        $user = User::factory()->create();
        $columns = array_diff(Schema::getColumnListing('product_models'), ['id', 'created_at', 'updated_at']);
        $product = ProductModel::create(array_merge(array_fill_keys($columns, '1'), ['body_material' => 'Cast Iron']));
        $sheet = Datasheet::create([
            'client_name' => 'C', 'project_name' => 'P', 'date' => '2027-01-02', 'fluid_value' => '998.23', 'flow_rate' => '10',
            'temperature' => '+80°C', 'position' => 'P1', 'quantity' => '1', 'model_id' => $product->id, 'user_id' => $user->id,
        ]);

        $html = '';
        view()->composer('pdf', function () use (&$html) {
            $html = app()->getLocale();
        });
        $this->actingAs($user)->get("/pdf?id={$sheet->id}&lang=de")->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertSame('de', $html);

        $this->app->setLocale('de');
        $this->view('pdf', ['data' => $sheet])->assertSee('Werkstoffe')->assertSee('Gusseisen')->assertDontSee('pdf.');
    }

    public function test_every_language_has_every_text(): void
    {
        // Laravel's own keys such as auth.password live in their own files.
        $code = collect([...File::allFiles(resource_path('views')), ...File::allFiles(app_path())])
            ->reject(fn ($f) => in_array($f->getFilename(), ['bootstrap.blade.php', 'welcome.blade.php', 'h.blade.php', 'main.blade.php']))
            ->map(fn ($f) => $f->getContents())->implode("\n");
        preg_match_all('/__\(\s*(?:\'((?:\\\\.|[^\'\\\\])*)\'|"((?:\\\\.|[^"\\\\])*)")/', $code, $m);
        $used = collect($m[1])->zip($m[2])->map(fn ($p) => stripslashes($p[0] ?: $p[1]))->unique()
            ->reject(fn ($key) => str_starts_with($key, 'auth.'));
        $pdfKeys = array_keys(Arr::dot(require lang_path('fr/pdf.php')));

        foreach (array_keys(config('locales')) as $locale) {
            $json = json_decode(File::get(lang_path("$locale.json")), true);
            $pdf = Arr::dot(require lang_path("$locale/pdf.php"));
            $this->assertSame($pdfKeys, array_keys($pdf), $locale);
            foreach ($used as $key) {
                $known = str_starts_with($key, 'pdf.') ? ($key === 'pdf.terms' || isset($pdf[substr($key, 4)])) : isset($json[$key]);
                $this->assertTrue($known, "$locale is missing: $key");
            }
        }
    }
}
