# Cycle 145 — AI Engine Simplification

- Date: 2026-12-06
- Branch: `develop`
- Baseline HEAD: `95dcd507ded0bf5ee7f393e76ff755f3d9d8492e`
- Tested implementation commit: `8bf62fcbdc7ec10f921c38742bccf6f146812add`
- Core version: `0.11.25-dev`
- Bridge RC10: unchanged; existing LIVE verification reused, no new Bridge runtime test.
- Owner evidence baseline: receipts 1156–1160 (as supplied in Cycle 145 mandate).

## Implementation

- Retrieval scores explicit buyer intent coverage alongside lexical ranking, and evaluates clauses independently so DTF comparison, durability, design compatibility, and care can select complementary approved evidence. Latest query remains authoritative over session hints.
- Context size now uses the final serialized API request for preflight and the transport reservation. Reservation equals serialized body bytes + configured completion token ceiling + 512-token framing margin. The transport applies the same calculation and 5,500-token envelope; arbitrary query/fact truncation and the duplicate 2,400-byte check were removed. The existing five-fact cap and required-facet coverage remain.
- Claim validation reports structural, source-reference, privacy, semantic-support, and material-negation reasons. It permits supported paraphrase without a global lexical whitelist; critical claims remain native/review-only and unsupported claims do not pass.
- Native fallback uses at most one concise approved fact for each covered intent (up to three, 280 bytes each, total ≤720 bytes). It asks an intent-specific clarification when evidence or full coverage is missing; it never dumps article passages.
- No provider, quota profile, credential, source approval, widget, Bridge, or live setting was changed.

## Verification

- PHP lint: changed `chat.php`, `intelligence.php`, `quota.php`, `rag.php` PASS.
- Targeted suite: 10 scripts PASS, 800 PASS assertions in the combined output; includes Benchmark Batch 01 five intents, final serialized API body/envelope equality, claim schema/support/negation, fallback relevance, privacy, sizing, OTP, ownership, Groq model compatibility, and functional routing.
- Source approval fingerprint unchanged in the benchmark regression.
- `git diff --check`: PASS.
- Synthetic provider transport only; actual AI requests: 0. No GitHub Actions, Local CI, deployment, or production merge.
- This is synthetic/code acceptance only. Actual model-answer quality and buyer UAT remain unverified and require Owner testing.

## UAT candidate

- ZIP: `dist/sanro-ai-assistant-0.11.25-dev-cycle145-uat.zip`
- Plugin files: 56
- Archive size: 150526 bytes
- SHA-256: `d631b295667c0b85e673c82f02df4a5621f80b0b962b31fa428971ff192e7d16`
- ZIP integrity and packaged-source byte comparison: PASS.

Evidence log: `docs/evidence/cycle-145/targeted-tests.log`.
