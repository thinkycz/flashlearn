<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use App\Models\StudySession;
use App\Services\StudySessionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class StudyController extends Controller
{
    public function __construct(
        protected StudySessionService $studyService
    ) {}

    public function show(Deck $deck)
    {
        if ($deck->visibility === 'private' && $deck->user_id !== auth()->id()) {
            abort(403);
        }

        $deck->load(['cards' => function ($q) {
            $q->orderBy('order_index');
        }]);

        $progressItems = auth()->user()
            ->cardProgress()
            ->whereIn('card_id', $deck->cards->pluck('id'))
            ->get();

        return Inertia::render('Study/Show', [
            'deck' => $deck,
            'progress' => [
                'studied_count' => $progressItems->count(),
                'mastered_count' => $progressItems->where('mastery_score', '>=', 4)->count(),
                'due_count' => $progressItems->filter(fn ($item) => $item->next_review_at && $item->next_review_at->lte(now()))->count(),
            ],
        ]);
    }

    public function start(Request $request, Deck $deck)
    {
        if ($deck->visibility === 'private' && $deck->user_id !== auth()->id()) {
            abort(403);
        }

        $session = $this->studyService->startSession($request->user(), $deck->id);

        return redirect()->route('study.session', ['deck' => $deck->id, 'session' => $session->id]);
    }

    public function session(Deck $deck, StudySession $session)
    {
        if ($session->user_id !== auth()->id() || $session->deck_id !== $deck->id) {
            abort(403);
        }

        if ($session->completed_at) {
            return redirect()->route('study.results', ['deck' => $deck->id, 'session' => $session->id]);
        }

        $answeredCardIds = $session->answers()->pluck('card_id')->toArray();
        $cards = $deck->cards()->orderBy('order_index')->get();

        $nextCard = $cards->firstWhere(function ($card) use ($answeredCardIds) {
            return !in_array($card->id, $answeredCardIds);
        });

        if (!$nextCard) {
            $this->studyService->completeSession($session);
            return redirect()->route('study.results', ['deck' => $deck->id, 'session' => $session->id]);
        }

        return Inertia::render('Study/Session', [
            'deck' => $deck,
            'session' => $session,
            'card' => $nextCard,
            'total' => $cards->count(),
            'current_index' => count($answeredCardIds) + 1,
            'answered_count' => count($answeredCardIds),
        ]);
    }

    public function answer(Request $request, Deck $deck, StudySession $session)
    {
        if ($session->user_id !== auth()->id() || $session->deck_id !== $deck->id) {
            abort(403);
        }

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

        $this->studyService->recordAnswer($session, $validated['card_id'], $validated['result']);

        return redirect()->route('study.session', ['deck' => $deck->id, 'session' => $session->id]);
    }

    public function results(Deck $deck, StudySession $session)
    {
        if ($session->user_id !== auth()->id() || $session->deck_id !== $deck->id) {
            abort(403);
        }

        $answers = $session->answers()->with('card')->get();

        return Inertia::render('Study/Results', [
            'deck' => $deck,
            'session' => $session,
            'answers' => $answers,
        ]);
    }
}
