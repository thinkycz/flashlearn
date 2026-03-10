<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use App\Models\UserCardProgress;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Count review due today
        $reviewDueCount = UserCardProgress::where('user_id', $user->id)
            ->whereNotNull('next_review_at')
            ->where('next_review_at', '<=', now())
            ->count();

        // Recent decks user studied
        $recentSessions = $user->studySessions()
            ->with(['deck.user'])
            ->latest('started_at')
            ->take(5)
            ->get()
            ->unique('deck_id');

        $recentDecks = $recentSessions->pluck('deck')->filter();

        // User's own decks
        $myDecks = $user->decks()
            ->withCount('cards')
            ->latest()
            ->take(4)
            ->get();

        // Favorites
        $favoriteDecks = $user->favorites()
            ->with(['user'])
            ->withCount('cards')
            ->latest('favorites.updated_at')
            ->take(4)
            ->get();

        // Recommended (some popular public decks)
        $recommendedDecks = Deck::where('visibility', 'public')
            ->with('user')
            ->withCount('cards')
            ->orderByDesc('favorites_count')
            ->take(4)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'current_streak' => $user->current_streak,
                'total_xp' => $user->total_xp,
                'review_due_count' => $reviewDueCount,
                'decks_count' => $user->decks()->count(),
                'favorites_count' => $user->favorites()->count(),
            ],
            'recentDecks' => $recentDecks,
            'myDecks' => $myDecks,
            'favoriteDecks' => $favoriteDecks,
            'recommendedDecks' => $recommendedDecks,
        ]);
    }
}
