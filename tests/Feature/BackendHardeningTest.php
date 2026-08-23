<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Deck;
use App\Models\StudySession;
use App\Models\User;
use App\Models\UserCardProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BackendHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_deck_and_profile_payloads_never_expose_email_addresses(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.test']);
        $deck = Deck::factory()->create(['user_id' => $owner->id]);
        Card::factory()->create(['deck_id' => $deck->id]);

        foreach ([route('public.decks.index'), route('decks.show', $deck), route('profile.show', $owner)] as $url) {
            $response = $this->get($url)->assertOk();

            $this->assertStringNotContainsString('owner@example.test', $response->getContent());
        }
    }

    public function test_landing_page_exposes_popular_non_empty_decks_with_sanitized_owners(): void
    {
        $owner = User::factory()->create(['email' => 'private-owner@example.test']);
        $mostPopular = Deck::factory()->create(['user_id' => $owner->id, 'title' => 'Most popular']);
        $lessPopular = Deck::factory()->create(['user_id' => $owner->id, 'title' => 'Less popular']);
        $emptyDeck = Deck::factory()->create(['user_id' => $owner->id, 'title' => 'Empty']);
        Card::factory()->create(['deck_id' => $mostPopular->id]);
        Card::factory()->create(['deck_id' => $lessPopular->id]);
        User::factory(2)->create()->each(fn (User $user) => $user->favorites()->attach($mostPopular));
        User::factory()->create()->favorites()->attach($lessPopular);
        User::factory(3)->create()->each(fn (User $user) => $user->favorites()->attach($emptyDeck));

        $response = $this->get(route('home'))->assertOk();

        $response->assertInertia(function (Assert $page) use ($mostPopular, $lessPopular) {
            $decks = $page->toArray()['props']['popularDecks'];

            $this->assertSame([$mostPopular->id, $lessPopular->id], collect($decks)->pluck('id')->all());
            $this->assertSame(2, $decks[0]['favorites_count']);
            $this->assertArrayNotHasKey('email', $decks[0]['user']);
        });
        $this->assertStringNotContainsString('private-owner@example.test', $response->getContent());
    }

    public function test_deck_and_community_filters_always_have_explicit_defaults(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('decks.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('filters.search', '')
                ->where('filters.sort', 'latest'));

        $this->get(route('public.decks.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('filters.search', '')
                ->where('filters.category', '')
                ->where('filters.sort', 'newest'));
    }

    public function test_decks_require_at_least_one_complete_card(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('decks.store'), [
            'title' => 'Empty deck',
            'visibility' => 'public',
            'cards' => [],
        ]);

        $response->assertSessionHasErrors('cards');
        $this->assertDatabaseCount('decks', 0);
    }

    public function test_deck_update_rejects_card_ids_from_another_deck_without_partial_writes(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id, 'title' => 'Original title']);
        $card = Card::factory()->create(['deck_id' => $deck->id]);
        $otherCard = Card::factory()->create();

        $response = $this->actingAs($user)->put(route('decks.update', $deck), [
            'title' => 'Changed title',
            'visibility' => 'public',
            'cards' => [[
                'id' => $otherCard->id,
                'front_text' => 'Stolen',
                'back_text' => 'Card',
            ]],
        ]);

        $response->assertSessionHasErrors('cards.0.id');
        $this->assertSame('Original title', $deck->fresh()->title);
        $this->assertDatabaseHas('cards', ['id' => $card->id, 'deck_id' => $deck->id]);
        $this->assertDatabaseHas('cards', ['id' => $otherCard->id, 'front_text' => $otherCard->front_text]);
    }

    public function test_user_cannot_favorite_their_own_deck(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post(route('decks.favorite', $deck))->assertForbidden();
        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_favorite_count_is_derived_from_relationship(): void
    {
        $owner = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $owner->id]);
        $users = User::factory(2)->create();
        $users->each(fn (User $user) => $user->favorites()->attach($deck));

        $this->get(route('public.decks.index'))
            ->assertInertia(function (Assert $page) use ($deck) {
                $payload = collect($page->toArray()['props']['decks']['data'])->firstWhere('id', $deck->id);

                $this->assertSame(2, $payload['favorites_count']);
            });
    }

    public function test_stale_streak_is_reported_as_zero(): void
    {
        Carbon::setTestNow('2026-08-23 12:00:00');
        $user = User::factory()->create([
            'current_streak' => 8,
            'last_studied_on' => now()->subDays(2),
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page->where('stats.current_streak', 0));

        $this->actingAs($user)->get(route('profile.show', $user))
            ->assertInertia(fn (Assert $page) => $page->where('stats.current_streak', 0));
    }

    public function test_owner_profile_returns_seven_consecutive_study_days_including_zero_days(): void
    {
        Carbon::setTestNow('2026-08-23 12:00:00');
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now()->subDays(2),
            'completed_at' => now()->subDays(2),
            'total_cards' => 1,
            'xp_earned' => 10,
        ]);

        $this->actingAs($user)->get(route('profile.show', $user))
            ->assertInertia(function (Assert $page) {
                $days = $page->toArray()['props']['studyDays'];

                $this->assertCount(7, $days);
                $this->assertSame('2026-08-17', $days[0]['date']);
                $this->assertSame('2026-08-23', $days[6]['date']);
                $this->assertSame(10, collect($days)->firstWhere('date', '2026-08-21')['xp']);
                $this->assertSame(0, collect($days)->firstWhere('date', '2026-08-22')['xp']);
            });
    }

    public function test_dashboard_exposes_due_decks_and_incomplete_sessions(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id]);
        $card = Card::factory()->create(['deck_id' => $deck->id]);
        UserCardProgress::create([
            'user_id' => $user->id,
            'card_id' => $card->id,
            'next_review_at' => now()->subMinute(),
        ]);
        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'total_cards' => 1,
            'mode' => 'review',
            'selected_card_ids' => [$card->id],
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertInertia(function (Assert $page) use ($deck, $session) {
                $props = $page->toArray()['props'];

                $this->assertSame($deck->id, $props['dueDecks'][0]['id']);
                $this->assertSame(1, $props['dueDecks'][0]['due_count']);
                $this->assertSame($session->id, $props['activeSessions'][0]['id']);
                $this->assertSame(0, $props['activeSessions'][0]['answered_count']);
            });
    }

    public function test_email_verification_routes_are_removed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/verify-email')->assertNotFound();
        $this->actingAs($user)->post('/email/verification-notification')->assertNotFound();
    }

    public function test_success_and_error_flash_are_shared_with_inertia(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['success' => 'Saved.', 'error' => 'Try again.'])
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('flash.success', 'Saved.')
                ->where('flash.error', 'Try again.'));
    }
}
