<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Deck;
use App\Models\StudySession;
use App\Models\User;
use App\Models\UserCardProgress;
use Inertia\Testing\AssertableInertia as Assert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_start_study_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        Card::factory(5)->create(['deck_id' => $deck->id]);

        $response = $this->actingAs($user)->post("/study/{$deck->id}/start");

        $response->assertRedirect();
        $this->assertDatabaseHas('study_sessions', [
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'total_cards' => 5,
        ]);
    }

    public function test_user_cannot_start_study_session_for_empty_deck(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->from(route('study.show', $deck))->post("/study/{$deck->id}/start");

        $response->assertRedirect(route('study.show', $deck));
        $response->assertSessionHasErrors('deck');
        $this->assertDatabaseCount('study_sessions', 0);
    }

    public function test_user_can_answer_card_in_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $response = $this->actingAs($user)->post("/study/{$deck->id}/session/{$session->id}/answer", [
            'card_id' => $card->id,
            'result' => 'knew',
        ]);

        $response->assertRedirect(route('study.session', ['deck' => $deck->id, 'session' => $session->id]));

        $this->assertDatabaseHas('study_session_answers', [
            'study_session_id' => $session->id,
            'card_id' => $card->id,
            'result' => 'knew',
        ]);

        $this->assertDatabaseHas('user_card_progress', [
            'user_id' => $user->id,
            'card_id' => $card->id,
            'times_correct' => 1,
        ]);
    }

    public function test_user_cannot_answer_card_from_another_deck(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $otherDeck = Deck::factory()->create(['user_id' => $user->id]);
        $foreignCard = Card::factory()->create(['deck_id' => $otherDeck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $response = $this->actingAs($user)
            ->from(route('study.session', [$deck->id, $session->id]))
            ->post("/study/{$deck->id}/session/{$session->id}/answer", [
                'card_id' => $foreignCard->id,
                'result' => 'knew',
            ]);

        $response->assertRedirect(route('study.session', [$deck->id, $session->id]));
        $response->assertSessionHasErrors('card_id');
        $this->assertDatabaseCount('study_session_answers', 0);
    }

    public function test_user_cannot_answer_same_card_twice_in_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $this->actingAs($user)->post("/study/{$deck->id}/session/{$session->id}/answer", [
            'card_id' => $card->id,
            'result' => 'knew',
        ]);

        $response = $this->actingAs($user)
            ->from(route('study.session', [$deck->id, $session->id]))
            ->post("/study/{$deck->id}/session/{$session->id}/answer", [
                'card_id' => $card->id,
                'result' => 'knew',
            ]);

        $response->assertRedirect(route('study.session', [$deck->id, $session->id]));
        $response->assertSessionHasErrors('card_id');
        $this->assertDatabaseCount('study_session_answers', 1);
    }

    public function test_session_completes_and_results_are_available(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $this->actingAs($user)->post(route('study.answer', [$deck->id, $session->id]), [
            'card_id' => $card->id,
            'result' => 'didnt_know',
        ]);

        $response = $this->actingAs($user)->get(route('study.session', [$deck->id, $session->id]));

        $response->assertRedirect(route('study.results', [$deck->id, $session->id]));
        $this->assertDatabaseHas('study_sessions', [
            'id' => $session->id,
            'didnt_know_count' => 1,
        ]);
    }

    public function test_completed_session_cannot_receive_additional_answers(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
            'total_cards' => 1,
            'knew_count' => 1,
            'xp_earned' => 10,
        ]);

        $response = $this->actingAs($user)->post("/study/{$deck->id}/session/{$session->id}/answer", [
            'card_id' => $card->id,
            'result' => 'knew',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('study_session_answers', 0);
    }

    public function test_study_show_displays_existing_progress(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);

        UserCardProgress::create([
            'user_id' => $user->id,
            'card_id' => $card->id,
            'times_correct' => 2,
            'mastery_score' => 4,
            'last_reviewed_at' => now()->subDay(),
            'next_review_at' => now()->subHour(),
        ]);

        $response = $this->actingAs($user)->get(route('study.show', $deck));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Study/Show')
            ->where('deck.title', $deck->title)
            ->where('progress.due_count', 1)
            ->where('progress.mastered_count', 1)
        );
    }
}
