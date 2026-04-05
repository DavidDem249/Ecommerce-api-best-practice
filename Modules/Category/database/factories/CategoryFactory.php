<?php

namespace Modules\Category\Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'parent_id' => null, // You can set this to a valid category ID if you want to create nested categories
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
