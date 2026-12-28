<?php

namespace App\Http\Resources;

use Carbon\Carbon;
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
            'id' => $this->id,
            'createdAt' => new Carbon($this->created_at)->toDateTimeString(),
            'updatedAt' => new Carbon($this->updated_at)->toDateTimeString(),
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
