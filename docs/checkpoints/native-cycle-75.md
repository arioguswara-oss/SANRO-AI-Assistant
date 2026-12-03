# Cycle 75 checkpoint — independent mobile side spacing

- Previous implementation estimate: **81.25%** (Cycle 74). Current: **81.55%** (**82% rounded**, +0.30 percentage points). The widget row (weight 12) advances from 90% to 92.5%, adding 0.30 weighted points.
- Runtime acceptance: **BLOCKED**. Settings, markup and preview behavior used synthetic PHP/Node fixtures only.
- Feature work: Added a bounded mobile side offset independent from desktop side/bottom spacing and mobile bottom spacing. The storefront widget and admin preview both apply the mobile side offset; server-side settings clamp values to 8–80 px.
- Source changes: `includes/settings.php`, `includes/widget.php`, `assets/widget.css`, `assets/admin-preview.css`, `assets/admin-preview.js`; `tests/admin-settings-sections-smoke.php`, `tests/settings-kb-picker-smoke.php`, `tests/admin-preview-smoke.cjs`; benchmark note, version/changelog, feature matrix, install guide and standalone QA package updated.
- Branch: `develop`; local source commit **5e46f8439d9137b5f35fd63d8eade3fc3c128cf1**; GitHub source commit **b7310c81bf64a4cee11d199d5b0dc5d851c566d8**. The checkpoint commit follows the source update.
- QA evidence: PHP lint passed for settings/widget and fixtures; admin settings, safe-bound sanitization and preview smoke fixtures passed; Node syntax checks passed for preview and fixture; `git diff --check` passed. Python standard-library `zipfile` build and integrity check passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.50-dev-qa.zip`; SHA-256: `a7d0e54d2efed3052a7d0da1fc0c8de3dbf76c8c1e6a0d9492f0bda26a6ca71b`.
- Material blockers: Isolated WP/Woo runtime/browser remains unavailable; Aksita V1.3 visual and mobile/editor clearance acceptance remain pending. Provider privacy/no-cost verification remains unset; actual carrier mapping/API is not approved; license server and commercial terms remain pending Owner. No provider/courier API request or additional cost occurred.
- Next: Continue implementation closure toward 90%; comprehensive audit follows the 90% threshold. Runtime acceptance remains separately blocked. Owner action: **DIAM**.
