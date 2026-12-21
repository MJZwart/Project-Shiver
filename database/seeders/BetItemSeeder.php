<?php

namespace Database\Seeders;

use App\Models\BetItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BetItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userButje = User::where('username', 'Butje')->first();
        $userLoser = User::where('username', 'Loser')->first();

        $userButje->createdBetItems()->create([
            'created_by_user_id' => $userButje->id,
            'held_by_user_id' => $userButje->id,
            'title' => 'Left but-cheek',
            'description' => "Left butt cheek of this 'butje', including a characteristic 'buts'.",
            'value' => 69,
        ]);

        $userLoser->createdBetItems()->create([
            'created_by_user_id' => $userLoser->id,
            'held_by_user_id' => $userLoser->id,
            'title' => 'Trophy collection',
            'description' => "This collection consists of one trophy, labeled 'you tried'",
            'value' => 69,
        ]);
    }
}
