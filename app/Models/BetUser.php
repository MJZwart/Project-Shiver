<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BetUser extends Model
{
    // public $fillable = [
    //     'bet_id',
    //     'user_id',
    //     'bet_amount',
    //     'bet_item_is',
    //     'condition_a',
    // ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bet(): BelongsTo
    {
        return $this->belongsTo(Bet::class);
    }
}
