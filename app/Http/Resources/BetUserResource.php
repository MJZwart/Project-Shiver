<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BetUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'createdAt' => $this->created_at,
            'username' => $this->user->username,
            'userId' => $this->user_id,
            'betAmount' => $this->bet_amount / 100,
            // 'betItem' => $this->betItem,
            'conditionA' => (bool)$this->condition_a,
        ];
    }
}
