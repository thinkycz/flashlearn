<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudySession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'deck_id',
        'mode',
        'selected_card_ids',
        'started_at',
        'completed_at',
        'total_cards',
        'knew_count',
        'didnt_know_count',
        'xp_earned',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'selected_card_ids' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deck()
    {
        return $this->belongsTo(Deck::class);
    }

    public function answers()
    {
        return $this->hasMany(StudySessionAnswer::class);
    }
}
