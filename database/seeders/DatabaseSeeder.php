<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Deck;
use App\Models\StudySession;
use App\Models\StudySessionAnswer;
use App\Models\User;
use App\Models\UserCardProgress;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demoUser = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
            'total_xp' => 1500,
            'current_streak' => 5,
            'last_studied_on' => now(),
        ]);

        $otherUser = User::factory()->create([
            'name' => 'Sarah Jenkins',
            'email' => 'sarah@example.com',
            'total_xp' => 8400,
        ]);

        // Create Decks
        $decksData = [
            [
                'user_id' => $otherUser->id,
                'title' => 'Medical Terminology',
                'description' => 'Essential medical roots, prefixes, and suffixes for nursing students.',
                'category' => 'Science',
                'visibility' => 'public',
                'favorites_count' => 124,
                'cards' => [
                    ['front' => 'Cardio-', 'back' => 'Heart'],
                    ['front' => 'Derma-', 'back' => 'Skin'],
                    ['front' => 'Gastro-', 'back' => 'Stomach'],
                    ['front' => 'Osteo-', 'back' => 'Bone'],
                    ['front' => 'Neuro-', 'back' => 'Nerve'],
                ]
            ],
            [
                'user_id' => $otherUser->id,
                'title' => 'JLPT N5 Japanese',
                'description' => 'Basic vocabulary for the N5 exam.',
                'category' => 'Languages',
                'visibility' => 'public',
                'favorites_count' => 89,
                'cards' => [
                    ['front' => 'Cat (Neko)', 'back' => '猫'],
                    ['front' => 'Dog (Inu)', 'back' => '犬'],
                    ['front' => 'Water (Mizu)', 'back' => '水'],
                    ['front' => 'Tree (Ki)', 'back' => '木'],
                    ['front' => 'Book (Hon)', 'back' => '本'],
                ]
            ],
            [
                'user_id' => $demoUser->id,
                'title' => 'Web Dev Basics',
                'description' => 'Fundamental concepts of HTML, CSS, and JS.',
                'category' => 'Technology',
                'visibility' => 'public',
                'favorites_count' => 12,
                'cards' => [
                    ['front' => 'What does HTML stand for?', 'back' => 'HyperText Markup Language'],
                    ['front' => 'What does CSS stand for?', 'back' => 'Cascading Style Sheets'],
                    ['front' => 'Difference between let and var?', 'back' => 'let is block-scoped, var is function-scoped.'],
                ]
            ],
            [
                'user_id' => $demoUser->id,
                'title' => 'Secret Project Ideas',
                'description' => 'My personal ideas.',
                'category' => 'Other',
                'visibility' => 'private',
                'favorites_count' => 0,
                'cards' => [
                    ['front' => 'Idea 1', 'back' => 'A flashcard app'],
                    ['front' => 'Idea 2', 'back' => 'A habit tracker'],
                ]
            ],
            [
                'user_id' => $otherUser->id,
                'title' => 'World Capitals',
                'description' => 'Learn the capital cities of countries around the world.',
                'category' => 'Geography',
                'visibility' => 'public',
                'favorites_count' => 340,
                'cards' => [
                    ['front' => 'France', 'back' => 'Paris'],
                    ['front' => 'Japan', 'back' => 'Tokyo'],
                    ['front' => 'Australia', 'back' => 'Canberra'],
                    ['front' => 'Brazil', 'back' => 'Brasília'],
                    ['front' => 'Canada', 'back' => 'Ottawa'],
                ]
            ],
            [
                'user_id' => $otherUser->id,
                'title' => 'Art History: The Renaissance',
                'description' => 'Key artists and masterpieces of the Renaissance period.',
                'category' => 'Art',
                'visibility' => 'public',
                'favorites_count' => 56,
                'cards' => [
                    ['front' => 'Who painted the Mona Lisa?', 'back' => 'Leonardo da Vinci'],
                    ['front' => 'Who sculpted David?', 'back' => 'Michelangelo'],
                    ['front' => 'Who painted The School of Athens?', 'back' => 'Raphael'],
                ]
            ],
            [
                'user_id' => $otherUser->id,
                'title' => 'Organic Chemistry Functional Groups',
                'description' => 'Memorize the structures of organic functional groups.',
                'category' => 'Science',
                'visibility' => 'public',
                'favorites_count' => 450,
                'cards' => [
                    ['front' => '-OH', 'back' => 'Hydroxyl (Alcohol)'],
                    ['front' => '-COOH', 'back' => 'Carboxyl (Carboxylic acid)'],
                    ['front' => '-NH2', 'back' => 'Amino (Amine)'],
                    ['front' => '-C=O (terminal)', 'back' => 'Aldehyde'],
                ]
            ]
        ];

        foreach ($decksData as $d) {
            $deck = Deck::create([
                'user_id' => $d['user_id'],
                'title' => $d['title'],
                'slug' => Str::slug($d['title']) . '-' . uniqid(),
                'description' => $d['description'],
                'category' => $d['category'],
                'visibility' => $d['visibility'],
                'favorites_count' => $d['favorites_count'],
            ]);

            foreach ($d['cards'] as $index => $c) {
                Card::create([
                    'deck_id' => $deck->id,
                    'front_text' => $c['front'],
                    'back_text' => $c['back'],
                    'order_index' => $index,
                ]);
            }

            // Give the demo user some favorites
            if ($d['visibility'] === 'public' && $deck->id % 2 === 0) {
                $demoUser->favorites()->attach($deck->id);
            }
        }

        // Simulate a past study session for demo user
        $studyDeck = Deck::where('title', 'World Capitals')->first();
        if ($studyDeck) {
            $session = StudySession::create([
                'user_id' => $demoUser->id,
                'deck_id' => $studyDeck->id,
                'started_at' => now()->subHours(2),
                'completed_at' => now()->subHours(1),
                'total_cards' => 5,
                'knew_count' => 4,
                'didnt_know_count' => 1,
                'xp_earned' => 40,
            ]);

            foreach ($studyDeck->cards as $index => $card) {
                $result = $index === 0 ? 'didnt_know' : 'knew';
                StudySessionAnswer::create([
                    'study_session_id' => $session->id,
                    'card_id' => $card->id,
                    'result' => $result,
                    'answered_at' => now()->subMinutes(60 - $index),
                ]);

                UserCardProgress::create([
                    'user_id' => $demoUser->id,
                    'card_id' => $card->id,
                    'times_correct' => $result === 'knew' ? 1 : 0,
                    'times_incorrect' => $result === 'knew' ? 0 : 1,
                    'mastery_score' => $result === 'knew' ? 1 : 0,
                    'last_reviewed_at' => now()->subHours(1),
                    'next_review_at' => $result === 'knew' ? now()->addDay() : now(),
                ]);
            }
        }
    }
}
