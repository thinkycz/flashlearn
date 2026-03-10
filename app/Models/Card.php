<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'deck_id',
        'front_text',
        'back_text',
        'image',
        'order_index',
    ];

    public function deck()
    {
        return $this->belongsTo(Deck::class);
    }

    public function progress()
    {
        return $this->hasMany(UserCardProgress::class);
    }
}
