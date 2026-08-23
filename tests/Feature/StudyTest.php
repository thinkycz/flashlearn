<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Deck;
use App\Models\StudySession;
use App\Models\User;
use App\Models\UserCardProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class StudyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_start_study_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        Card::factory(5)->create(['deck_id' => $deck->id]);

        $response = $this->actingAs($user)->post("/study/{$deck->id}/start", ['mode' => 'all']);

        $response->assertRedirect();
        $this->assertDatabaseHas('study_sessions', [
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'total_cards' => 5,
            'mode' => 'all',
        ]);
    }

    public function test_user_cannot_start_study_session_for_empty_deck(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->from(route('study.show', $deck))->post("/study/{$deck->id}/start", ['mode' => 'all']);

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

        $response->assertRedirect(route('study.results', ['deck' => $deck->id, 'session' => $session->id]));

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
        Card::factory()->create(['deck_id' => $deck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'total_cards' => 2,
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
            ->where('progress.review_count', 1)
            ->where('progress.new_count', 0)
            ->where('progress.mastered_count', 1)
            ->where('activeSession', null)
        );
    }

    public function test_start_requires_a_valid_mode(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        Card::factory()->create(['deck_id' => $deck->id]);

        $this->actingAs($user)->post(route('study.start', $deck), [])
            ->assertSessionHasErrors('mode');
        $this->actingAs($user)->post(route('study.start', $deck), ['mode' => 'surprise'])
            ->assertSessionHasErrors('mode');
        $this->assertDatabaseCount('study_sessions', 0);
    }

    public function test_review_mode_selects_due_cards_then_new_cards_and_skips_not_due_cards(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $dueLaterInDeck = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 3]);
        $newFirst = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 1]);
        $notDue = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 2]);
        $dueFirst = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 0]);
        UserCardProgress::create([
            'user_id' => $user->id,
            'card_id' => $dueLaterInDeck->id,
            'next_review_at' => now()->subMinute(),
        ]);
        UserCardProgress::create([
            'user_id' => $user->id,
            'card_id' => $notDue->id,
            'next_review_at' => now()->addDay(),
        ]);
        UserCardProgress::create([
            'user_id' => $user->id,
            'card_id' => $dueFirst->id,
            'next_review_at' => now()->subMinute(),
        ]);

        $this->actingAs($user)->post(route('study.start', $deck), ['mode' => 'review']);

        $session = StudySession::sole();
        $this->assertSame('review', $session->mode);
        $this->assertSame([$dueFirst->id, $dueLaterInDeck->id, $newFirst->id], $session->selected_card_ids);
        $this->assertSame(3, $session->total_cards);
    }

    public function test_all_mode_snapshots_every_card_in_deck_order(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $second = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 2]);
        $first = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 1]);

        $this->actingAs($user)->post(route('study.start', $deck), ['mode' => 'all']);

        $session = StudySession::sole();
        $this->assertSame([$first->id, $second->id], $session->selected_card_ids);
    }

    public function test_start_resumes_an_existing_incomplete_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'review',
            'selected_card_ids' => [$card->id],
            'started_at' => now()->subHour(),
            'total_cards' => 1,
        ]);

        $response = $this->actingAs($user)->post(route('study.start', $deck), ['mode' => 'all']);

        $response->assertRedirect(route('study.session', [$deck, $session]));
        $this->assertDatabaseCount('study_sessions', 1);
    }

    public function test_study_show_exposes_new_review_counts_and_active_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $due = Card::factory()->create(['deck_id' => $deck->id]);
        $new = Card::factory()->create(['deck_id' => $deck->id]);
        UserCardProgress::create([
            'user_id' => $user->id,
            'card_id' => $due->id,
            'next_review_at' => now()->subMinute(),
        ]);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'review',
            'selected_card_ids' => [$due->id, $new->id],
            'started_at' => now(),
            'total_cards' => 2,
        ]);

        $this->actingAs($user)->get(route('study.show', $deck))
            ->assertInertia(fn (Assert $page) => $page
                ->where('progress.review_count', 1)
                ->where('progress.new_count', 1)
                ->where('activeSession.id', $session->id)
                ->where('activeSession.answered_count', 0));
    }

    public function test_session_uses_the_snapshotted_card_order(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $firstInDeck = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 0]);
        $selectedFirst = Card::factory()->create(['deck_id' => $deck->id, 'order_index' => 1]);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'review',
            'selected_card_ids' => [$selectedFirst->id, $firstInDeck->id],
            'started_at' => now(),
            'total_cards' => 2,
        ]);

        $this->actingAs($user)->get(route('study.session', [$deck, $session]))
            ->assertInertia(fn (Assert $page) => $page->where('card.id', $selectedFirst->id));
    }

    public function test_answer_must_belong_to_the_session_snapshot(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $selected = Card::factory()->create(['deck_id' => $deck->id]);
        $notSelected = Card::factory()->create(['deck_id' => $deck->id]);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'review',
            'selected_card_ids' => [$selected->id],
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $response = $this->actingAs($user)
            ->from(route('study.session', [$deck, $session]))
            ->post(route('study.answer', [$deck, $session]), [
                'card_id' => $notSelected->id,
                'result' => 'knew',
            ]);

        $response->assertSessionHasErrors('card_id');
        $this->assertDatabaseCount('study_session_answers', 0);
    }

    public function test_final_answer_completes_immediately_and_awards_xp_only_once(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id, 'front_text' => 'Front', 'back_text' => 'Back']);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'all',
            'selected_card_ids' => [$card->id],
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $response = $this->actingAs($user)->post(route('study.answer', [$deck, $session]), [
            'card_id' => $card->id,
            'result' => 'knew',
        ]);

        $response->assertRedirect(route('study.results', [$deck, $session]));
        $this->assertNotNull($session->fresh()->completed_at);
        $this->assertSame(10, $user->fresh()->total_xp);
        $this->assertDatabaseHas('study_session_answers', [
            'study_session_id' => $session->id,
            'front_text' => 'Front',
            'back_text' => 'Back',
        ]);

        $this->actingAs($user)->get(route('study.session', [$deck, $session]))
            ->assertRedirect(route('study.results', [$deck, $session]));
        $this->assertSame(10, $user->fresh()->total_xp);
    }

    public function test_deleted_cards_remain_visible_in_completed_results_through_snapshots(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id, 'front_text' => 'Old front', 'back_text' => 'Old back']);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'all',
            'selected_card_ids' => [$card->id],
            'started_at' => now(),
            'total_cards' => 1,
        ]);
        $this->actingAs($user)->post(route('study.answer', [$deck, $session]), [
            'card_id' => $card->id,
            'result' => 'knew',
        ]);

        $card->delete();

        $this->actingAs($user)->get(route('study.results', [$deck, $session]))
            ->assertInertia(fn (Assert $page) => $page
                ->where('answers.0.card', null)
                ->where('answers.0.front_text', 'Old front')
                ->where('answers.0.back_text', 'Old back'));
    }

    public function test_incomplete_results_redirect_back_to_session(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'mode' => 'all',
            'selected_card_ids' => [$card->id],
            'started_at' => now(),
            'total_cards' => 1,
        ]);

        $this->actingAs($user)->get(route('study.results', [$deck, $session]))
            ->assertRedirect(route('study.session', [$deck, $session]));
    }
}
