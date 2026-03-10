<?php

namespace Database\Factories;

use App\Models\Deck;
use Illuminate\Database\Eloquent\Factories\Factory;

class CardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'deck_id' => Deck::factory(),
            'front_text' => $this->faker->sentence(),
            'back_text' => $this->faker->sentence(),
            'order_index' => $this->faker->numberBetween(0, 100),
        ];
    }
}
