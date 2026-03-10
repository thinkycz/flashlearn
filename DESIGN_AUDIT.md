# Design Audit

## Overview
The Stitch screens for FlashLearn shared a clear dark product direction, but they drifted in execution. The implementation normalizes those screens into one production-ready system and extends that same system across the entire existing app, including non-Stitch pages such as account settings and secondary auth flows.

## Major Inconsistencies Found

### Logo
- Different icon glyphs appeared across screens: `style`, `layers`, and `bolt`.
- Wordmark treatment was mostly consistent, but icon shape and fill varied.

### Header
- Header heights varied between product and auth screens.
- Some screens used marketing links, others used tool/action buttons, and others implied tabs.
- Sticky behavior and backdrop treatment were similar but not identical.

### Footer
- Some screens used a dense multi-column footer, some a minimal copyright row, and some no meaningful footer structure.

### Typography
- Most dark product screens used `Lexend`.
- Auth screens drifted to `Plus Jakarta Sans`, which broke the shared product feel.
- Heading weights and supporting copy scale were inconsistent.

### Colors
- The strongest recurring palette used:
  - background `#101c22`
  - primary `#0da6f2`
  - darker card/surface blues and teals
- Auth screens drifted to `#3c83f6` and indigo/violet-heavy gradients.
- Some bold-gradient screens introduced strong purple/orange accents that felt decorative rather than foundational.

### Surfaces, Radii, and Shadows
- Cards ranged from flat panels to strong glassy gradients.
- Border radii varied from `rounded-lg` to very soft `rounded-3xl`.
- Shadows varied from subtle to highly promotional.

### Buttons and Inputs
- Primary buttons switched between cyan, blue, and indigo gradients.
- Input shells varied in radius, border weight, and background contrast.
- Secondary actions sometimes appeared as ghost buttons, sometimes as solid pills.

### Navigation and Layout
- Product screens alternated between top-bar-only and top-bar-plus-sidebar patterns.
- Sidebar styling and active-state treatment varied.
- Page headers and content spacing were close, but not systematic.

### Iconography
- Material Symbols were the common set, but icon size and filled-vs-outline usage drifted.

### Unsupported Feature Drift
- Some Stitch outputs implied social auth, pricing, premium upsells, and utility actions that are not backed by the current Laravel app.

## Canonical Choices Made

### Source of Truth
- The landing page dark palette was chosen as the primary color source.
- The most reusable dark product patterns were chosen over one-off bold-gradient experiments.

### Canonical Brand System
- One logo system: cyan rounded-square app mark plus a single FlashLearn wordmark.
- One global font family: `Lexend`.
- One semantic palette:
  - primary: `#0da6f2`
  - primary strong: `#0b8ecf`
  - secondary/accent: light cyan variants
  - success, warning, and danger tokens added for product states
  - dark neutral surfaces standardized around the teal-blue background family

### Canonical Layouts
- One marketing shell for public and auth experiences.
- One authenticated app shell with a unified top nav and optional sidebar.
- Shared container widths, spacing rhythm, and sticky nav behavior.

### Canonical Components
- Standardized button, field, label, error, surface, card, and navigation treatments.
- Material Symbols retained as the single icon set with consistent sizing and color usage.

### Canonical Conflict Resolution
- Social login UI from Stitch was not reproduced as live controls because the backend does not support it.
- Premium/pricing/share/settings drift was adapted to working app behavior instead of leaving dead UI.
- Decorative gradients were kept where they supported brand energy, but not as the base component styling system.

## Why These Choices Were Made
- They matched the majority of the dark Stitch screens.
- They were the most polished and reusable options.
- They improved accessibility and consistency.
- They respected the existing backend capabilities of the app.
- They made the final product feel like one coherent shipped application instead of multiple adjacent mockups.

## System Applied Beyond Stitch
- The normalized design system was applied not only to the nine Stitch-backed screens, but also to all existing app pages:
  - auth recovery and verification flows
  - profile settings flows
  - account security flows
  - deck create/edit/study support screens
  - remaining public/authenticated pages

## Implementation Notes
- Theme tokens live in [`resources/css/app.css`](/Users/longdo/Code/tinycards/resources/css/app.css).
- Shared shells and navigation were normalized in:
  - [`resources/js/Layouts/AuthenticatedLayout.vue`](/Users/longdo/Code/tinycards/resources/js/Layouts/AuthenticatedLayout.vue)
  - [`resources/js/Layouts/SplitAuthLayout.vue`](/Users/longdo/Code/tinycards/resources/js/Layouts/SplitAuthLayout.vue)
  - [`resources/js/Components/Navbar.vue`](/Users/longdo/Code/tinycards/resources/js/Components/Navbar.vue)
  - [`resources/js/Components/Footer.vue`](/Users/longdo/Code/tinycards/resources/js/Components/Footer.vue)
