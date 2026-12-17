<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\SaleMode;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
    }

    public function test_home_lists_the_four_machine_categories_in_german(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Professionelle Maschinen für Forstwirtschaft, Holzverarbeitung und Industrie', false)
            ->assertSee('Entdecken Sie leistungsstarke Maschinen und professionelle Ausrüstung für Ihre Anforderungen.', false)
            ->assertSee('Maschinen entdecken', false)
            ->assertSee('Angebot anfordern', false)
            ->assertSee('Holzspalter', false)
            ->assertSee('Holzhäcksler', false)
            ->assertSee('Sägespaltautomaten', false)
            ->assertSee('Diesel Stromerzeuger', false)
            ->assertSee('Lieferung nach Deutschland', false)
            ->assertSee('styles.css', false)
            ->assertSee('Derzeit sind keine Maschinen veröffentlicht.', false)
            ->assertSee('icon-Box', false);
    }

    public function test_home_shows_empty_zones_when_no_category_or_product_exists(): void
    {
        Category::query()->delete();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Noch keine Kategorien veröffentlicht.', false)
            ->assertSee('Derzeit sind keine Maschinen veröffentlicht.', false)
            ->assertSee('catalog-empty', false);
    }

    public function test_category_pages_are_reachable_and_empty_without_a_catalog(): void
    {
        foreach (['holzspalter', 'holzhacksler', 'saegespaltautomaten', 'diesel-stromerzeuger'] as $slug) {
            $this->get('/'.$slug)
                ->assertOk()
                ->assertSee('In dieser Kategorie sind derzeit keine Maschinen veröffentlicht.', false);
        }
    }

    public function test_diesel_category_does_not_offer_wood_capacity_filters(): void
    {
        $category = Category::query()->where('slug', 'diesel-stromerzeuger')->firstOrFail();
        Product::factory()->for($category)->create([
            'name' => 'Aggregat Nord',
            'description' => 'Industrielles Dieselaggregat für den Betrieb.',
            'technical_notes' => 'Stationärer Einsatz.',
            'work_capacity' => '20 t',
            'motorization' => 'diesel',
        ]);

        $this->get(route('categories.show', $category))
            ->assertOk()
            ->assertDontSee('Verarbeitungskapazität', false)
            ->assertDontSee('>Antrieb<', false)
            ->assertSee('Aggregat Nord', false);
    }

    public function test_brand_and_price_filters_limit_the_category(): void
    {
        $category = Category::query()->where('slug', 'holzspalter')->firstOrFail();

        Product::factory()->for($category)->create([
            'name' => 'Spalter Alpha',
            'brand' => 'Forstline',
            'price_gross_cents' => 100000,
        ]);
        Product::factory()->for($category)->create([
            'name' => 'Spalter Beta',
            'brand' => 'Alpenwerk',
            'price_gross_cents' => 500000,
        ]);

        $this->get(route('categories.show', $category).'?brand=Forstline')
            ->assertOk()
            ->assertSee('Spalter Alpha', false)
            ->assertDontSee('Spalter Beta', false);

        $this->get(route('categories.show', $category).'?price_max=2000')
            ->assertOk()
            ->assertSee('Spalter Alpha', false)
            ->assertDontSee('Spalter Beta', false);
    }

    public function test_product_page_shows_the_german_price_and_the_quote_action(): void
    {
        $category = Category::query()->where('slug', 'holzspalter')->firstOrFail();
        $product = Product::factory()->for($category)->create([
            'name' => 'Spalter Gamma',
            'slug' => 'spalter-gamma',
            'description' => 'Hydraulischer Spalter für den gewerblichen Einsatz.',
            'price_gross_cents' => 123456,
            'price_net_cents' => 103745,
            'sale_mode' => SaleMode::Quote,
        ]);

        $this->get(route('products.show', [$category, $product]))
            ->assertOk()
            ->assertSee('1.234,56 €', false)
            ->assertSee('1.037,45 €', false)
            ->assertSee('In den Warenkorb', false)
            ->assertSee('application/ld+json', false)
            ->assertDontSee('"offers"', false);
    }

    public function test_buyable_product_links_to_a_purchase_inquiry(): void
    {
        $category = Category::query()->where('slug', 'holzspalter')->firstOrFail();
        $product = Product::factory()->for($category)->create(['slug' => 'spalter-kauf']);
        $product->images()->create([
            'path' => 'images/catalog/holzspalter.jpg',
            'alt' => 'Spalter',
            'sort_order' => 1,
        ]);

        $this->get(route('products.show', [$category, $product]))
            ->assertOk()
            ->assertSee('In den Warenkorb', false)
            ->assertSee('"@type":"Offer"', false);
    }

    public function test_unpublished_products_are_not_public(): void
    {
        $category = Category::query()->where('slug', 'holzspalter')->firstOrFail();
        $product = Product::factory()->for($category)->unpublished()->create(['slug' => 'verborgen']);

        $this->get(route('products.show', [$category, $product]))->assertNotFound();
    }

    public function test_contact_inquiry_is_stored(): void
    {
        $this->post(route('inquiries.store'), [
            'type' => 'contact',
            'name' => 'Hans Keller',
            'email' => 'hans@example.com',
            'message' => 'Bitte um technische Beratung.',
        ])->assertRedirect();

        $this->assertDatabaseHas(Inquiry::class, [
            'email' => 'hans@example.com',
            'type' => 'contact',
            'locale' => 'de',
        ]);
    }

    public function test_sitemap_lists_categories_and_merchant_feed_stays_empty_without_products(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('categories.show', 'holzspalter'), false);

        $this->get(route('merchant'))
            ->assertOk()
            ->assertDontSee('<item>', false);

        $this->get(route('robots'))
            ->assertOk()
            ->assertSee(route('sitemap'), false);
    }

    public function test_merchant_feed_includes_only_a_complete_buyable_product(): void
    {
        $category = Category::query()->where('slug', 'diesel-stromerzeuger')->firstOrFail();
        $product = Product::factory()->for($category)->create([
            'name' => 'Aggregat Süd',
            'slug' => 'aggregat-sued',
            'description' => 'Dreiphasiges Dieselaggregat für den Betrieb.',
            'price_gross_cents' => 2500000,
        ]);
        $product->images()->create([
            'path' => 'images/catalog/diesel-stromerzeuger.jpg',
            'alt' => 'Aggregat',
            'sort_order' => 1,
        ]);

        $this->get(route('merchant'))
            ->assertOk()
            ->assertSee('Aggregat Süd', false)
            ->assertSee('25000.00 EUR', false)
            ->assertSee(route('products.show', [$category, $product]), false)
            ->assertDontSee('<g:shipping>', false);
    }

    public function test_required_legal_pages_are_linked_and_describe_the_shop(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('AGB und Kundeninformationen', false)
            ->assertSee('Widerrufsbelehrung', false)
            ->assertSee('Datenschutzerklärung', false)
            ->assertSee(route('pages.agb'), false)
            ->assertSee(route('pages.widerruf'), false)
            ->assertSee(route('pages.datenschutz'), false);

        $this->get(route('pages.agb'))
            ->assertOk()
            ->assertSee('AGB und Kundeninformationen', false)
            ->assertSee('Kaufanfrage', false)
            ->assertDontSee('DE123', false);

        $this->get(route('pages.widerruf'))
            ->assertOk()
            ->assertSee('14 Tagen', false)
            ->assertSee('gewerbliche Tätigkeit', false);

        $this->get(route('pages.datenschutz'))
            ->assertOk()
            ->assertSee('Bestellnummer', false)
            ->assertSee('Anwendungsdatenbank', false);
    }

    public function test_impressum_lists_missing_legal_data_without_inventing_it(): void
    {
        $this->get(route('pages.impressum'))
            ->assertOk()
            ->assertSee('USt-IdNr.', false)
            ->assertSee('Handelsregister', false)
            ->assertSee('logo-abruzzo-light.png', false)
            ->assertSee('styles.css', false)
            ->assertSee('bg-main-26', false)
            ->assertDontSee('DE123', false)
            ->assertDontSee('IT123', false);
    }
}
