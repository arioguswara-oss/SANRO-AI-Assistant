# Cycle 144 — Intelligent Response Fix

- Date: 2026-12-06
- Branch: `develop`
- Baseline: `eea1dae1a61196e932b3409ca671d159461f7e6f`
- Tested source/package commit: `086859e` (Cycle 144 changes and UAT artifact)
- Core version: `0.11.25-dev`
- Bridge: RC9 code was not modified; this is not a new Bridge runtime acceptance.
- Owner routing evidence referenced: receipt `1142`.

## Changes

- Aligned the Groq composer prompt with the validator's exact JSON response contract and included a complete valid example and empty clarification shape.
- Replaced the generic schema rejection with safe, granular reason codes. Diagnostics retain only the code, source IDs, request/token counts, and runtime metadata; provider response text is not logged.
- Reduced the outbound fact envelope from up to 8 facts/3,600 source bytes to at most 5 whole facts/2,000 source bytes. The compact query frame remains the only intent/task representation; redundant title and top-level intent/task copies were removed.
- Retrieval now preserves clause-specific evidence before ranking fill, selects coverage across approved sources, and retains complete WordPress paragraph/table units. The RAG cache version was incremented so cached chunks refresh.
- Current explicit query topics take precedence over stale session hints. Order fallback uses relevant evidence only; DTF incidental use of the word “transfer” no longer creates a payment intent.
- No changes to provider, model, quota, credentials, UI, Bridge, or live settings.

## Verification

- PHP lint: changed `chat.php`, `intelligence.php`, and `rag.php` all PASS.
- `tests/agent-intelligence-smoke.php`: PASS (85 assertions, synthetic provider only).
- `tests/sales-agent-smoke.php`: PASS (181 assertions including the agent suite; synthetic fixtures/provider only).
- New coverage includes Owner UAT consultation variations, multi-intent DTF comparison/care, valid and malformed response schemas with specific reason codes, current-topic precedence, QRIS fallback relevance, privacy, and one-request bound.
- `git diff --check`: PASS.
- No actual Groq/provider request, GitHub Actions, broad audit, Local CI, or LIVE deployment was run.
- Synthetic fixture acceptance is not actual model-quality or LIVE runtime acceptance. Owner UAT remains required.

## Candidate package

- ZIP: `dist/sanro-ai-assistant-0.11.25-dev-cycle144-uat.zip`
- Files: 56; size: 149,602 bytes.
- SHA-256: `e2cc61963b8b9e851c126030f680d77583f8b410d00021dec2e16bf1a146ae82`.
- ZIP integrity: PASS; checksum is also recorded in `dist/SHA256SUMS`.

See `docs/evidence/cycle-144/README.md` and `docs/releases/cycle-144-uat-handoff.md`.
