# Native cycle 31 — 2026-12-03

Baseline: verified GitHub `develop` at `a507c7512342b3bad11120f51909f988ba30b2e7`, containing Cycle 30 source, QA ZIP and checkpoint. Cycle 31 Knowledge Base source, dashboard, fixtures, matrix and QA package are committed to GitHub `develop` at `9dea802263713ea30a8dbe7fb9f68a00f4ad2ee3`, tree `459169d6bba74c83a0f11b5d2e351903aae09cba`; local source commit `17dfc3489f8dc5405507ba46ebe373eaa2650ad6` has the same tree.

## Completed

1. Centralized the bounded union of manually configured page IDs and approved URL page IDs (maximum 60).
2. Added an ID-only query for pages that currently exist as published, unprotected WordPress pages.
3. Updated dashboard readiness to show configured page count separately from currently published/unprotected page count, avoiding stale/private IDs being represented as available KB sources.
4. Extended existing Knowledge Base and dashboard fixtures for the public ID query and split counts.
5. Updated weighted matrix, README, install instructions and plugin version; built the QA ZIP.

## Evidence

- PHP lint: **5/5 PASS** (`knowledge.php`, `dashboard.php`, plugin entry and two affected fixtures).
- Knowledge source smoke: **PASS**, including existing bounded allowlist/source behavior and the new published/unprotected ID-only readiness query.
- Dashboard readiness smoke: **PASS**, separate configured versus published counts.
- `git diff --check`: **PASS**.
- ZIP integrity and standalone readme: **PASS**, 31 entries.
- QA ZIP: [`sanro-ai-assistant-0.10.6-dev-qa.zip`](../../dist/sanro-ai-assistant-0.10.6-dev-qa.zip).
- SHA-256: `ed410f6d1db0d4839435a84a719ec4d44cb0773127af8cb250c3b840e3ff05e1` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Synthetic page fixtures only; no WordPress runtime or production content was used.

## Progress and release limits

- Previous implementation estimate: **68.9%**. Current: **69.15%** (rounded **69%**), change **+0.25 percentage points** from the Knowledge Base row (weight 10) moving from 70% to 72.5%. The [weighted matrix](../feature-matrix-v1.md) contains fixed weights and row evidence.
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. Stubbed `get_posts` behavior does not establish WordPress password/query, plugin filtering or real content behavior.
- AI and external carrier calls remain disabled. AgenWebsite keys/status mapping and commercial license decisions remain pending. No extra spend, merge or LIVE deployment occurred.

Next: improve remaining native action/Knowledge Base features with material source behavior; then continue until provider/runtime/Owner blockers are the only remaining gates. **Action Owner: DIAM.**
