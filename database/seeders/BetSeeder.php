<?php

namespace Database\Seeders;

use App\Models\Bet;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userButje = User::where('username', 'Butje')->first();
        $userLoser = User::where('username', 'Loser')->first();

        $prediction = Prediction::first();

        $confirmedBet = $prediction->bets()->create(['confirmed' => true]);

        $confirmedBet->users()->create([
            'bet_id' => $confirmedBet->id,
            'user_id' => $userButje->id,
            'bet_amount' => 23,
            'condition_a' => true,
        ]);
        $confirmedBet->users()->create([
            'bet_id' => $confirmedBet->id,
            'user_id' => $userLoser->id,
            'bet_amount' => 23,
            'condition_a' => false,
        ]);

        $confirmedItemBet = $prediction->bets()->create(['confirmed' => true]);

        $confirmedItemBet->users()->create([
            'bet_id' => $confirmedItemBet->id,
            'user_id' => $userButje->id,
            'bet_item_id' => $userButje->heldBetItems->first()->id,
            'condition_a' => true,
        ]);
        $confirmedItemBet->users()->create([
            'bet_id' => $confirmedItemBet->id,
            'user_id' => $userLoser->id,
            'bet_item_id' => $userLoser->heldBetItems->first()->id,
            'condition_a' => false,
        ]);

        $unconfirmedBet = $prediction->bets()->create(['confirmed' => false]);

        $unconfirmedBet->users()->create([
            'bet_id' => $confirmedBet->id,
            'user_id' => $userButje->id,
            'bet_amount' => 18,
            'condition_a' => true,
        ]);
    }
}
