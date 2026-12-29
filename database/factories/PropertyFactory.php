<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Villa '.fake()->unique()->lastName(),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'base_price' => fake()->numberBetween(80, 400),
            'max_guests' => fake()->numberBetween(2, 8),
            'bedrooms' => fake()->numberBetween(1, 4),
            'bathrooms' => fake()->numberBetween(1, 3),
            'main_image' => 'https://picsum.photos/seed/'.fake()->uuid().'/1200/800',
            'images' => [],
            'amenities' => ['Wi-Fi haut débit', 'Climatisation'],
            'city' => fake()->city(),
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
