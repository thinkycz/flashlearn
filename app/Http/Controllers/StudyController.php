<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeckDetailResource;
use App\Http\Resources\DeckSummaryResource;
use App\Models\Card;
use App\Models\Deck;
use App\Models\StudySession;
use App\Services\StudySessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class StudyController extends Controller
{
    public function __construct(
        protected StudySessionService $studyService
    ) {}

    public function show(Deck $deck)
    {
        Gate::authorize('study', $deck);

        $deck->load(['user', 'cards' => fn ($query) => $query->orderBy('order_index')])
            ->loadCount(['cards', 'favoritedBy as favorites_count']);

        $progressItems = auth()->user()
            ->cardProgress()
            ->whereIn('card_id', $deck->cards->pluck('id'))
            ->get();

        $activeSession = auth()->user()->studySessions()
            ->where('deck_id', $deck->id)
            ->whereNull('completed_at')
            ->withCount(['answers as answered_count'])
            ->oldest('started_at')
            ->first();

        return Inertia::render('Study/Show', [
            'deck' => (new DeckDetailResource($deck))->resolve(),
            'progress' => [
                'studied_count' => $progressItems->count(),
                'mastered_count' => $progressItems->where('mastery_score', '>=', 4)->count(),
                'due_count' => $progressItems->filter(fn ($item) => $item->next_review_at && $item->next_review_at->lte(now()))->count(),
                'review_count' => $progressItems->filter(fn ($item) => $item->next_review_at && $item->next_review_at->lte(now()))->count(),
                'new_count' => $deck->cards->count() - $progressItems->count(),
            ],
            'activeSession' => $activeSession ? $this->sessionSummary($activeSession) : null,
        ]);
    }

    public function start(Request $request, Deck $deck)
    {
        Gate::authorize('study', $deck);

        $validated = $request->validate([
            'mode' => ['required', Rule::in(['review', 'all'])],
        ]);

        $session = $this->studyService->startSession($request->user(), $deck->id, $validated['mode']);

        return redirect()->route('study.session', ['deck' => $deck->id, 'session' => $session->id]);
    }

    public function session(Deck $deck, StudySession $session)
    {
        if ($session->user_id !== auth()->id() || $session->deck_id !== $deck->id) {
            abort(403);
        }

        Gate::authorize('study', $deck);

        if ($session->completed_at) {
            return redirect()->route('study.results', ['deck' => $deck->id, 'session' => $session->id]);
        }

        $answeredCardIds = $session->answers()->whereNotNull('card_id')->pluck('card_id');
        $answeredCount = $answeredCardIds->count();
        $selectedCardIds = $this->studyService->selectedCardIds($session);
        $nextCard = null;

        foreach ($selectedCardIds as $cardId) {
            if ($answeredCardIds->contains($cardId)) {
                continue;
            }

            $nextCard = Card::query()
                ->whereKey($cardId)
                ->where('deck_id', $deck->id)
                ->first();

            if ($nextCard) {
                break;
            }
        }

        if (! $nextCard) {
            $this->studyService->completeSession($session);

            return redirect()->route('study.results', ['deck' => $deck->id, 'session' => $session->id]);
        }

        $deck->load('user')->loadCount(['cards', 'favoritedBy as favorites_count']);

        return Inertia::render('Study/Session', [
            'deck' => (new DeckSummaryResource($deck))->resolve(),
            'session' => $this->sessionSummary($session),
            'card' => [
                'id' => $nextCard->id,
                'front_text' => $nextCard->front_text,
                'back_text' => $nextCard->back_text,
                'image' => $nextCard->image,
            ],
            'total' => $session->total_cards,
            'current_index' => $answeredCount + 1,
            'answered_count' => $answeredCount,
        ]);
    }

    public function answer(Request $request, Deck $deck, StudySession $session)
    {
        if ($session->user_id !== auth()->id() || $session->deck_id !== $deck->id) {
            abort(403);
        }

        Gate::authorize('study', $deck);

        if ($session->completed_at) {
            abort(403);
        }

        $validated = $request->validate([
            'card_id' => [
                'required',
                Rule::exists('cards', 'id')->where(fn ($query) => $query->where('deck_id', $deck->id)),
            ],
            'result' => 'required|in:knew,didnt_know',
        ]);

        $completed = $this->studyService->recordAnswer($session, $validated['card_id'], $validated['result']);

        if ($completed) {
            return redirect()->route('study.results', ['deck' => $deck->id, 'session' => $session->id]);
        }

        return redirect()->route('study.session', ['deck' => $deck->id, 'session' => $session->id]);
    }

    public function results(Deck $deck, StudySession $session)
    {
        if ($session->user_id !== auth()->id() || $session->deck_id !== $deck->id) {
            abort(403);
        }

        if (! $session->completed_at) {
            return redirect()->route('study.session', ['deck' => $deck->id, 'session' => $session->id]);
        }

        Gate::authorize('study', $deck);

        $answers = $session->answers()->with('card')->get();
        $deck->load('user')->loadCount(['cards', 'favoritedBy as favorites_count']);

        return Inertia::render('Study/Results', [
            'deck' => (new DeckSummaryResource($deck))->resolve(),
            'session' => $this->sessionSummary($session),
            'answers' => $answers->map(fn ($answer) => [
                'id' => $answer->id,
                'card_id' => $answer->card_id,
                'result' => $answer->result,
                'front_text' => $answer->front_text,
                'back_text' => $answer->back_text,
                'answered_at' => $answer->answered_at?->toISOString(),
                'card' => $answer->card ? [
                    'id' => $answer->card->id,
                    'front_text' => $answer->card->front_text,
                    'back_text' => $answer->card->back_text,
                ] : null,
            ])->all(),
        ]);
    }

    private function sessionSummary(StudySession $session): array
    {
        return [
            'id' => $session->id,
            'deck_id' => $session->deck_id,
            'mode' => $session->mode,
            'total_cards' => $session->total_cards,
            'answered_count' => (int) ($session->answered_count ?? $session->answers()->count()),
            'started_at' => $session->started_at?->toISOString(),
            'completed_at' => $session->completed_at?->toISOString(),
            'knew_count' => $session->knew_count,
            'didnt_know_count' => $session->didnt_know_count,
            'xp_earned' => $session->xp_earned,
        ];
    }
}
