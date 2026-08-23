<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeckSummaryResource;
use App\Models\Deck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class PublicDeckController extends Controller
{
    public function index(Request $request)
    {
        $query = Deck::where('visibility', 'public')
            ->with('user')
            ->withCount(['cards', 'favoritedBy as favorites_count']);

        if ($request->user()) {
            $query->withExists([
                'favoritedBy as is_favorited' => fn ($favoriteQuery) => $favoriteQuery->where('users.id', $request->user()->id),
            ]);
        } else {
            $query->selectRaw('decks.*, false as is_favorited');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $sort = $request->get('sort', 'newest');
        if ($sort === 'popular') {
            $query->orderByDesc('favorites_count');
        } else {
            $query->latest();
        }

        $decks = $query->paginate(12)->withQueryString()
            ->through(fn ($deck) => (new DeckSummaryResource($deck))->resolve());

        $categories = Deck::where('visibility', 'public')
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->pluck('category');

        return Inertia::render('Public/Decks/Index', [
            'decks' => $decks,
            'filters' => [
                'search' => $request->string('search')->toString(),
                'category' => $request->string('category')->toString(),
                'sort' => in_array($sort, ['newest', 'popular'], true) ? $sort : 'newest',
            ],
            'categories' => $categories,
        ]);
    }

    public function toggleFavorite(Request $request, Deck $deck)
    {
        Gate::authorize('favorite', $deck);

        $user = $request->user();
        $user->favorites()->toggle($deck->id);

        return back();
    }
}
