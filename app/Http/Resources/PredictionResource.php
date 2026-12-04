<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PredictionResource extends JsonResource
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
            'updatedAt' => $this->updated_at,
            'username' => $this->user->username,
            'userId' => $this->user_id,
            'title' => $this->title,
            'description' => $this->description,
            'conditionA' => $this->condition_a,
            'conditionB' => $this->condition_b,
            'deadline' => $this->deadline,
            'conditionAWinner' => $this->condition_a_winner,
            'bets' => BetResource::collection($this->bets),
        ];
    }
}
