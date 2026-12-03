# Cycle 50 checkpoint — localized logged-in order suggestions

- Previous implementation estimate: **75.00%** (Cycle 49). Current: **75.30%** (**75% rounded**, +0.30 percentage points). The change is limited to the customer order UX row (weight 12, 75% → 77.5%) for localized status labels on recent-order suggestions.
- Runtime acceptance: **BLOCKED**. The browser test is a synthetic DOM fixture and not WordPress/WooCommerce account runtime evidence.
- Feature work: recent-order suggestions now share the allowlisted order-status presentation used in the detailed order view. Known core statuses are localized to Indonesian/English; unsupported/custom values render a generic Unknown label and are not exposed as raw status text. Server ownership validation and manual lookup are unchanged.
- Source changes: widget status-label helper and recent-order datalist labels; adversarial synthetic widget fixture covers a known status and a custom status; updated matrix, installation QA, changelog, README, embedded readme and QA artifact.
- Branch: `develop`; local source commit **5a5ec66079edfe44a80228238ff46fa303992963**; GitHub source commit **0bbcf4a2bda4aa3dc31dff4847e257f381f10a2c**. The checkpoint commit follows the source update.
- QA evidence: `node --check` passed for widget source and fixture; `widget-faq-smoke.cjs` passed including localized known and hidden custom status labels; `git diff --check` passed. ZIP `testzip`, version/stable tag and required widget code checks passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.25-dev-qa.zip`; SHA-256: `a196861791e6f661dab197b21d6e5f6d0144df9fb0acdbb54d7399252c1e56ed`.
- Material blockers: runtime customer account, HPOS, browser and cache acceptance remains blocked; provider privacy/no-cost gates remain unset and public inference stays off; tracking carrier mapping/API is not configured; license issuance/commercial terms pending Owner. No provider/courier request, cost, merge or deployment occurred.
- Next: continue toward 90% weighted implementation before comprehensive audit; runtime acceptance remains separately blocked. Owner action: **DIAM**.
