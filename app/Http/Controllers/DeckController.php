<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeckDetailResource;
use App\Http\Resources\DeckSummaryResource;
use App\Models\Deck;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class DeckController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->decks()
            ->with('user')
            ->withCount(['cards', 'favoritedBy as favorites_count']);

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

        $decks = $query->paginate(12)->withQueryString()
            ->through(fn ($deck) => (new DeckSummaryResource($deck))->resolve());

        return Inertia::render('Decks/Index', [
            'decks' => $decks,
            'filters' => [
                'search' => $request->string('search')->toString(),
                'sort' => in_array($sort, ['latest', 'oldest', 'title'], true) ? $sort : 'latest',
            ],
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
            'cards' => 'required|array|min:1',
            'cards.*.front_text' => 'required|string',
            'cards.*.back_text' => 'required|string',
        ])->validate();

        $deck = DB::transaction(function () use ($request, $validated) {
            $deck = $request->user()->decks()->create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'category' => $validated['category'] ?? null,
                'visibility' => $validated['visibility'],
                'slug' => Str::slug($validated['title']).'-'.uniqid(),
            ]);

            foreach ($validated['cards'] as $index => $card) {
                $deck->cards()->create([
                    'front_text' => $card['front_text'],
                    'back_text' => $card['back_text'],
                    'order_index' => $index,
                ]);
            }

            return $deck;
        });

        return redirect()->route('decks.show', $deck)->with('success', 'Deck created successfully.');
    }

    public function show(Deck $deck)
    {
        Gate::authorize('view', $deck);

        $deck->load(['user', 'cards' => fn ($q) => $q->orderBy('order_index')])
            ->loadCount(['cards', 'favoritedBy as favorites_count']);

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
            'deck' => (new DeckDetailResource($deck))->resolve(),
            'isOwner' => $deck->user_id === auth()->id(),
            'isFavorited' => auth()->check() ? auth()->user()->favorites()->where('deck_id', $deck->id)->exists() : false,
            'progress' => $progress,
        ]);
    }

    public function edit(Deck $deck)
    {
        Gate::authorize('update', $deck);

        $deck->load(['user', 'cards' => fn ($q) => $q->orderBy('order_index')])
            ->loadCount(['cards', 'favoritedBy as favorites_count']);

        return Inertia::render('Decks/Edit', [
            'deck' => (new DeckDetailResource($deck))->resolve(),
        ]);
    }

    public function update(Request $request, Deck $deck)
    {
        Gate::authorize('update', $deck);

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
            'cards' => 'required|array|min:1',
            'cards.*.id' => [
                'nullable',
                Rule::exists('cards', 'id')->where(fn (Builder $query) => $query->where('deck_id', $deck->id)),
            ],
            'cards.*.front_text' => 'required|string',
            'cards.*.back_text' => 'required|string',
        ])->validate();

        DB::transaction(function () use ($deck, $validated) {
            $deck->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'category' => $validated['category'] ?? null,
                'visibility' => $validated['visibility'],
            ]);

            $keepIds = [];
            foreach ($validated['cards'] as $index => $c) {
                if (isset($c['id'])) {
                    $card = $deck->cards()->findOrFail($c['id']);
                    $card->update([
                        'front_text' => $c['front_text'],
                        'back_text' => $c['back_text'],
                        'order_index' => $index,
                    ]);
                    $keepIds[] = $card->id;
                } else {
                    $newCard = $deck->cards()->create([
                        'front_text' => $c['front_text'],
                        'back_text' => $c['back_text'],
                        'order_index' => $index,
                    ]);
                    $keepIds[] = $newCard->id;
                }
            }

            $deck->cards()->whereNotIn('id', $keepIds)->delete();
        });

        return redirect()->route('decks.show', $deck)->with('success', 'Deck updated successfully.');
    }

    public function toggleFavorite(Deck $deck)
    {
        Gate::authorize('favorite', $deck);

        auth()->user()->favorites()->toggle($deck->id);

        return back();
    }

    public function destroy(Deck $deck)
    {
        Gate::authorize('delete', $deck);

        $deck->delete();

        return redirect()->route('decks.index')->with('success', 'Deck deleted.');
    }
}
