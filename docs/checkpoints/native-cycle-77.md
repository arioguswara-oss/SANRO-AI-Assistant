# Cycle 77 checkpoint — UTF-8 character bounds for public queries

- Previous implementation estimate: **81.70%** (Cycle 76). Current: **82.20%** (**82% rounded**, +0.50 percentage points). Knowledge Base (weight 10) and WooCommerce catalog (weight 10) each advance 2.5 points, adding 0.25 weighted points apiece.
- Runtime acceptance: **BLOCKED**. Input handling and query behavior were verified with local synthetic fixtures only.
- Feature work: Added one shared input normalizer for widget-sized public text. It enforces 160 Unicode characters, caps input bytes at 640, sanitizes text, and rejects invalid UTF-8. Both Knowledge Base questions and WooCommerce product search now use the same policy, so multibyte queries allowed by the widget are not incorrectly rejected by a byte-only limit.
- Source changes: new `includes/input.php`, `includes/actions.php`, `includes/knowledge.php`, plugin entry; `tests/input-text-smoke.php`, `tests/catalog-action-smoke.php`; version/changelog, feature matrix, install guide and standalone QA package updated.
- Branch: `develop`; local source commit **0642a7c4c394ee06fdd36f42571972cdda4878a7**; GitHub source commit **ba261957840eb8fc377a3832e6a97a60b629a316**. The checkpoint commit follows the source update.
- QA evidence: PHP lint passed for helper, affected routes and fixture; `input-text-smoke.php`, `catalog-action-smoke.php`, and `knowledge-source-smoke.php` passed; `git diff --check` passed. Python standard-library `zipfile` build and integrity check passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.52-dev-qa.zip`; SHA-256: `efcb522a63b9777e7571d2ad56cddda8acc8f8bb9165f61bbcff792a0abba614`.
- Material blockers: Isolated WP/Woo runtime/browser remains unavailable. HPOS-on/off and DB behavior are unverified. Provider privacy/no-cost verification remains unset; actual carrier mapping/API is not approved; license server and commercial terms remain pending Owner. No provider/courier API request or additional cost occurred.
- Next: Continue implementation closure toward 90%; comprehensive audit follows the 90% threshold. Runtime acceptance remains separately blocked. Owner action: **DIAM**.
