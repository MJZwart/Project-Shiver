<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BetResource extends JsonResource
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
            'confirmedAt' => $this->updated_at, // TODO This assumes it only ever updates when it confirms
            'confirmed' => (bool)$this->confirmed,
            'betUsers' => BetUserResource::collection($this->users),
        ];
    }
}
