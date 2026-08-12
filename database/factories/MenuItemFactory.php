<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\MenuItem>
 */
class MenuItemFactory extends Factory
{
    public function definition(): array
    {
        $categories = ['Entradas', 'Platos Fuertes', 'Postres', 'Bebidas', 'Especiales'];

        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(14),
            'category' => fake()->randomElement($categories),
            'price' => fake()->randomFloat(2, 4, 45),
            'is_available' => fake()->boolean(85),
            'preparation_time_minutes' => fake()->numberBetween(5, 45),
            'image_url' => fake()->optional()->imageUrl(800, 600, 'food', true),
        ];
    }
}
