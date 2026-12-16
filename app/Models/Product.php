<?php

namespace App\Models;

use App\Availability;
use App\SaleMode;
use App\Support\Money;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'sku',
    'brand',
    'price_gross_cents',
    'price_net_cents',
    'tax_rate',
    'currency',
    'description',
    'technical_notes',
    'specs',
    'power',
    'dimensions',
    'weight',
    'work_capacity',
    'motorization',
    'power_supply',
    'availability',
    'sale_mode',
    'warranty',
    'delivery_note',
    'documentation_path',
    'seo_title',
    'seo_description',
    'is_published',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'availability' => Availability::class,
            'sale_mode' => SaleMode::class,
            'is_published' => 'boolean',
            'tax_rate' => 'decimal:2',
            'specs' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function coverPath(): ?string
    {
        $image = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        return $image?->path;
    }

    public function hoverPath(): ?string
    {
        $image = $this->relationLoaded('images')
            ? $this->images->get(1)
            : $this->images()->skip(1)->first();

        return $image?->path ?? $this->coverPath();
    }

    public function cardSummary(): string
    {
        $description = trim((string) $this->description);

        if ($description !== '') {
            return Str::limit($description, 160);
        }

        $parts = [];

        foreach (array_slice($this->specs ?? [], 0, 2, true) as $label => $value) {
            $parts[] = $label.': '.$value;
        }

        if ($parts !== []) {
            return Str::limit(implode(' · ', $parts), 160);
        }

        return (string) ($this->category->summary ?? '');
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeFiltered(Builder $query, Request $request, Category $category): Builder
    {
        $allowed = $category->filter_keys ?? [];

        foreach (['brand', 'power', 'motorization', 'work_capacity', 'power_supply'] as $column) {
            if (in_array($column, $allowed, true) && $request->filled($column)) {
                $query->where($column, $request->string($column)->toString());
            }
        }

        if (in_array('availability', $allowed, true) && $request->filled('availability')) {
            $availability = Availability::tryFrom($request->string('availability')->toString());

            if ($availability instanceof Availability) {
                $query->where('availability', $availability);
            }
        }

        if (in_array('price', $allowed, true)) {
            if (is_numeric($request->input('price_min'))) {
                $query->where('price_gross_cents', '>=', Money::eurosToCents((float) $request->input('price_min')));
            }

            if (is_numeric($request->input('price_max'))) {
                $query->where('price_gross_cents', '<=', Money::eurosToCents((float) $request->input('price_max')));
            }
        }

        return $query;
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return $this->resolveRouteBindingQuery($this, $value, $field)->first();
    }

    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        return parent::resolveRouteBindingQuery($query, $value, $field)->published();
    }

    public function merchantDescription(): ?string
    {
        $text = trim((string) ($this->description ?: $this->seo_description ?: ''));

        return $text !== '' ? $text : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function structuredData(): array
    {
        $url = route('products.show', [$this->category, $this]);

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $this->name,
            'url' => $url,
        ];

        if (filled($this->sku)) {
            $data['sku'] = $this->sku;
        }

        if (filled($this->brand)) {
            $data['brand'] = [
                '@type' => 'Brand',
                'name' => $this->brand,
            ];
        }

        if ($description = $this->merchantDescription()) {
            $data['description'] = $description;
        }

        $images = $this->images
            ->map(fn (ProductImage $image): string => asset($image->path))
            ->values()
            ->all();

        if ($images !== []) {
            $data['image'] = $images;
        }

        if ($this->sale_mode === SaleMode::Buy && $this->price_gross_cents !== null) {
            $data['offers'] = [
                '@type' => 'Offer',
                'url' => $url,
                'priceCurrency' => $this->currency ?: 'EUR',
                'price' => number_format($this->price_gross_cents / 100, 2, '.', ''),
                'availability' => $this->availability->schemaUrl(),
            ];
        }

        return $data;
    }

    public function grossPrice(): ?string
    {
        return Money::format($this->price_gross_cents, $this->currency);
    }

    public function netPrice(): ?string
    {
        return Money::format($this->price_net_cents, $this->currency);
    }

    public function canBePurchasedOnline(): bool
    {
        return $this->sale_mode === SaleMode::Buy
            && $this->price_gross_cents !== null
            && $this->availability === Availability::InStock;
    }

    public function qualifiesForMerchantFeed(): bool
    {
        $hasImage = $this->relationLoaded('images')
            ? $this->images->isNotEmpty()
            : $this->images()->exists();

        return $this->is_published
            && $this->sale_mode === SaleMode::Buy
            && $this->price_gross_cents !== null
            && $this->merchantDescription() !== null
            && $hasImage
            && $this->availability->googleMerchantValue() !== null;
    }
}
