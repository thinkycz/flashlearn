<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Resources\DeckSummaryResource;
use App\Http\Resources\UserSummaryResource;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's public profile.
     */
    public function show($user)
    {
        $profileUser = User::findOrFail($user);
        $isOwner = Auth::check() && Auth::id() == $profileUser->id;

        $createdDecksQuery = $profileUser->decks()->with('user');

        if (! $isOwner) {
            $createdDecksQuery->where('visibility', 'public');
        }

        $decksCount = $isOwner
            ? $profileUser->decks()->count()
            : (clone $createdDecksQuery)->count();

        $createdDecks = $createdDecksQuery
            ->withCount(['favoritedBy as favorites_count'])
            ->withCount('cards')
            ->latest()
            ->take(6)
            ->get();

        $favoriteDecks = collect();
        $recentSessions = collect();
        $studyDays = collect();
        if ($isOwner) {
            $favoriteDecks = $profileUser->favorites()
                ->where(fn ($query) => $query
                    ->where('visibility', 'public')
                    ->orWhere('decks.user_id', $profileUser->id))
                ->with(['user'])
                ->withCount(['cards', 'favoritedBy as favorites_count'])
                ->latest('favorites.updated_at')
                ->take(6)
                ->get();

            $recentSessions = $profileUser->studySessions()
                ->whereNotNull('completed_at')
                ->whereHas('deck', fn ($query) => $query->where(fn ($deckQuery) => $deckQuery
                    ->where('visibility', 'public')
                    ->orWhere('user_id', $profileUser->id)))
                ->with(['deck' => fn ($query) => $query
                    ->with('user')
                    ->withCount(['cards', 'favoritedBy as favorites_count'])])
                ->latest('completed_at')
                ->take(6)
                ->get()
                ->filter(fn ($session) => $session->deck);

            $xpByDate = $profileUser->studySessions()
                ->whereNotNull('completed_at')
                ->where('completed_at', '>=', now()->subDays(6)->startOfDay())
                ->get()
                ->groupBy(fn ($session) => $session->completed_at->toDateString())
                ->map(fn ($sessions) => $sessions->sum('xp_earned'));

            $studyDays = collect(range(6, 0))->map(function ($daysAgo) use ($xpByDate) {
                $date = now()->subDays($daysAgo);

                return [
                    'date' => $date->toDateString(),
                    'label' => $date->format('D'),
                    'xp' => (int) $xpByDate->get($date->toDateString(), 0),
                ];
            });
        }

        $masteredCards = $profileUser->cardProgress()
            ->where('mastery_score', '>=', 4)
            ->count();

        $studiedCards = $profileUser->cardProgress()->count();

        return Inertia::render('Profile/Show', [
            'profileUser' => [
                ...(new UserSummaryResource($profileUser))->resolve(),
                'created_at' => $profileUser->created_at?->toISOString(),
            ],
            'isOwner' => $isOwner,
            'stats' => [
                'decks_count' => $decksCount,
                'favorites_count' => $isOwner ? $profileUser->favorites()->count() : null,
                'mastered_cards' => $isOwner ? $masteredCards : null,
                'studied_cards' => $isOwner ? $studiedCards : null,
                'total_xp' => $isOwner ? $profileUser->total_xp : null,
                'current_streak' => $isOwner
                    ? ($profileUser->last_studied_on?->gte(now()->subDay()->startOfDay()) ? $profileUser->current_streak : 0)
                    : null,
            ],
            'createdDecks' => $createdDecks->map(fn ($deck) => (new DeckSummaryResource($deck))->resolve())->all(),
            'favoriteDecks' => $favoriteDecks->map(fn ($deck) => (new DeckSummaryResource($deck))->resolve())->all(),
            'recentSessions' => $recentSessions->map(fn ($session) => [
                'id' => $session->id,
                'completed_at' => $session->completed_at?->toISOString(),
                'total_cards' => $session->total_cards,
                'knew_count' => $session->knew_count,
                'didnt_know_count' => $session->didnt_know_count,
                'xp_earned' => $session->xp_earned,
                'deck' => (new DeckSummaryResource($session->deck))->resolve(),
            ])->values()->all(),
            'studyDays' => $studyDays,
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'profile' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ],
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
