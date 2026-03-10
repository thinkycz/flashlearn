<?php

namespace App\Services;

use App\Models\Card;
use App\Models\StudySession;
use App\Models\StudySessionAnswer;
use App\Models\User;
use App\Models\UserCardProgress;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class StudySessionService
{
    public function __construct(
        protected SpacedRepetitionService $srs
    ) {}

    public function startSession(User $user, int $deckId): StudySession
    {
        $cards = Card::where('deck_id', $deckId)
            ->orderBy('order_index')
            ->get();

        if ($cards->isEmpty()) {
            throw ValidationException::withMessages([
                'deck' => 'Add at least one card before starting a study session.',
            ]);
        }

        return StudySession::create([
            'user_id' => $user->id,
            'deck_id' => $deckId,
            'started_at' => now(),
            'total_cards' => $cards->count(),
        ]);
    }

    public function recordAnswer(StudySession $session, int $cardId, string $result)
    {
        if ($session->completed_at) {
            throw ValidationException::withMessages([
                'session' => 'This study session has already been completed.',
            ]);
        }

        $card = Card::query()
            ->whereKey($cardId)
            ->where('deck_id', $session->deck_id)
            ->first();

        if (!$card) {
            throw ValidationException::withMessages([
                'card_id' => 'The selected card does not belong to this deck.',
            ]);
        }

        if ($session->answers()->where('card_id', $cardId)->exists()) {
            throw ValidationException::withMessages([
                'card_id' => 'This card has already been answered in the current session.',
            ]);
        }

        // Record answer
        StudySessionAnswer::create([
            'study_session_id' => $session->id,
            'card_id' => $card->id,
            'result' => $result,
            'answered_at' => now(),
        ]);

        // Update progress
        $isCorrect = $result === 'knew';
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

    public function completeSession(StudySession $session): void
    {
        $answers = $session->answers;
        $knewCount = $answers->where('result', 'knew')->count();
        $didntKnowCount = $answers->where('result', 'didnt_know')->count();

        $xpEarned = $knewCount * 10; // 10 XP per correct card

        $session->update([
            'completed_at' => now(),
            'knew_count' => $knewCount,
            'didnt_know_count' => $didntKnowCount,
            'xp_earned' => $xpEarned,
        ]);

        $this->updateUserStats($session->user, $xpEarned);
    }

    protected function updateUserStats(User $user, int $xpEarned): void
    {
        $user->total_xp += $xpEarned;

        $lastStudiedOn = $user->last_studied_on;
        $today = now()->startOfDay();

        if (!$lastStudiedOn) {
            $user->current_streak = 1;
            $user->last_studied_on = $today;
        } else {
            $lastStudiedDay = Carbon::parse($lastStudiedOn)->startOfDay();

            if ($lastStudiedDay->diffInDays($today) == 1) {
                // Studied yesterday, consecutive day
                $user->current_streak += 1;
                $user->last_studied_on = $today;
            } elseif ($lastStudiedDay->diffInDays($today) > 1) {
                // Streak broken
                $user->current_streak = 1;
                $user->last_studied_on = $today;
            }
            // If diff is 0, they already studied today, streak stays the same
        }

        $user->save();
    }
}
