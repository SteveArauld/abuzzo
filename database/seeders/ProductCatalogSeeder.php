<?php

namespace Database\Seeders;

use App\Availability;
use App\Models\Category;
use App\Models\Product;
use App\SaleMode;
use App\Support\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $path = public_path('output/products.json');

        if (! is_file($path)) {
            throw new RuntimeException('Le catalogue public/output/products.json est introuvable.');
        }

        /** @var mixed $items */
        $items = json_decode((string) file_get_contents($path), true);

        if (! is_array($items)) {
            throw new RuntimeException('Le catalogue public/output/products.json est illisible.');
        }

        Product::query()->delete();

        $categories = Category::query()->get()->keyBy('slug');
        $seenSkus = [];

        foreach ($items as $item) {
            if (! is_array($item) || ! is_string($item['name'] ?? null)) {
                continue;
            }

            $category = $categories->get($this->categorySlug($item));

            if (! $category instanceof Category) {
                continue;
            }

            $sku = $this->limited($item['sku'] ?? null) ?: Str::slug($item['name']);

            if (isset($seenSkus[$sku])) {
                continue;
            }

            $seenSkus[$sku] = true;
            $specs = $this->specs($item['specs'] ?? []);
            $price = is_numeric($item['price'] ?? null) ? (float) $item['price'] : null;
            $gross = $price !== null ? Money::eurosToCents($price) : null;
            $availability = $this->availability($item['availability'] ?? null);
            $description = $this->text($item['description'] ?? null);

            $product = Product::query()->updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'name' => Str::limit(trim($item['name']), 255, ''),
                    'slug' => $this->uniqueSlug($item['name'], $sku),
                    'brand' => $this->brand($item),
                    'price_gross_cents' => $gross,
                    'price_net_cents' => $gross !== null ? (int) round($gross / 1.19) : null,
                    'tax_rate' => $gross !== null ? 19 : null,
                    'currency' => is_string($item['currency'] ?? null) && $item['currency'] !== '' ? $item['currency'] : 'EUR',
                    'description' => $description,
                    'technical_notes' => null,
                    'specs' => $specs === [] ? null : $specs,
                    'power' => $this->spec($specs, ['Leistung']) ?? $this->matchedPower($item['name']),
                    'dimensions' => $this->spec($specs, ['L x B x H', 'Transportmaß L x B x H', 'Abmessungen (L x B x H), cm :']),
                    'weight' => $this->spec($specs, ['Gewicht']),
                    'work_capacity' => $this->spec($specs, ['Spaltkraft', 'Ø Ast max.', 'Schleppkapazität :']),
                    'motorization' => $this->spec($specs, ['Motor', 'Antrieb']),
                    'power_supply' => $this->spec($specs, ['Kraftstoff', 'Spannung/Frequenz :']) ?? $this->inferredSupply($item['name']),
                    'availability' => $availability,
                    'sale_mode' => $gross !== null && $availability === Availability::InStock ? SaleMode::Buy : SaleMode::Quote,
                    'seo_title' => Str::limit(trim($item['name']), 255, ''),
                    'seo_description' => Str::limit($description ?: trim($item['name']), 160, ''),
                    'is_published' => true,
                ],
            );

            $product->images()->delete();

            foreach ($this->imagePaths($item['images'] ?? []) as $index => $imagePath) {
                $product->images()->create([
                    'path' => $imagePath,
                    'alt' => $product->name,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        Category::query()->with(['products' => function ($query): void {
            $query->published()->whereHas('images')->with('images')->orderBy('name');
        }])->each(function (Category $category): void {
            $cover = $category->products->first()?->coverPath();

            if (is_string($cover) && $cover !== '') {
                $category->update(['image' => $cover]);
            }
        });
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function categorySlug(array $item): string
    {
        $name = mb_strtolower((string) ($item['name'] ?? ''));

        if (str_contains($name, 'sägespal') || str_contains($name, 'saegespal')) {
            return 'saegespaltautomaten';
        }

        return match ($this->categoryLabel($item['category_label'] ?? null)) {
            'holzhaecksler', 'haecksler', 'holzhacksler' => 'holzhacksler',
            'diesel-stromerzeuger', 'stromerzeuger' => 'diesel-stromerzeuger',
            'holzspalter' => 'holzspalter',
            'saegespaltautomaten' => 'saegespaltautomaten',
            default => '',
        };
    }

    private function categoryLabel(mixed $label): string
    {
        if (! is_string($label)) {
            return '';
        }

        return str_replace('_', '-', mb_strtolower(trim($label)));
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function brand(array $item): ?string
    {
        $brand = $this->limited($item['brand'] ?? null);

        if ($brand !== null) {
            return $brand;
        }

        if (preg_match('/^(TS INDUSTRIE|Hahn(?:\s*&\s*Sohn)?|Könner(?:\s*&\s*Söhnen)?|Lumag|Wematik|Honda|Kubota|Perkins|FG Wilson|Rehlko|Cedrus|DPX)/u', (string) $item['name'], $matches) === 1) {
            return Str::limit($matches[1], 255, '');
        }

        return null;
    }

    /**
     * @param  array<mixed>  $specs
     * @return array<string, string>
     */
    private function specs(array $specs): array
    {
        $clean = [];

        foreach ($specs as $label => $value) {
            if (! is_string($label) || ! is_scalar($value)) {
                continue;
            }

            $text = trim((string) $value);

            if ($text === '') {
                continue;
            }

            $clean[trim($label)] = $text;
        }

        return $clean;
    }

    /**
     * @param  array<string, string>  $specs
     * @param  list<string>  $keys
     */
    private function spec(array $specs, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (isset($specs[$key])) {
                return Str::limit($specs[$key], 255, '');
            }
        }

        return null;
    }

    private function matchedPower(string $name): ?string
    {
        if (preg_match('/\d+(?:[.,]\d+)?\s*(?:kVA|kW|PS)/u', $name, $matches) !== 1) {
            return null;
        }

        return Str::limit($matches[0], 255, '');
    }

    private function inferredSupply(string $name): ?string
    {
        $lower = mb_strtolower($name);

        foreach (['diesel' => 'Diesel', 'benzin' => 'Benzin', 'elektro' => 'Elektro', 'zapfwelle' => 'Zapfwelle'] as $needle => $label) {
            if (str_contains($lower, $needle)) {
                return $label;
            }
        }

        return null;
    }

    private function availability(mixed $value): Availability
    {
        return match ($value) {
            'InStock' => Availability::InStock,
            'OutOfStock' => Availability::OutOfStock,
            default => Availability::OnRequest,
        };
    }

    /**
     * @param  array<mixed>  $images
     * @return list<string>
     */
    private function imagePaths(array $images): array
    {
        $paths = [];

        foreach ($images as $image) {
            if (! is_string($image) || $image === '') {
                continue;
            }

            $relative = 'output/'.ltrim($image, '/');

            if (is_file(public_path($relative))) {
                $paths[] = $relative;
            }
        }

        return $paths;
    }

    private function uniqueSlug(string $name, string $sku): string
    {
        $base = Str::slug($name) ?: 'maschine';
        $slug = $base;
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->where('sku', '!=', $sku)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return Str::limit($slug, 255, '');
    }

    private function limited(mixed $value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $text = trim((string) $value);

        return $text === '' ? null : Str::limit($text, 255, '');
    }

    private function text(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $text = trim($value);

        return $text === '' ? null : $text;
    }
}
