<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed demo accounts
        User::create([
            'name'              => 'Demo User',
            'email'             => 'demo@example.com',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'seller_type'       => 'private',
            'rating_avg'        => 4.2,
            'rating_count'      => 8,
            'is_verified'       => false,
            'phone'             => '+353 87 123 4567',
            'county'            => 'Dublin',
        ]);

        User::create([
            'name'              => 'Brian McCarthy',
            'email'             => 'brian@mccarthy-motors.ie',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'seller_type'       => 'franchise',
            'rating_avg'        => 4.8,
            'rating_count'      => 143,
            'is_verified'       => true,
            'phone'             => '+353 21 456 7890',
            'county'            => 'Cork',
        ]);

        User::create([
            'name'              => 'Sarah O\'Brien',
            'email'             => 'sarah@dublincars.ie',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'seller_type'       => 'dealer',
            'rating_avg'        => 4.5,
            'rating_count'      => 67,
            'is_verified'       => true,
            'phone'             => '+353 1 234 5678',
            'county'            => 'Dublin',
        ]);

        User::create([
            'name'              => 'Patrick Gallagher',
            'email'             => 'pat@gallagherautos.ie',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'seller_type'       => 'dealer',
            'rating_avg'        => 4.3,
            'rating_count'      => 29,
            'is_verified'       => true,
            'phone'             => '+353 91 567 8901',
            'county'            => 'Galway',
        ]);

        // 16 random users
        User::factory(6)->privateSeller()->create();
        User::factory(6)->privateSeller()->create();
        User::factory(2)->dealer()->create();
        User::factory(2)->franchise()->create();
    }
}
