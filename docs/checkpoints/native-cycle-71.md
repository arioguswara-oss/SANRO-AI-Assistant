# Cycle 71 checkpoint — Unicode-aware Knowledge Base retrieval

- Previous implementation estimate: **80.15%** (Cycle 70). Current: **80.40%** (**80% rounded**, +0.25 percentage points). The Knowledge Base row (weight 10) advances from 90% to 92.5%, adding 0.25 weighted points.
- Runtime acceptance: **BLOCKED**. Retrieval behavior was checked only with synthetic local page sources.
- Feature work: Knowledge Base lexical tokenization now preserves Unicode letters and numbers and uses Unicode-aware splitting. It applies Unicode lowercase when `mb_strtolower` is available and retains a safe ASCII fallback for invalid UTF-8. Accented terms remain available for local source matching; no provider data or user content is sent by this change.
- Source changes: `includes/retrieval.php`, `tests/retrieval-response-smoke.php`; version/changelog, feature matrix, install guide and standalone QA package updated.
- Branch: `develop`; local source commit **278691317ec516b027a4ee96230c5856a55411ab**; GitHub source commit **bef2fe30fdf647f3334f598e4daae4165838f754**. The checkpoint commit follows the source update.
- QA evidence: PHP lint passed for retrieval and fixture; `retrieval-response-smoke.php` and `knowledge-source-smoke.php` passed; `git diff --check` passed. Python standard-library `zipfile` build and integrity check passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.46-dev-qa.zip`; SHA-256: `143e3e44afd7489813f60ceac7c575b1baa1decf350551e3b9975e62cfc55954`.
- Material blockers: Isolated WP/Woo runtime/browser remains unavailable; provider privacy/no-cost verification remains unset; actual carrier mapping/API is not approved; license server and commercial terms remain pending Owner. No provider/courier API request or additional cost occurred.
- Next: Continue implementation closure toward 90%; comprehensive audit follows the 90% threshold. Runtime acceptance remains separately blocked. Owner action: **DIAM**.
