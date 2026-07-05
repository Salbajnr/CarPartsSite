<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 20, 2500);
        $hasOriginal = fake()->boolean(30);
        $condition = fake()->randomElement(['new', 'used', 'used', 'used']);
        $counties = ['Dublin', 'Cork', 'Galway', 'Limerick', 'Waterford', 'Meath', 'Kildare', 'Louth'];

        return [
            'user_id'       => User::factory(),
            'category_id'   => Category::inRandomOrder()->first()?->id ?? 1,
            'title'         => fake()->sentence(5),
            'slug'          => '',
            'description'   => fake()->paragraphs(3, true),
            'price'         => $price,
            'original_price' => $hasOriginal ? $price * fake()->randomFloat(2, 1.1, 1.5) : null,
            'condition'     => $condition,
            'is_featured'   => fake()->boolean(15),
            'status'        => 'active',
            'county'        => fake()->randomElement($counties),
            'town'          => fake()->city(),
            'has_warranty'  => fake()->boolean(25),
            'has_delivery'  => fake()->boolean(40),
            'views_count'   => fake()->numberBetween(0, 800),
            'published_at'  => fake()->dateTimeBetween('-60 days', 'now'),
        ];
    }
}
