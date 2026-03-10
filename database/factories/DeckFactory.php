<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DeckFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->words(3, true);
        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . uniqid(),
            'description' => $this->faker->sentence(),
            'category' => 'Other',
            'visibility' => 'public',
        ];
    }
}
