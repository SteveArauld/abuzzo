<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Product;
use Database\Seeders\ProductCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ProductCatalogSeeder::class);
    }

    public function test_home_shop_and_checkout_pages_render_the_imported_catalog(): void
    {
        $product = Product::query()->where('sku', 'DPX-33900')->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Abruzzo Macchine SRL', false)
            ->assertSee('styles.css', false)
            ->assertSee('Professionelle Maschinen für Forstwirtschaft, Holzverarbeitung und Industrie', false)
            ->assertSee('Maschinen entdecken', false)
            ->assertSee($product->name, false)
            ->assertDontSee('Holzspalter 30t HS-30PE PRO', false)
            ->assertDontSee('Headphone', false)
            ->assertDontSee('Loose Fit Tee', false);

        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('Maschinenkatalog — Abruzzo Macchine SRL', false)
            ->assertSee($product->name, false)
            ->assertSee('output/products/', false);

        $this->get(route('products.show', [$product->category, $product]))
            ->assertOk()
            ->assertSee($product->name, false)
            ->assertSee('1.350,00 €', false)
            ->assertSee('output/products/dpx-nl/dpx-cj164c-13-5-kva-lichtmaschine-dpx-33900/1.jpg', false)
            ->assertSee('Technische Daten', false);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Kasse — Abruzzo Macchine SRL', false);

        $this->get('/produkt/schorr-holzspalter-30t-hs-30pe-pro')
            ->assertNotFound();
    }

    public function test_imported_products_appear_in_the_category_from_the_catalog_label(): void
    {
        $splitter = Product::query()->where('sku', '12895')->firstOrFail();
        $chipper = Product::query()->where('sku', '13502')->firstOrFail();
        $generator = Product::query()->where('sku', 'DPX-33900')->firstOrFail();
        $processor = Product::query()->where('sku', 'LUMAG SSA50020PROEZ')->firstOrFail();

        $this->assertSame('holzspalter', $splitter->category->slug);
        $this->assertSame('holzhacksler', $chipper->category->slug);
        $this->assertSame('diesel-stromerzeuger', $generator->category->slug);
        $this->assertSame('saegespaltautomaten', $processor->category->slug);

        $this->get(route('categories.show', 'holzhacksler'))
            ->assertOk()
            ->assertSee($chipper->name)
            ->assertDontSee('In dieser Kategorie sind derzeit keine Maschinen veröffentlicht.');

        $this->get(route('categories.show', 'diesel-stromerzeuger'))
            ->assertOk()
            ->assertSee($generator->name)
            ->assertDontSee('In dieser Kategorie sind derzeit keine Maschinen veröffentlicht.');

        $this->get(route('categories.show', 'holzspalter'))
            ->assertOk()
            ->assertSee($splitter->name);

        $this->get(route('categories.show', 'saegespaltautomaten'))
            ->assertOk()
            ->assertSee($processor->name);
    }

    public function test_shop_search_limits_the_catalog_to_matching_machines(): void
    {
        $this->get(route('shop', ['q' => 'DPX-33900']))
            ->assertOk()
            ->assertSee('DPX CJ164C', false)
            ->assertDontSee('TS INDUSTRIE', false);
    }

    public function test_quote_request_for_an_imported_product_is_stored(): void
    {
        $product = Product::query()->where('sku', 'DPX-33900')->firstOrFail();

        $this->post(route('inquiries.store'), [
            'type' => 'quote',
            'product_id' => $product->id,
            'name' => 'Hans Keller',
            'email' => 'hans@example.com',
            'message' => 'Bitte um ein Angebot für diesen Stromerzeuger.',
        ])->assertRedirect();

        $this->assertDatabaseHas(Inquiry::class, [
            'email' => 'hans@example.com',
            'product_id' => $product->id,
            'type' => 'quote',
        ]);
    }
}
