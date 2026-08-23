<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicDeckController;
use App\Http\Controllers\StudyController;
use App\Http\Resources\DeckSummaryResource;
use App\Models\Deck;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $popularDecks = Deck::query()
        ->where('visibility', 'public')
        ->has('cards')
        ->with('user')
        ->withCount(['cards', 'favoritedBy as favorites_count'])
        ->orderByDesc('favorites_count')
        ->latest('decks.created_at')
        ->take(6)
        ->get()
        ->map(fn ($deck) => (new DeckSummaryResource($deck))->resolve())
        ->all();

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'popularDecks' => $popularDecks,
    ]);
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Public Deck Browsing
Route::get('/community', [PublicDeckController::class, 'index'])->name('public.decks.index');
Route::get('/profile/{user}', [ProfileController::class, 'show'])->whereNumber('user')->name('profile.show');

Route::middleware('auth')->group(function () {
    Route::post('/community/decks/{deck}/favorite', [PublicDeckController::class, 'toggleFavorite'])->name('public.decks.favorite');

    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Decks
    Route::get('/decks', [DeckController::class, 'index'])->name('decks.index');
    Route::get('/decks/create', [DeckController::class, 'create'])->name('decks.create');
    Route::post('/decks', [DeckController::class, 'store'])->name('decks.store');
    Route::get('/decks/{deck}/edit', [DeckController::class, 'edit'])->name('decks.edit');
    Route::put('/decks/{deck}', [DeckController::class, 'update'])->name('decks.update');
    Route::delete('/decks/{deck}', [DeckController::class, 'destroy'])->name('decks.destroy');
    Route::post('/decks/{deck}/favorite', [DeckController::class, 'toggleFavorite'])->name('decks.favorite');

    // Studying
    Route::post('/study/{deck}/start', [StudyController::class, 'start'])->name('study.start');
    Route::get('/study/{deck}', [StudyController::class, 'show'])->name('study.show');
    Route::get('/study/{deck}/session/{session}', [StudyController::class, 'session'])->name('study.session');
    Route::post('/study/{deck}/session/{session}/answer', [StudyController::class, 'answer'])->name('study.answer');
    Route::get('/study/{deck}/session/{session}/results', [StudyController::class, 'results'])->name('study.results');
});

Route::get('/decks/{deck}', [DeckController::class, 'show'])->whereNumber('deck')->name('decks.show');

require __DIR__.'/auth.php';
