<?php

namespace App\Models;

use BackedEnum;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

#[Fillable([
    'slug',
    'name',
    'name_fr',
    'summary',
    'introduction',
    'seo_title',
    'seo_description',
    'image',
    'filter_keys',
    'sort_order',
])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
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
            'filter_keys' => 'array',
        ];
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function coverPath(): string
    {
        $product = $this->relationLoaded('products')
            ? $this->products->first(fn (Product $product): bool => $product->coverPath() !== null)
            : $this->products()->published()->whereHas('images')->with('images')->first();

        return $product?->coverPath() ?: $this->image;
    }

    /**
     * @return array<string, mixed>
     */
    public function availableFilters(): array
    {
        $base = $this->products()->published();
        $keys = $this->filter_keys ?? [];
        $filters = [];

        foreach (['brand', 'power', 'motorization', 'work_capacity', 'power_supply'] as $column) {
            if (! in_array($column, $keys, true)) {
                continue;
            }

            $values = (clone $base)
                ->whereNotNull($column)
                ->where($column, '!=', '')
                ->distinct()
                ->orderBy($column)
                ->pluck($column)
                ->values();

            if ($values->isNotEmpty()) {
                $filters[$column] = $values;
            }
        }

        if (in_array('availability', $keys, true)) {
            /** @var Collection<int, string> $values */
            $values = (clone $base)->distinct()->orderBy('availability')->pluck('availability')
                ->map(fn (mixed $value): string => $value instanceof BackedEnum ? $value->value : (string) $value)
                ->values();

            if ($values->isNotEmpty()) {
                $filters['availability'] = $values;
            }
        }

        if (in_array('price', $keys, true)) {
            $min = (clone $base)->whereNotNull('price_gross_cents')->min('price_gross_cents');
            $max = (clone $base)->whereNotNull('price_gross_cents')->max('price_gross_cents');

            if ($min !== null && $max !== null) {
                $filters['price'] = ['min' => (int) $min, 'max' => (int) $max];
            }
        }

        return $filters;
    }

    /**
     * @param  Builder<Product>  $query
     */
    public function applySort(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderByRaw('price_gross_cents is null')->orderBy('price_gross_cents'),
            'price_desc' => $query->orderByRaw('price_gross_cents is null')->orderByDesc('price_gross_cents'),
            'power' => $query->orderBy('power'),
            default => $query->orderBy('name'),
        };
    }
}
