<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'name' => fake()->words(2, true),
            'name_fr' => fake()->words(2, true),
            'summary' => fake()->sentence(),
            'introduction' => fake()->paragraph(),
            'seo_title' => fake()->sentence(4),
            'seo_description' => fake()->sentence(),
            'image' => 'images/catalog/holzspalter.jpg',
            'filter_keys' => ['price', 'brand', 'power', 'motorization', 'work_capacity', 'power_supply', 'availability'],
            'sort_order' => 1,
        ];
    }
}
