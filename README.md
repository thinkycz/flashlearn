# FlashLearn

FlashLearn is a Laravel + Inertia flashcard app inspired by Tinycards. Users can create decks, browse community decks, study with spaced repetition, and track streak and XP progress.

## Included flows
- Email/password authentication
- Public community deck browsing
- Deck creation, editing, saving, and deletion
- Study sessions with persisted answers and results
- User profiles with deck, favorite, and study summaries

## Stack
- Laravel 12
- Vue 3 + Inertia.js
- Tailwind CSS
- SQLite

## Local setup
1. Install dependencies:
   ```bash
   composer install
   npm install
   ```
2. Prepare the database and demo data:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Start the app:
   ```bash
   php artisan serve
   npm run dev
   ```

## Demo accounts
- `demo@example.com` / `password`
- `sarah@example.com` / `password`

## Verification
- Tests:
  ```bash
  php artisan test
  ```
- Production build:
  ```bash
  npm run build
  ```
