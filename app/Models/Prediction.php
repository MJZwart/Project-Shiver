<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prediction extends Model
{
    use HasFactory;

    // public $fillable = [
    //     'user_id',
    //     'title',
    //     'description',
    //     'condition_a',
    //     'condition_b',
    //     'deadline',
    //     'condition_a_winner',
    // ];

    public function bets(): HasMany
    {
        return $this->hasMany(Bet::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
