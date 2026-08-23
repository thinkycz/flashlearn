# Project Audit Decisions

## Product Decisions

- Keep the existing dark-cyan identity, but simplify density, gradients, navigation, and copy.
- Make study due-first per deck, with an explicit full-deck practice option and no global queue.
- Remove the currently unenforced email-verification flow.
- Replace the landing page with concise, supported, data-backed content.
- Do not add AI generation, social login, premium plans, payments, or a light theme.

## Confirmed Audit Findings

- Public deck, community, and profile responses serialize user email addresses.
- Empty filter payloads are arrays, so the frontend can bind `Array.prototype.sort` and render blank selects.
- Favorite counts are cached independently from the pivot relation and drift after toggles.
- Streaks remain visually active after they expire.
- The headed verification script mutates the developer database and leaves test data behind.
- Mobile navigation omits core destinations; several forms have unlabeled controls.
- Remote icon/font dependencies fail or duplicate each other, and internal design commentary is visible to users.
- At the start of the audit, Composer and npm reported known vulnerabilities and the PHP formatter gate failed.

## Compatibility Rules

- Treat the current dirty working tree as the baseline; never reset or discard user-owned changes.
- Preserve existing route URLs except the removed verification routes.
- Migrate existing study data without resetting the local database.
- Keep password reset and account deletion functional after verification removal.
