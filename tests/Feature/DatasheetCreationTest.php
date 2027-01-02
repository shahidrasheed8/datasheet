<?php

namespace Tests\Feature;

use App\Models\Datasheet;
use App\Models\ProductModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatasheetCreationTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $overrides = []): array
    {
        $columns = array_diff(Schema::getColumnListing('product_models'), ['id', 'created_at', 'updated_at']);
        $product = ProductModel::create(array_fill_keys($columns, '1'));

        return array_merge([
            'client_name' => 'Client', 'project_name' => 'Projet', 'date' => '2027-01-02',
            'fluid_value' => '998.23', 'flow_rate' => '12,5', 'temperature' => '+80°C',
            'position' => 'P1', 'quantity' => '1', 'model_id' => $product->id,
        ], $overrides);
    }

    public function test_decimal_comma_is_accepted_and_the_pdf_link_is_shown(): void
    {
        $this->actingAs(User::factory()->create())->followingRedirects()
            ->post('/storeDatasheet', $this->form())
            ->assertOk()
            ->assertSee('La fiche technique a été créée.')
            ->assertSee('Ouvrir le PDF');

        $sheet = Datasheet::sole();
        $this->assertSame('12.5', $sheet->flow_rate);
        $this->get('/pdf?id='.$sheet->id)->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_all_pdfs_download_as_one_file(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/storeDatasheet', $this->form());
        $this->post('/storeDatasheet', $this->form());

        $response = $this->get('/allpdf')->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->streamedContent());
    }

    public function test_invalid_form_explains_why_nothing_was_created(): void
    {
        $this->actingAs(User::factory()->create())->from('/datasheet')->followingRedirects()
            ->post('/storeDatasheet', $this->form(['flow_rate' => 'abc', 'model_id' => 9999]))
            ->assertSee("La fiche technique n'a pas été créée", false)
            ->assertSee('Veuillez saisir un nombre (ex. : 12,5).');

        $this->assertSame(0, Datasheet::count());
    }

    public function test_page_warns_when_there_are_no_products(): void
    {
        $this->actingAs(User::factory()->create())->get('/datasheet')
            ->assertSee("Aucun modèle n'est enregistré", false);
    }
}
