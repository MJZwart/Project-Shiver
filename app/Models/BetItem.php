<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BetItem extends Model
{
    // Guess we'll see if we need anything fillable

    public function betUser(): BelongsTo
    {
        return $this->belongsTo(BetUser::class, 'id', 'bet_item_id');
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }

    public function heldByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'held_by_user_id', 'id');
    }
}
