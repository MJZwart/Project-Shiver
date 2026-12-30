<?php

namespace App\Http\Controllers;

use App\Http\Resources\WalletResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function getWallet()
    {
        $user = Auth::user();

        return new WalletResource($user->wallet);
    }

    public function topUpBalance()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        $wallet->balance += 250;
        $wallet->credit_card_swipes++;
        $wallet->generational_debt += 250;
        $wallet->save();

        return new WalletResource($user->wallet);
    }
}
