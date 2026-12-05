# Cycle119 — RC9 Intelligent Sales Agent

Baseline develop `4d1ad7d4f5eafa9e38f881299b4fa62d90cdf906`, RC8 V0.11.18-dev. Target V0.11.19-dev Personal Use RC9. Owner reports RC8 LIVE UAT FAILED 5/5, one actual inference/515 tokens and effective 3/day,30/month. These reports supersede any earlier RC8 readiness language. No LIVE configuration, credential or customer data was read or changed in this cycle.

## Five workstreams

1. **Routing:** retain deterministic FAQ, current WooCommerce and sizing locally; route consultation, comparison, recommendations, interpretation and multi-part questions to separately authorized grounded Groq generation. A single topic can require AI. Approved body-content relevance also works without a predefined topic keyword. General payment methods are public business knowledge; personal payment/status/OTP/order/tracking remains ownership-gated. Compound sizing/order and product-price/material questions retain their native facts separately.
2. **Retrieval:** content relevance with inverse document frequency, business intent aliases, heading inheritance and diverse evidence coverage. Do not treat headings as facts. Use a minimal set of source facts, distinguish order procedures from merely mentioning checkout, combine approved sources and preserve fresh approval/status/fingerprint validation. No embedding service, extra tracking integration or external crawler.
3. **Conversation:** natural measurement phrases and fit follow-ups use the reviewed source calculator locally; regular170/73 yields XL54×74, with source qualifiers. No new size formula or hoodie/kids crossover. Session memory remains bounded enum/numeric/catalog hints in the current tab, no raw transcript or persistent AI context. No generic repeated clarification appended to every successful answer.
4. **Training:** immutable system security policy; separately reviewed administrator behavior in a lower-trust message; official source facts and canonical tasks/focus vocabulary separately serialized. Editing instructions revokes their outbound review. Instructions cannot authorize access, establish store facts, change gates or supply prices/stock/payment claims. Existing instructions remain local until explicitly reviewed. Bounded paraphrases require exact source evidence/IDs and conservative vocabulary/negation checks; new facts, numeric/critical claims and unsafe output are rejected. This is not a universal semantic-entailment validator.
5. **Diagnostics/quota:** administrator-only bounded routing ledger with source, Groq skip/deny/attempt result, per-call trusted actual tokens and daily totals; no questions, PII, IP or credentials. Public REST omits diagnostics. Specific quota-column errors now survive the save handler. Verified account limits are visible; local advanced limits are collapsible. Explicit preset consent remains required; no upgrade-induced increase/reset. Atomic token reservation now uses UTF-8 payload bytes + completion cap + framing margin, capped at5,500; legacy pre-reservations retain5,500. Unknown usage/failure stays charged, receipts reconcile once, 429/circuit/no-retry remain shared.

## RC8 diagnosis supported by source

- Generation was attempted only for multiple recognized topics. A single-topic high-score early return could discard consultation and additional parts. Legacy selector required strict matched vocabulary/title candidates.
- Every `bayar/pembayaran` query was classified as private order verification, including general QRIS/payment-method questions.
- Size allowlist rejected natural fillers such as `kira`, `lebih`, `suka`, `agak` before parsing valid measurements.
- Main instructions only compiled a few style words; arbitrary business behavior never reached the model.
- Settings save discarded the specific exception. Operational profile requires verified provider/privacy/no-cost/account caps; merely saving800/24000 cannot override the legacy cap. A fixed5,500-token reservation also constrains throughput even after profile authorization.

These are code-level causes, not a reconstruction of Owner's actual provider logs. No LIVE log/credential inspection or actual inference was performed.

## Acceptance and release boundary

Final evidence is linked from [evidence index](../evidence/cycle-119/README.md), [release](../releases/personal-use-rc9.md), [ledger](../progress-ledger.md) and [rollback](../releases/personal-use-rc9-rollback.md). Test fixtures for DTF/design assistance/QRIS are explicitly synthetic store policies, **not verification that Kaoscetak.id offers those services/payment methods**. Actual answers require corresponding approved current store sources.

Synthetic acceptance demonstrates implementation paths and guards, not Groq model quality. RC9 remains subject to Owner UAT through the actual buyer widget after a separately authorized install. No new provider request, LIVE deployment, quota/circuit reset, paid fallback, other-plugin/theme/hosting edit, cosmetic WPCS audit or license development. Commercial licensing DEFERRED; widget visual baseline LOCKED.

Four earlier QA attempts are retained as non-final evidence: one interrupted, one invalidated by a fixture-contract edit before the process finished, and two exposing the contextless-follow-up punctuation case. All restored QA; that case is now covered by unit variants and passing final runtime checks. Only the frozen final candidate reports establish final runtime acceptance. Original counters/circuits and configuration must compare unchanged after cleanup.

Final local status: **RC9 READY for Owner actual-model buyer UAT**. Seven targeted programs/388 PASS markers (shared fixtures counted per program),56 syntax checks, 149 runtime phase checks plus9 orchestration,45 browser,73 configuration merge,32 SQL guards and22 exact-ZIP/restoration checks PASS. Five final screenshots. No actual provider request or LIVE quality PASS. ZIP SHA256 `ba6d51f60ae2c959845e68feb4cf43f120c580f46fe3a277b155bc1bb8ebb42e`.

Implementation/package/evidence commit `fc81b687afa80a27d3dcee4d68579918337e7fbe` was pushed to develop with expected-parent protection;62 published paths and15 baseline preimages verified. Hosted [run47517884952](https://github.com/arioguswara-oss/SANRO-AI-Assistant/actions/runs/47517884952) failed before execution: runner_id0, no steps. Service/account cause is unverified; no retry or billing/security changes. Local acceptance PASS; hosted CI PASS is not claimed. [Publication](../evidence/cycle-119/publication.json) · [CI receipt](../evidence/cycle-119/github-ci.json).
