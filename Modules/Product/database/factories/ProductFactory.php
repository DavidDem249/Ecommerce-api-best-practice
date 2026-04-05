<?php

namespace Modules\Product\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->productName(),
            'slug' => $this->faker->unique()->slug(),
            'short_description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 1, 100),
            'sale_price' => $this->faker->randomFloat(2, 0.5, 50),
            'sku' => $this->faker->unique()->bothify('SKU-####'),
            'image' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
