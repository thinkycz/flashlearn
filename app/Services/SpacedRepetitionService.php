<?php

namespace App\Services;

use Carbon\Carbon;

class SpacedRepetitionService
{
    /**
     * Calculate the new mastery score and next review date based on whether the answer was correct.
     */
    public function calculateNextReview(int $currentMastery, bool $isCorrect): array
    {
        $newMastery = $currentMastery;

        if ($isCorrect) {
            $newMastery = min($currentMastery + 1, 5);
        } else {
            $newMastery = max($currentMastery - 1, 0);
        }

        $daysToAdd = match ($newMastery) {
            0 => 0,
            1 => 1,
            2 => 3,
            3 => 7,
            default => 14,
        };

        return [
            'mastery_score' => $newMastery,
            'next_review_at' => $daysToAdd === 0 ? now() : now()->addDays($daysToAdd),
        ];
    }
}
