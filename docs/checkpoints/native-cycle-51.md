# Cycle 51 checkpoint — origin-checked Knowledge Base readiness

- Previous implementation estimate: **75.30%** (Cycle 50). Current: **75.65%** (**76% rounded**, +0.35 percentage points). Matrix deltas are limited to admin readiness (weight 8, 96.25% → 97.5%) and Knowledge Base source workflow (weight 10, 85% → 87.5%).
- Runtime acceptance: **BLOCKED**. Permalink filters and published-page query are exercised with synthetic fixtures only.
- Feature work: `public_page_ids()` now requires both published/unprotected page status and an effective permalink that remains on the storefront origin. This aligns the dashboard's “available sources” count with `sources()`, which already omits external filtered permalinks. Configured ID count remains distinct from source-ready count.
- Source changes: origin validation on Knowledge Base readiness, synthetic same-origin/external permalink cases, updated matrix, installation QA, changelog, README, standalone readme and QA artifact.
- Branch: `develop`; local source commit **977b81158a6283bae76567b4089b3328562e0990**; GitHub source commit **946ebb07a4fd2b0dce00af6069dabb9f54e09e55**. The checkpoint commit follows the source update.
- QA evidence: PHP lint passed for `knowledge.php`; `knowledge-source-smoke.php` passed page visibility, bounded source, permalink-origin and readiness consistency cases; `dashboard-readiness-smoke.php` passed configured-vs-ready count and preview field filtering; `git diff --check` passed. ZIP `testzip`, version/stable tag and required origin-check member passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.26-dev-qa.zip`; SHA-256: `44c6d9797d523c906e73931bb160eadca20869f49b1c669a42cc3c1d357a4773`.
- Material blockers: runtime WordPress page query/browser/HPOS/cache remains blocked; public AI privacy/no-cost gates remain unset; tracking API/metadata not approved; license issuance/commercial terms pending Owner. No provider/courier API request, cost, merge or deployment occurred.
- Next: continue productive source closure toward 90% before comprehensive audit, without claiming runtime acceptance. Owner action: **DIAM**.
