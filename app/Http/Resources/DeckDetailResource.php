<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class DeckDetailResource extends DeckSummaryResource
{
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'cards' => $this->relationLoaded('cards')
                ? $this->cards->map(fn ($card) => [
                    'id' => $card->id,
                    'front_text' => $card->front_text,
                    'back_text' => $card->back_text,
                    'image' => $card->image,
                    'order_index' => $card->order_index,
                ])->values()->all()
                : [],
        ];
    }
}
