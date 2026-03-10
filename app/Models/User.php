<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'total_xp',
        'current_streak',
        'last_studied_on',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_studied_on' => 'date',
        ];
    }

    public function decks()
    {
        return $this->hasMany(Deck::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Deck::class, 'favorites');
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class);
    }

    public function cardProgress()
    {
        return $this->hasMany(UserCardProgress::class);
    }
}
