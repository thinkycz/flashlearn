<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class DeckController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->decks()->withCount('cards');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'latest');

        match ($sort) {
            'title' => $query->orderBy('title'),
            'oldest' => $query->oldest(),
            default => $query->latest(),
        };

        $decks = $query->paginate(12)->withQueryString();

        return Inertia::render('Decks/Index', [
            'decks' => $decks,
            'filters' => $request->only(['search', 'sort']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Decks/Create');
    }

    public function store(Request $request)
    {
        $payload = $request->all();
        $payload['cards'] = collect($request->input('cards', []))
            ->filter(function ($card) {
                return filled($card['front_text'] ?? null) || filled($card['back_text'] ?? null);
            })
            ->values()
            ->all();

        $validated = validator($payload, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'visibility' => 'required|in:public,private',
            'cards' => 'nullable|array',
            'cards.*.front_text' => 'required|string',
            'cards.*.back_text' => 'required|string',
        ])->validate();

        $deck = $request->user()->decks()->create([
            ...$validated,
            'slug' => Str::slug($validated['title']) . '-' . uniqid(),
        ]);

        if (!empty($validated['cards'])) {
            foreach ($validated['cards'] as $index => $card) {
                $deck->cards()->create([
                    'front_text' => $card['front_text'],
                    'back_text' => $card['back_text'],
                    'order_index' => $index,
                ]);
            }
        }

        return redirect()->route('decks.show', $deck)->with('success', 'Deck created successfully.');
    }

    public function show(Deck $deck)
    {
        // Must be owner if private
        if ($deck->visibility === 'private' && $deck->user_id !== auth()->id()) {
            abort(403);
        }

        $deck->load(['user', 'cards' => fn($q) => $q->orderBy('order_index')]);

        $progress = null;

        if (auth()->check()) {
            $cardIds = $deck->cards->pluck('id');
            $progressItems = auth()->user()
                ->cardProgress()
                ->whereIn('card_id', $cardIds)
                ->get();

            $masteredCount = $progressItems->where('mastery_score', '>=', 4)->count();
            $dueCount = $progressItems->filter(function ($item) {
                return $item->next_review_at && $item->next_review_at->lte(now());
            })->count();

            $progress = [
                'mastered_count' => $masteredCount,
                'studied_count' => $progressItems->count(),
                'due_count' => $dueCount,
            ];
        }

        return Inertia::render('Decks/Show', [
            'deck' => $deck,
            'isOwner' => $deck->user_id === auth()->id(),
            'isFavorited' => auth()->check() ? auth()->user()->favorites()->where('deck_id', $deck->id)->exists() : false,
            'progress' => $progress,
        ]);
    }

    public function edit(Deck $deck)
    {
        if ($deck->user_id !== auth()->id()) {
            abort(403);
        }

        $deck->load(['cards' => fn($q) => $q->orderBy('order_index')]);

        return Inertia::render('Decks/Edit', [
            'deck' => $deck,
        ]);
    }

    public function update(Request $request, Deck $deck)
    {
        if ($deck->user_id !== auth()->id()) {
            abort(403);
        }

        $payload = $request->all();
        $payload['cards'] = collect($request->input('cards', []))
            ->filter(function ($card) {
                return filled($card['front_text'] ?? null) || filled($card['back_text'] ?? null);
            })
            ->values()
            ->all();

        $validated = validator($payload, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'visibility' => 'required|in:public,private',
            'cards' => 'nullable|array',
            'cards.*.id' => 'nullable|exists:cards,id',
            'cards.*.front_text' => 'required|string',
            'cards.*.back_text' => 'required|string',
        ])->validate();

        $deck->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'visibility' => $validated['visibility'],
        ]);

        // Sync cards
        $keepIds = [];
        if (!empty($validated['cards'])) {
            foreach ($validated['cards'] as $index => $c) {
                if (isset($c['id'])) {
                    $card = $deck->cards()->find($c['id']);
                    if ($card) {
                        $card->update([
                            'front_text' => $c['front_text'],
                            'back_text' => $c['back_text'],
                            'order_index' => $index,
                        ]);
                        $keepIds[] = $card->id;
                    }
                } else {
                    $newCard = $deck->cards()->create([
                        'front_text' => $c['front_text'],
                        'back_text' => $c['back_text'],
                        'order_index' => $index,
                    ]);
                    $keepIds[] = $newCard->id;
                }
            }
        }

        // Delete removed cards
        $deck->cards()->whereNotIn('id', $keepIds)->delete();

        return redirect()->route('decks.show', $deck)->with('success', 'Deck updated successfully.');
    }

    public function toggleFavorite(Deck $deck)
    {
        auth()->user()->favorites()->toggle($deck->id);
        $deck->update(['favorites_count' => $deck->favoritedBy()->count()]);

        return back();
    }

    public function destroy(Deck $deck)
    {
        if ($deck->user_id !== auth()->id()) {
            abort(403);
        }

        $deck->delete();

        return redirect()->route('decks.index')->with('success', 'Deck deleted.');
    }
}
