# FlashLearn

FlashLearn is a focused Laravel + Inertia flashcard app. Users can create decks, browse community decks, review cards that are due, practise a full deck, and track streak and XP progress.

## Included flows
- Email/password authentication
- Public community deck browsing and save/unsave
- Deck creation, editing, saving, and deletion (with private deck favorite guards)
- Due-first and full-deck study sessions with resumable progress and persisted results
- User profiles with deck, favorite, study summaries, and profile settings updates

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
   php artisan migrate --seed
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

Run the complete local quality gates from the project root:

```bash
./vendor/bin/pint --test
composer test
npm run lint
npm run build
composer audit --locked
npm audit
npm run test:e2e
```

The E2E command creates and seeds a temporary SQLite database, starts the app on an available local port, runs desktop and mobile Chromium journeys, and removes the temporary data afterward. It never resets or writes to `database/database.sqlite`.

Individual checks are also available:

- PHP tests:

  ```bash
  composer test
  ```

- Frontend lint and production build:

  ```bash
  npm run lint
  npm run build
  ```

- Isolated browser flows:

  ```bash
  npm run test:e2e
  ```
