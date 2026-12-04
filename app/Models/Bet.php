<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Bet extends Model
{
    // public $fillable = [
    //     'prediction_id',
    // ];

    public function prediction(): BelongsTo
    {
        return $this->belongsTo(Prediction::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(BetUser::class);
    }

    // public function betItem(): HasOne
    // {
    //     return $this->hasOne(BetItem::class);
    // }
}
