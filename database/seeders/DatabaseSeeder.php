<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Factories\BetItemFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'username' => 'Butje',
            'password' => bcrypt('password'),
        ]);
        User::create([
            'username' => 'Loser',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            BetItemSeeder::class,
            PredictionSeeder::class,
            BetSeeder::class,
        ]);;
    }
}
