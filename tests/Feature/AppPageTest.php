<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Deck;
use App\Models\StudySession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AppPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_profile_and_public_pages_render(): void
    {
        $user = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $user->id, 'visibility' => 'public']);
        Card::factory(2)->create(['deck_id' => $deck->id]);

        $session = StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deck->id,
            'started_at' => now(),
            'completed_at' => now(),
            'total_cards' => 2,
            'knew_count' => 2,
            'xp_earned' => 20,
        ]);

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('profile.show', $user))->assertOk();
        $this->get(route('public.decks.index'))->assertOk();
        $this->actingAs($user)->get(route('study.results', [$deck->id, $session->id]))->assertOk();
    }

    public function test_public_profile_hides_private_study_metrics(): void
    {
        $owner = User::factory()->create([
            'total_xp' => 120,
            'current_streak' => 4,
        ]);
        $viewer = User::factory()->create();

        Deck::factory()->create(['user_id' => $owner->id, 'visibility' => 'public']);
        Deck::factory()->create(['user_id' => $owner->id, 'visibility' => 'private']);

        $response = $this->actingAs($viewer)->get(route('profile.show', $owner));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Profile/Show')
            ->where('isOwner', false)
            ->where('stats.decks_count', 1)
            ->where('stats.total_xp', null)
            ->where('stats.current_streak', null)
            ->where('stats.mastered_cards', null)
            ->where('stats.favorites_count', null)
            ->where('favoriteDecks', [])
            ->where('recentSessions', [])
            ->where('studyDays', [])
        );
    }

    public function test_dashboard_recommendations_exclude_own_and_favorited_decks_and_recent_study_is_deduplicated(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownDeck = Deck::factory()->create([
            'user_id' => $user->id,
            'visibility' => 'public',
        ]);
        $favoritedDeck = Deck::factory()->create([
            'user_id' => $otherUser->id,
            'visibility' => 'public',
        ]);
        $recommendedDeck = Deck::factory()->create([
            'user_id' => $otherUser->id,
            'visibility' => 'public',
        ]);
        $recommendedDeckTwo = Deck::factory()->create([
            'user_id' => $otherUser->id,
            'visibility' => 'public',
        ]);

        $user->favorites()->attach($favoritedDeck->id);

        StudySession::factory()->create([
            'user_id' => $user->id,
            'deck_id' => $recommendedDeck->id,
            'started_at' => now()->subHour(),
        ]);
        StudySession::factory()->create([
            'user_id' => $user->id,
            'deck_id' => $recommendedDeck->id,
            'started_at' => now()->subMinutes(20),
        ]);
        StudySession::factory()->create([
            'user_id' => $user->id,
            'deck_id' => $recommendedDeckTwo->id,
            'started_at' => now()->subMinutes(10),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertInertia(function (Assert $page) use ($ownDeck, $favoritedDeck, $recommendedDeck, $recommendedDeckTwo) {
            $props = $page->toArray()['props'];
            $recommendedIds = collect($props['recommendedDecks'])->pluck('id');
            $recentDeckIds = collect($props['recentDecks'])->pluck('id');

            $this->assertSame(1, $props['stats']['decks_count']);
            $this->assertSame(1, $props['stats']['favorites_count']);
            $this->assertTrue($recentDeckIds->contains($recommendedDeck->id));
            $this->assertTrue($recentDeckIds->contains($recommendedDeckTwo->id));
            $this->assertFalse($recommendedIds->contains($ownDeck->id));
            $this->assertFalse($recommendedIds->contains($favoritedDeck->id));
            $this->assertTrue($recommendedIds->contains($recommendedDeck->id));
            $this->assertTrue($recommendedIds->contains($recommendedDeckTwo->id));
            $this->assertCount($recentDeckIds->unique()->count(), $props['recentDecks']);
        });
    }
}
