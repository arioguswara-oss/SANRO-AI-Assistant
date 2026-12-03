# Native cycle 28 — 2026-12-03

Baseline: verified local tree `1f225a3727c9df5c8f37f13c2f724585fd9909d0`, matching GitHub `develop` HEAD `36c3b4bca4bc953b20fc359bbdff2af3d0e57b3b`. Cycle 28 source, test, workflow, matrix, docs and QA ZIP are committed to GitHub `develop` at `93b8188e9ab04d8599a12f7d9693436cc0105548`, tree `3398c346c971b282bde46c1c26d4d3b55a5a9463`; local source commit `d56755c16478ec354b9651fbcd1ad2422748d4cd` has the same tree.

## Completed

1. Added an OpenAI Chat Completions-compatible adapter behind the existing provider interface.
2. Fixed the adapter endpoint to `https://api.openai.com/v1/chat/completions`; no configurable URL can create an SSRF/key-leak path.
3. Required an explicitly injected transport, admin capability and `SANRO_AI_OPENAI_QA === true`. No default network transport exists and the adapter is not registered in customer inference or the current provider plan.
4. Restricted its request to the fixed synthetic grounding fixture and validated bounded model, payload, timeout, redirect, TLS, response size and grounded index-only output.
5. Added a synthetic adapter smoke to CI; updated matrix, installation reference, README/changelog, plugin metadata and the QA ZIP.

## Evidence

- PHP lint: **3/3 PASS** (`providers.php`, plugin entry, new adapter smoke).
- OpenAI-compatible synthetic smoke: **9/9 PASS**, including the fixed endpoint and request limits, synthetic-only prompt, no-transport denial/no external call, malformed key/model rejection and free-text abstention.
- Node syntax (`assets/widget.js`): **PASS**.
- `git diff --check`: **PASS**.
- ZIP integrity and standalone readme: **PASS**, 30 entries.
- QA ZIP: [`sanro-ai-assistant-0.10.3-dev-qa.zip`](../../dist/sanro-ai-assistant-0.10.3-dev-qa.zip).
- SHA-256: `8d6e377fab70f45b545a844068c534f62ceeaf114f0a1874ec86b1e50e2fa26a` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Provider transport was only a local in-memory fixture. No network request, credential, customer data or paid service was used.

## Progress and release limits

- Previous implementation estimate: **66.2%**. Current: **66.5%** (rounded **67%**), change **+0.3 percentage points** from the AI Router row (weight 12) moving from 40% to 42.5%. The [weighted matrix](../feature-matrix-v1.md) documents the fixed weights and source evidence.
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**.
- OpenAI-compatible support is adapter infrastructure only. It is not routed or enabled for customer inference; OpenAI model eligibility, privacy terms and hard no-cost conditions remain unverified. Keep public AI OFF. No extra spend, merge or LIVE deployment occurred.

Next: implement source-only tracking cache/deduplication/budget guards without guessing carrier metadata, mapping external statuses, or calling tracking APIs. **Action Owner: DIAM.**
