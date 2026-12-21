<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BetItemResource extends JsonResource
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
            'createdAt' => $this->created_at,
            'createdBy' => $this->createdByUser->username,
            'heldBy' => $this->heldByUser->username,
            'title' => $this->title,
            'description' => $this->description,
            'value' => $this->value / 100,
        ];
    }
}
