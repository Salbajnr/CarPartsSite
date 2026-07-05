<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $sellerType = fake()->randomElement(['private', 'private', 'private', 'dealer', 'franchise']);
        $ratingCount = fake()->numberBetween(0, 45);

        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'seller_type'       => $sellerType,
            'rating_avg'        => $ratingCount > 0 ? fake()->randomFloat(1, 3.0, 5.0) : 0,
            'rating_count'      => $ratingCount,
            'is_verified'       => $sellerType !== 'private' ? fake()->boolean(80) : fake()->boolean(20),
            'phone'             => fake()->numerify('+353 8# ### ####'),
            'county'            => fake()->randomElement([
                'Dublin', 'Cork', 'Galway', 'Limerick', 'Waterford', 'Meath',
                'Kildare', 'Louth', 'Wexford', 'Wicklow', 'Kilkenny', 'Clare',
            ]),
        ];
    }

    public function privateSeller(): static
    {
        return $this->state(fn () => ['seller_type' => 'private', 'is_verified' => false]);
    }

    public function dealer(): static
    {
        return $this->state(fn () => [
            'seller_type' => 'dealer', 'is_verified' => true,
            'rating_avg'  => fake()->randomFloat(1, 3.5, 5.0),
            'rating_count' => fake()->numberBetween(10, 120),
        ]);
    }

    public function franchise(): static
    {
        return $this->state(fn () => [
            'seller_type' => 'franchise', 'is_verified' => true,
            'rating_avg'  => fake()->randomFloat(1, 4.0, 5.0),
            'rating_count' => fake()->numberBetween(50, 300),
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
