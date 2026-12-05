# Cycle121 — RC11 Intelligent Agent & Simple Admin

- Repository: `arioguswara-oss/SANRO-AI-Assistant`
- Branch: `develop`
- Baseline: V0.11.20-dev RC10, HEAD `dcc7c2a0813b0314cae6f54b943406f3b6406648`
- Candidate: V0.11.21-dev Personal Use RC11
- Pilot: Kaoscetak.id

## Workstreams delivered

1. **Intent & privacy gateway:** generator receives a locally derived JSON frame of enumerated topic/intents and business terms, never the source buyer sentence or session history. New `ai_query_sharing_approved` is false by default and is separately administrator-controlled from public AI activation. Input with numbers/identifiers, contact details, order/payment/OTP indicators or unsafe instruction text fails closed. Native routing remains active.
2. **Grounded synthesis:** RAG uses intent/facet coverage and informative-text quality in ranking, with Indonesian paraphrase patterns for printing/care, design/single order and order/payment. Generator receives the complete sanitized intent frame plus relevant reviewed facts. Existing context bounds (six facts, 2,400 source bytes, 5,500-byte envelope) are unchanged; synthetic owner fixtures confirm coverage without widening the request cap. Relevance/coverage checks are separate from lexical grounding. No local validator is represented as semantic proof.
3. **Agent training/sales:** business behavior may safely mention price, stock or payment; sensitive/override instructions remain rejected. Immutable policy, admin behavior and reviewed source facts retain separate message fields. WooCommerce and sizing remain native-first.
4. **Simple admin:** five-stage resumable setup stays default. Added clear outbound-contract state, recommendation-only quota autofill (local limits only; no account verification, save, reset or activation), and removed the Test Connection dependency on public inference being OFF. Existing provider permission/rate/budget/circuit checks remain.
5. **Acceptance/release:** development tests use synthetic WordPress/provider transport only. No production service or plugin was modified, no API key touched, no live inference request, no budget/circuit reset, paid fallback, merge or deployment performed.

## Evidence and limits

- Cycle120 baseline retained: RC10 actual Groq inference was observed by Owner, while answer quality failed; Local CI native-smoke passed 51/51 on RC10. This historical evidence is not substituted for RC11 model-quality evidence.
- RC11 targeted synthetic sales scenarios cover DTF comparison/care, design help/single order, ordering/QRIS, paraphrases, strict out-of-scope fallback, business-instruction validation, and local sizing/context. They assert no raw query, PII, numeric measurement, OTP, order/payment detail or transcript in generator payload; all requested retrieval facets are covered within unchanged caps.
- Existing WC-first, sizing, OTP/ownership, provider model selector, quota, circuit and admin authorization regressions are re-run through the native-smoke workflow.
- **No actual inference or actual answer-quality PASS is claimed.** The new question-sharing approval remains OFF by default and no real provider request occurred.
- Visual customer widget baseline is unchanged. No browser redesign was made.

## Finalization

Source/package SHA256 and commit SHA are recorded in [release evidence](../evidence/cycle-121/README.md). Local CI result is pinned to the source commit below; CI evidence records exit, duration and run log checksums. ZIP: `dist/sanro-ai-assistant-0.11.21-dev-personal-use-rc11.zip`. Rollback: [RC11 rollback](../releases/personal-use-rc11-rollback.md).
