# Cycle 146 — Targeted AI Fix

- Date: 2026-12-06
- Branch: `develop`
- Baseline HEAD: `c89ee140f901d6c0c0bcd88525f11cad28494425`
- Candidate core: `0.11.26-dev`
- Bridge RC10: unchanged; Owner-supplied LIVE verification reused.
- Owner evidence baseline: receipt 1164. No LIVE/provider access performed.

## Changes

- RAG source ranking now compares the buyer's explicit definition/comparison/durability intent with source intent. Mismatched source intents reduce ranking; generic internal-link/article-navigation boilerplate is downranked. Selection remains source-based and generic, with no benchmark answer or Post ID hardcoded.
- Claim review no longer treats every numeral as a critical commercial claim. Currency/pricing, stock, order, payment, official size, tracking and policy terms remain review/native gated. Numeric claims absent from cited evidence are rejected explicitly. Supported nontransactional care advice is validated through existing evidence and qualification checks.
- Quota accounting was traced through `SANRO_AI_Quota::post`, exact serialized `body_envelope`, atomic `reserve`, and successful-response `reconcile`. No accounting defect was reproduced. Existing verified-account limits and defaults remain unchanged. Receipt 1164 gives no bucket counters/identity, so its specific budget rejection could have been request/day, month, request/minute, token-minute/day, peer limit, or atomic DB lock/schema denial; the historical cause remains undetermined.
- No UI, provider, credential, Bridge, KB approval, LIVE configuration, quota, counter, or circuit changes.

## Verification

- PHP lint: changed RAG, intelligence, plugin entry, and regression test PASS.
- Targeted synthetic suites: `sales-agent-smoke.php` 216 PASS; `quota-policy-smoke.php` 18 PASS; `usage-smoke.php` 8 PASS; `private-chat-smoke.php` 48 PASS; `groq-public-smoke.php` 66 PASS. Total: 357 PASS, 0 FAIL.
- Sales suite retains Batch 01 coverage, including two prior PASS scenarios, and adds intent-specific definition/comparison/durability ranking, low-risk supported claim handling, commercial claim classification, fallback relevance and privacy checks.
- Reused unaffected Cycle 145 evidence: 800 assertions PASS, plus existing Hermes Local CI receipt; no Local CI rerun.
- Actual Groq requests: 0. No GitHub Actions, Bridge change, deployment or production merge.

## UAT package

- ZIP: `dist/sanro-ai-assistant-0.11.26-dev-cycle146-uat.zip`
- SHA-256: `72be48fb3097b948c7458c3b448cd5af145c8ada63527bac0dee761ffb1b41f6`
- Size: 150,914 bytes; 56 plugin files; ZIP integrity and packaged-source comparison PASS.
- Actual model answer quality remains pending Owner UAT. This package is synthetic/code acceptance only.

## Commits

- Code commit: `0d2e58ed7a3ff6db4df26da15316b6f6d288f3ad`.
