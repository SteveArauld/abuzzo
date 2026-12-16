<?php

namespace Database\Factories;

use App\Availability;
use App\Models\Category;
use App\Models\Product;
use App\SaleMode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(3),
            'sku' => fake()->bothify('AM-###'),
            'brand' => fake()->randomElement(['Nordic', 'Forstline', 'Alpenwerk']),
            'price_gross_cents' => 1190000,
            'price_net_cents' => 1000000,
            'tax_rate' => 19,
            'currency' => 'EUR',
            'description' => fake()->paragraph(),
            'technical_notes' => fake()->sentence(),
            'power' => '15 kW',
            'dimensions' => '2400 x 900 x 1600 mm',
            'weight' => '850 kg',
            'work_capacity' => '20 t',
            'motorization' => 'diesel',
            'power_supply' => 'diesel',
            'availability' => Availability::InStock,
            'sale_mode' => SaleMode::Buy,
            'warranty' => null,
            'delivery_note' => null,
            'documentation_path' => null,
            'seo_title' => null,
            'seo_description' => null,
            'is_published' => true,
        ];
    }

    public function quote(): static
    {
        return $this->state(fn (): array => [
            'sale_mode' => SaleMode::Quote,
            'price_gross_cents' => null,
            'price_net_cents' => null,
            'availability' => Availability::OnRequest,
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (): array => [
            'is_published' => false,
        ]);
    }
}
