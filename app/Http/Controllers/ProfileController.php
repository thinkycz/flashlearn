<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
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
        $profileUser = \App\Models\User::findOrFail($user);
        $isOwner = Auth::check() && Auth::id() == $profileUser->id;

        $createdDecksQuery = $profileUser->decks();

        if (!$isOwner) {
            $createdDecksQuery->where('visibility', 'public');
        }

        $createdDecks = $createdDecksQuery
            ->withCount('cards')
            ->latest()
            ->take(6)
            ->get();

        $favoriteDecks = collect();
        $recentSessions = collect();
        $studyDays = collect();
        $decksCount = $isOwner
            ? $profileUser->decks()->count()
            : (clone $createdDecksQuery)->count();

        if ($isOwner) {
            $favoriteDecks = $profileUser->favorites()
                ->with(['user'])
                ->withCount('cards')
                ->latest('favorites.updated_at')
                ->take(6)
                ->get();

            $recentSessions = $profileUser->studySessions()
                ->with('deck')
                ->latest('completed_at')
                ->take(6)
                ->get()
                ->filter(fn ($session) => $session->deck);

            $studyDays = $profileUser->studySessions()
                ->whereNotNull('completed_at')
                ->get()
                ->groupBy(fn ($session) => $session->completed_at->toDateString())
                ->map(fn ($sessions, $date) => [
                    'date' => $date,
                    'label' => Carbon::parse($date)->format('D'),
                    'xp' => $sessions->sum('xp_earned'),
                ])
                ->sortBy('date')
                ->take(-7)
                ->values();
        }

        $masteredCards = $profileUser->cardProgress()
            ->where('mastery_score', '>=', 4)
            ->count();

        $studiedCards = $profileUser->cardProgress()->count();

        return Inertia::render('Profile/Show', [
            'profileUser' => $profileUser,
            'isOwner' => $isOwner,
            'stats' => [
                'decks_count' => $decksCount,
                'favorites_count' => $isOwner ? $profileUser->favorites()->count() : null,
                'mastered_cards' => $isOwner ? $masteredCards : null,
                'studied_cards' => $isOwner ? $studiedCards : null,
                'total_xp' => $isOwner ? $profileUser->total_xp : null,
                'current_streak' => $isOwner ? $profileUser->current_streak : null,
            ],
            'createdDecks' => $createdDecks,
            'favoriteDecks' => $favoriteDecks,
            'recentSessions' => $recentSessions->values(),
            'studyDays' => $studyDays,
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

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
