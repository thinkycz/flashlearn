<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudySessionAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_session_id',
        'card_id',
        'front_text',
        'back_text',
        'result',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'answered_at' => 'datetime',
        ];
    }

    public function session()
    {
        return $this->belongsTo(StudySession::class, 'study_session_id');
    }

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
