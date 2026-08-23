<?php

namespace App\Services;

use App\Models\Card;
use App\Models\StudySession;
use App\Models\StudySessionAnswer;
use App\Models\User;
use App\Models\UserCardProgress;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudySessionService
{
    public function __construct(
        protected SpacedRepetitionService $srs
    ) {}

    public function startSession(User $user, int $deckId, string $mode): StudySession
    {
        return DB::transaction(function () use ($user, $deckId, $mode) {
            $activeSession = StudySession::query()
                ->where('user_id', $user->id)
                ->where('deck_id', $deckId)
                ->whereNull('completed_at')
                ->lockForUpdate()
                ->oldest('started_at')
                ->first();

            if ($activeSession) {
                return $activeSession;
            }

            $cards = Card::query()
                ->where('deck_id', $deckId)
                ->orderBy('order_index')
                ->orderBy('id')
                ->get();

            if ($cards->isEmpty()) {
                throw ValidationException::withMessages([
                    'deck' => 'Add at least one card before starting a study session.',
                ]);
            }

            $selectedCardIds = $mode === 'all'
                ? $cards->pluck('id')
                : $this->reviewCardIds($user, $cards);

            if ($selectedCardIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'mode' => 'You are all caught up. Choose all cards to keep practicing.',
                ]);
            }

            return StudySession::create([
                'user_id' => $user->id,
                'deck_id' => $deckId,
                'mode' => $mode,
                'selected_card_ids' => $selectedCardIds->values()->all(),
                'started_at' => now(),
                'total_cards' => $selectedCardIds->count(),
            ]);
        });
    }

    public function recordAnswer(StudySession $session, int $cardId, string $result): bool
    {
        return DB::transaction(function () use ($session, $cardId, $result) {
            $session = StudySession::query()->lockForUpdate()->findOrFail($session->id);

            if ($session->completed_at) {
                throw ValidationException::withMessages([
                    'session' => 'This study session has already been completed.',
                ]);
            }

            if (! in_array($cardId, $this->selectedCardIds($session), true)) {
                throw ValidationException::withMessages([
                    'card_id' => 'The selected card is not part of this study session.',
                ]);
            }

            $card = Card::query()
                ->whereKey($cardId)
                ->where('deck_id', $session->deck_id)
                ->first();

            if (! $card) {
                throw ValidationException::withMessages([
                    'card_id' => 'The selected card does not belong to this deck.',
                ]);
            }

            if ($session->answers()->where('card_id', $cardId)->exists()) {
                throw ValidationException::withMessages([
                    'card_id' => 'This card has already been answered in the current session.',
                ]);
            }

            StudySessionAnswer::create([
                'study_session_id' => $session->id,
                'card_id' => $card->id,
                'front_text' => $card->front_text,
                'back_text' => $card->back_text,
                'result' => $result,
                'answered_at' => now(),
            ]);

            $this->updateCardProgress($session, $cardId, $result === 'knew');

            if ($session->answers()->count() >= $session->total_cards) {
                $this->finalizeSession($session);

                return true;
            }

            return false;
        });
    }

    public function completeSession(StudySession $session): void
    {
        DB::transaction(function () use ($session) {
            $session = StudySession::query()->lockForUpdate()->findOrFail($session->id);

            if ($session->completed_at) {
                return;
            }

            $this->finalizeSession($session);
        });
    }

    public function selectedCardIds(StudySession $session): array
    {
        if (is_array($session->selected_card_ids)) {
            return array_map('intval', $session->selected_card_ids);
        }

        return Card::query()
            ->where('deck_id', $session->deck_id)
            ->orderBy('order_index')
            ->orderBy('id')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    protected function reviewCardIds(User $user, $cards)
    {
        $progress = UserCardProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('card_id', $cards->pluck('id'))
            ->get()
            ->keyBy('card_id');

        $due = $cards->filter(function ($card) use ($progress) {
            $item = $progress->get($card->id);

            return $item?->next_review_at && $item->next_review_at->lte(now());
        });

        $new = $cards->reject(fn ($card) => $progress->has($card->id));

        return $due->concat($new)->pluck('id');
    }

    protected function updateCardProgress(StudySession $session, int $cardId, bool $isCorrect): void
    {
        $progress = UserCardProgress::firstOrCreate(
            ['user_id' => $session->user_id, 'card_id' => $cardId],
            ['times_correct' => 0, 'times_incorrect' => 0, 'mastery_score' => 0]
        );

        $nextReviewData = $this->srs->calculateNextReview($progress->mastery_score, $isCorrect);

        $progress->update([
            'times_correct' => $progress->times_correct + ($isCorrect ? 1 : 0),
            'times_incorrect' => $progress->times_incorrect + ($isCorrect ? 0 : 1),
            'mastery_score' => $nextReviewData['mastery_score'],
            'last_reviewed_at' => now(),
            'next_review_at' => $nextReviewData['next_review_at'],
        ]);
    }

    protected function finalizeSession(StudySession $session): void
    {
        if ($session->completed_at) {
            return;
        }

        $answers = $session->answers()->get();
        $knewCount = $answers->where('result', 'knew')->count();
        $didntKnowCount = $answers->where('result', 'didnt_know')->count();
        $xpEarned = $knewCount * 10;

        $session->update([
            'completed_at' => now(),
            'knew_count' => $knewCount,
            'didnt_know_count' => $didntKnowCount,
            'xp_earned' => $xpEarned,
        ]);

        $user = User::query()->lockForUpdate()->findOrFail($session->user_id);
        $this->updateUserStats($user, $xpEarned);
    }

    protected function updateUserStats(User $user, int $xpEarned): void
    {
        $user->total_xp += $xpEarned;

        $lastStudiedOn = $user->last_studied_on;
        $today = now()->startOfDay();

        if (! $lastStudiedOn) {
            $user->current_streak = 1;
            $user->last_studied_on = $today;
        } else {
            $lastStudiedDay = Carbon::parse($lastStudiedOn)->startOfDay();

            if ($lastStudiedDay->isSameDay($today->copy()->subDay())) {
                $user->current_streak += 1;
                $user->last_studied_on = $today;
            } elseif (! $lastStudiedDay->isSameDay($today)) {
                $user->current_streak = 1;
                $user->last_studied_on = $today;
            }
        }

        $user->save();
    }
}
