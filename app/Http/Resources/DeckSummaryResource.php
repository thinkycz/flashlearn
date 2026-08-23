<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeckSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => $this->category,
            'visibility' => $this->visibility,
            'cover_image' => $this->cover_image,
            'cards_count' => (int) ($this->cards_count ?? 0),
            'favorites_count' => (int) ($this->favorites_count ?? 0),
            'is_favorited' => (bool) ($this->is_favorited ?? false),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'user' => $this->relationLoaded('user')
                ? (new UserSummaryResource($this->user))->resolve($request)
                : null,
        ];
    }
}
