# FlashLearn UI Audit

## Goal

Make the product feel focused and obvious: find a deck, understand what is due, study it, and move on. The dark-cyan identity remains, while decorative and unsupported product claims are removed.

## Problems Confirmed

- Core mobile destinations were missing from navigation.
- The dashboard repeated information in oversized, gradient-heavy cards and pushed the primary study action too far down the page.
- Empty backend filter payloads could produce blank sort controls.
- Labels were visually present but not consistently associated with form fields.
- Delete actions used native confirmation dialogs and backend flash messages were not exposed to the interface.
- Authentication screens contained internal design commentary, a remote illustration, and controls for unsupported social login behavior.
- The landing page advertised unsupported AI, premium, scale, ratings, testimonials, and analytics claims.
- Remote fonts and Material Symbols could fail; failed icons rendered their names as visible text.
- A large marketing footer and a dormant sidebar made signed-in pages noisier than necessary.
- Study cards exposed both faces to assistive technology and did not account for reduced-motion preferences.

## Canonical Direction

### Visual system

- Use the existing charcoal and cyan palette with restrained gradients.
- Use system fonts so the interface is fast and independent of third-party font services.
- Use local SVG icons with consistent size, stroke, and accessible labeling.
- Keep radii and shadows modest so hierarchy comes from spacing and contrast rather than decoration.
- Keep one clear primary action per section; secondary actions use quieter button treatments.

### Navigation and shells

- Provide the same core destinations on desktop and mobile: Dashboard, My Decks, and Community.
- Keep the signed-in shell to a top navigation bar, focused page content, and a compact footer where needed.
- Use a centered, responsive authentication shell without promotional side panels.
- Reserve the full marketing footer for the public landing experience.

### Product hierarchy

- Dashboard: resume an active session or review due cards first; supporting statistics stay compact.
- Deck detail: show ownership, visibility, card count, and the study decision without competing actions.
- Study: make due review the default and full-deck practice an explicit alternative.
- Forms: use plain language, persistent labels, nearby validation, clear save state, and reversible interactions where possible.
- Empty states: explain what happened and provide one useful next action.

### Accessibility baseline

- Every input, select, and textarea has an associated label.
- Focus is visible; dialogs expose titles and keyboard-safe close behavior.
- Flash feedback uses an `aria-live` region.
- Icon-only controls have accessible names.
- Flashcards expose only the current face to assistive technology and respect reduced motion.
- Responsive layouts avoid horizontal overflow at phone and desktop widths.

## Scope Boundaries

This polish pass does not introduce AI generation, social authentication, payments, premium tiers, a light theme, or a global study queue. Product copy describes only behavior backed by the application.

## Implementation Map

- Theme and base controls: `resources/css/app.css`
- Shared navigation and feedback: `resources/js/Components/Navbar.vue` and `resources/js/Layouts/AuthenticatedLayout.vue`
- Public experience: `resources/js/Pages/Welcome.vue` and `resources/js/Pages/Public/Decks/Index.vue`
- Deck management: `resources/js/Pages/Decks/`
- Study journey: `resources/js/Pages/Study/`
- Account experience: `resources/js/Pages/Auth/` and `resources/js/Pages/Profile/`

Final responsive and interaction evidence is recorded in `docs/verification/2026-08-23-project-hardening-verification.md`.
