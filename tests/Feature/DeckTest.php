<?php

namespace Tests\Feature;

use App\Models\Deck;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeckTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_decks(): void
    {
        $user = User::factory()->create();
        Deck::factory(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/decks');

        $response->assertStatus(200);
    }

    public function test_user_can_create_a_deck(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/decks', [
            'title' => 'Test Deck',
            'description' => 'A test description',
            'category' => 'Science',
            'visibility' => 'public',
            'cards' => [
                ['front_text' => 'Question 1', 'back_text' => 'Answer 1'],
                ['front_text' => 'Question 2', 'back_text' => 'Answer 2'],
            ],
        ]);

        $response->assertRedirect(route('decks.show', Deck::first()));
        $this->assertDatabaseHas('decks', [
            'title' => 'Test Deck',
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('cards', [
            'front_text' => 'Question 1',
        ]);
    }

    public function test_user_can_favorite_a_deck(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $otherUser->id, 'visibility' => 'public']);

        $response = $this->actingAs($user)->post("/decks/{$deck->id}/favorite");

        $response->assertRedirect();
        $this->assertTrue($user->favorites()->where('deck_id', $deck->id)->exists());
    }

    public function test_user_cannot_favorite_private_deck_they_do_not_own(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $owner->id, 'visibility' => 'private']);

        $response = $this->actingAs($otherUser)->post(route('decks.favorite', $deck));

        $response->assertForbidden();
        $this->assertFalse($otherUser->favorites()->where('deck_id', $deck->id)->exists());
    }

    public function test_user_can_toggle_favorite_from_community_route_for_public_deck(): void
    {
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $owner->id, 'visibility' => 'public']);

        $response = $this->actingAs($user)->post(route('public.decks.favorite', $deck));

        $response->assertRedirect();
        $this->assertTrue($user->favorites()->where('deck_id', $deck->id)->exists());
        $this->assertSame(1, $deck->favoritedBy()->count());
    }

    public function test_community_page_marks_decks_as_favorited_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $favoritedDeck = Deck::factory()->create([
            'user_id' => $owner->id,
            'visibility' => 'public',
        ]);
        $notFavoritedDeck = Deck::factory()->create([
            'user_id' => $owner->id,
            'visibility' => 'public',
        ]);
        $user->favorites()->attach($favoritedDeck->id);

        $response = $this->actingAs($user)->get(route('public.decks.index'));

        $response->assertOk();
        $response->assertInertia(function ($page) use ($favoritedDeck, $notFavoritedDeck) {
            $decks = collect($page->toArray()['props']['decks']['data']);

            $this->assertTrue((bool) $decks->firstWhere('id', $favoritedDeck->id)['is_favorited']);
            $this->assertFalse((bool) $decks->firstWhere('id', $notFavoritedDeck->id)['is_favorited']);
        });
    }

    public function test_user_can_filter_their_decks(): void
    {
        $user = User::factory()->create();
        Deck::factory()->create(['user_id' => $user->id, 'title' => 'Biology Basics']);
        Deck::factory()->create(['user_id' => $user->id, 'title' => 'French Verbs']);

        $response = $this->actingAs($user)->get('/decks?search=Biology');

        $response->assertStatus(200);
        $response->assertSee('Biology Basics');
        $response->assertDontSee('French Verbs');
    }

    public function test_public_user_can_view_public_deck_show_page(): void
    {
        $deck = Deck::factory()->create(['visibility' => 'public', 'title' => 'Open Deck']);

        $response = $this->get(route('decks.show', $deck));

        $response->assertOk();
        $response->assertSee('Open Deck');
    }

    public function test_private_deck_show_requires_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $deck = Deck::factory()->create(['user_id' => $owner->id, 'visibility' => 'private']);

        $response = $this->actingAs($otherUser)->get(route('decks.show', $deck));

        $response->assertForbidden();
    }
}
