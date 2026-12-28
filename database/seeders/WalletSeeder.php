<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::get();

        $wallets = [];
        foreach($users as $user) {
            $wallet = new Wallet();
            $wallet->user_id = $user->id;
            $wallet->balance = 500;
            $wallet->credit_card_swipes = 0;
            $wallet->generational_debt = 0;
            $wallets[] = $wallet->getAttributes();
        }

        Wallet::insert($wallets);
    }
}
