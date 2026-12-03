# Cycle 66 checkpoint — group retention with privacy settings

- Previous implementation estimate: **79.10%** (Cycle 65). Current: **79.10%** (**79% rounded**, +0.00 percentage points). This is an admin UX/configuration improvement and does not change feature coverage.
- Runtime acceptance: **BLOCKED**. No WordPress runtime was available or claimed.
- Feature work: Moved the conversation-review retention control out of Business Context and into Privacy & Reporting. The admin settings fixture checks the control appears exactly once in the Privacy section and keeps provider inference OFF and tracking budget status read-only.
- Source changes: `includes/experience.php`, `includes/settings.php`, `tests/admin-settings-sections-smoke.php`; version/changelog, feature matrix, install guide and standalone QA package updated. Matrix summary corrected to 79.10% exact.
- Branch: `develop`; local source commit **b89cffd58687da9e907d2db9b55a2485af1f3dcb**; GitHub source commit **3a7d2d06b0f265a959e8cf105251c605b2c87e47**. The checkpoint commit follows the source update.
- QA evidence: PHP lint passed for settings, experience and fixture; `admin-settings-sections-smoke.php`, `conversation-session-router-smoke.php`, and `review-retention-gate-smoke.php` passed; `git diff --check` passed. ZIP `testzip`, version/stable tag checks passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.41-dev-qa.zip`; SHA-256: `a7a1e6f8e9375dea201c5b585de0c4f862369e48ce06d77b49ecdfbb514e09bf`.
- Material blockers: Isolated WP/Woo runtime/browser remains unavailable; provider privacy/no-cost verification remains unset; actual carrier mapping/API is not approved; license server and commercial terms remain pending Owner. No provider/courier API request or additional cost occurred.
- Next: Improve native variable-product output so visitors receive bounded display labels rather than raw WooCommerce attribute keys/term slugs; continue weighted closure toward 90%. Comprehensive audit and runtime acceptance are deferred. Owner action: **DIAM**.
