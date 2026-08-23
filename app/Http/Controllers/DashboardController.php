<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeckSummaryResource;
use App\Models\Deck;
use App\Models\StudySession;
use App\Models\UserCardProgress;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->loadCount(['decks', 'favorites']);

        // Count review due today
        $reviewDueCount = UserCardProgress::where('user_id', $user->id)
            ->whereHas('card.deck', fn ($query) => $query->where(fn ($deckQuery) => $deckQuery
                ->where('visibility', 'public')
                ->orWhere('user_id', $user->id)))
            ->whereNotNull('next_review_at')
            ->where('next_review_at', '<=', now())
            ->count();

        // Recent decks user studied (deduped at query level to avoid fetching duplicate deck sessions).
        $recentDeckIds = $user->studySessions()
            ->selectRaw('deck_id, MAX(started_at) as last_studied_at')
            ->groupBy('deck_id')
            ->orderByDesc('last_studied_at')
            ->take(5)
            ->pluck('deck_id');

        $recentDecks = Deck::whereIn('id', $recentDeckIds)
            ->where(fn ($query) => $query
                ->where('visibility', 'public')
                ->orWhere('user_id', $user->id))
            ->with('user')
            ->withCount(['cards', 'favoritedBy as favorites_count'])
            ->get()
            ->sortBy(fn ($deck) => $recentDeckIds->search($deck->id))
            ->values();

        // User's own decks
        $myDecks = $user->decks()
            ->with('user')
            ->withCount(['cards', 'favoritedBy as favorites_count'])
            ->latest()
            ->take(4)
            ->get();

        // Favorites
        $favoriteDecks = $user->favorites()
            ->where(fn ($query) => $query
                ->where('visibility', 'public')
                ->orWhere('decks.user_id', $user->id))
            ->with(['user'])
            ->withCount(['cards', 'favoritedBy as favorites_count'])
            ->latest('favorites.updated_at')
            ->take(4)
            ->get();

        // Recommended (popular public decks, excluding own and already-saved decks).
        $favoriteDeckIds = $user->favorites()->pluck('decks.id');
        $recommendedDecks = Deck::where('visibility', 'public')
            ->where('user_id', '!=', $user->id)
            ->whereNotIn('id', $favoriteDeckIds)
            ->with('user')
            ->withCount(['cards', 'favoritedBy as favorites_count'])
            ->orderByDesc('favorites_count')
            ->take(4)
            ->get();

        $dueDecks = Deck::query()
            ->join('cards', 'cards.deck_id', '=', 'decks.id')
            ->join('user_card_progress', 'user_card_progress.card_id', '=', 'cards.id')
            ->where('user_card_progress.user_id', $user->id)
            ->whereNotNull('user_card_progress.next_review_at')
            ->where('user_card_progress.next_review_at', '<=', now())
            ->where(function ($query) use ($user) {
                $query->where('decks.visibility', 'public')
                    ->orWhere('decks.user_id', $user->id);
            })
            ->select('decks.*')
            ->selectRaw('COUNT(user_card_progress.id) as due_count')
            ->groupBy('decks.id')
            ->with('user')
            ->withCount(['cards', 'favoritedBy as favorites_count'])
            ->orderByDesc('due_count')
            ->take(6)
            ->get()
            ->map(fn ($deck) => [
                ...(new DeckSummaryResource($deck))->resolve(),
                'due_count' => (int) $deck->due_count,
            ])
            ->all();

        $activeSessions = StudySession::query()
            ->where('user_id', $user->id)
            ->whereNull('completed_at')
            ->whereHas('deck', fn ($query) => $query->where(fn ($deckQuery) => $deckQuery
                ->where('visibility', 'public')
                ->orWhere('user_id', $user->id)))
            ->with(['deck' => fn ($query) => $query
                ->with('user')
                ->withCount(['cards', 'favoritedBy as favorites_count'])])
            ->withCount(['answers as answered_count'])
            ->latest('started_at')
            ->take(6)
            ->get()
            ->map(fn ($session) => [
                'id' => $session->id,
                'deck_id' => $session->deck_id,
                'mode' => $session->mode,
                'total_cards' => $session->total_cards,
                'answered_count' => $session->answered_count,
                'started_at' => $session->started_at?->toISOString(),
                'deck' => (new DeckSummaryResource($session->deck))->resolve(),
            ])
            ->all();

        $effectiveStreak = $user->last_studied_on?->gte(now()->subDay()->startOfDay())
            ? $user->current_streak
            : 0;

        return Inertia::render('Dashboard', [
            'stats' => [
                'current_streak' => $effectiveStreak,
                'total_xp' => $user->total_xp,
                'review_due_count' => $reviewDueCount,
                'decks_count' => $user->decks_count,
                'favorites_count' => $user->favorites_count,
            ],
            'recentDecks' => $this->deckSummaries($recentDecks),
            'myDecks' => $this->deckSummaries($myDecks),
            'favoriteDecks' => $this->deckSummaries($favoriteDecks),
            'recommendedDecks' => $this->deckSummaries($recommendedDecks),
            'dueDecks' => $dueDecks,
            'activeSessions' => $activeSessions,
        ]);
    }

    private function deckSummaries($decks): array
    {
        return $decks
            ->map(fn ($deck) => (new DeckSummaryResource($deck))->resolve())
            ->values()
            ->all();
    }
}
