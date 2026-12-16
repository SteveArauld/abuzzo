<?php

namespace Database\Factories;

use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'contact',
            'product_id' => null,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => null,
            'company' => null,
            'message' => fake()->paragraph(),
            'quantity' => null,
            'locale' => 'de',
        ];
    }
}
