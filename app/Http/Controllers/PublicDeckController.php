<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicDeckController extends Controller
{
    public function index(Request $request)
    {
        $query = Deck::where('visibility', 'public')
            ->with('user')
            ->withCount('cards');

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

        $decks = $query->paginate(12)->withQueryString();

        $categories = Deck::where('visibility', 'public')
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->pluck('category');

        return Inertia::render('Public/Decks/Index', [
            'decks' => $decks,
            'filters' => $request->only(['search', 'category', 'sort']),
            'categories' => $categories,
        ]);
    }

    public function toggleFavorite(Request $request, Deck $deck)
    {
        if ($deck->visibility === 'private' && $deck->user_id !== auth()->id()) {
            abort(403);
        }

        $user = $request->user();
        $user->favorites()->toggle($deck->id);

        $deck->update(['favorites_count' => $deck->favoritedBy()->count()]);

        return back();
    }
}
