# Cycle 122 — V0.11.22-dev RC12 READY

- Root cause code evidence: title/facet contamination could select irrelevant complaint passages, and a rejected model completion could fall through to arbitrary snippets. Historic provider text was not logged; exact historic rejection class remains unknowable.
- Owner supplied public Post 781 excerpt verified from kaoscetak.id via WordPress Connector. Tests cover its actual bounded content plus a negative complaint fixture; synthetic only.
- RC12 changes context-aware retrieval, category-specific response validation, relevant fallback, privacy-safe diagnostics, WordPress Media Library logo selection, and opt-in automatic KB discovery for published Pages/Posts/visible Products. Category approvals and outbound sharing remain explicit; automatic discovery has no overall 30-source cap, no recurring crawler and no AI indexing.
- Hermes Local CI: 51/51 PASS, exit 0, 11,301 ms on candidate code commit `51f6792312c651232e4c3f0d74959b8792ddf2e2`; actual AI requests 0. Evidence receipt and log: `docs/evidence/cycle-122/`.
- Package SHA256 `bbbac7f170695c7cacd8e3604f797a5a76c480acbb2d13c1cb7607226b1d92dd` (RC12 ZIP). Final evidence/checkpoint commit follows the tested code commit on `develop`.

# Cycle121 RC11 evidence

## Candidate

- Version: V0.11.21-dev Personal Use RC11.
- Baseline develop: `dcc7c2a0813b0314cae6f54b943406f3b6406648`.
- Source commit SHA tested by Hermes Local CI: deff1d810cc174d54ac82cb0eb97346c4af5f161 (documentation follow-up may advance develop without changing candidate code).
- Package: `dist/sanro-ai-assistant-0.11.21-dev-personal-use-rc11.zip`.
- Package SHA-256: `8c877be4bcffe78b0bd6ccda8a4b6fed5de4933456b2575be74eaf753ec59b13`.
- ZIP integrity: `unzip -t` PASS; 55 plugin files; deterministic timestamp build.

## Validation performed

- Existing `native-smoke.yml` run locally from the pinned candidate tree: **51/51 steps PASS**, exit code 0, duration 8,517ms. Full captured output: [compressed native-smoke log](native-smoke.log.gz).
- Offline static/synthetic suite: **175 checks, 0 failures, 1,639 assertions PASS** in [static-summary.json](static-summary.json); the full local report hash is retained there.
- Owner UAT regression fixtures include three previously failing categories—DTF/care, design consultation/single item, and order/payment QRIS—with paraphrase variants. They assert retrieval intent coverage, source evidence, no raw buyer sentence in payload, no numeric or transaction data outbound, and unchanged envelope bounds (maximum six facts, 2,400 source bytes, 5,500-byte request envelope).
- Native sizing regression reuses height/weight and loose-fit cases; measurements remain local and provider call count stays zero.
- Synthetic local provider tests verify both Groq models, single call, quotas and routing. No actual provider requests were made by this cycle.
- Local configuration simulation is explicit and makes zero HTTP calls, quota reservations or rate-counter changes. Actual Test Connection remains separately labeled and guarded, and no longer requires disabling public inference.

## Interpretation

These checks establish code routing, sanitization, grounding contract and fallback only. The synthetic completion returns fixture-backed source facts; it does not represent actual model output. **Actual inference and actual answer quality are pending Owner approval and UAT.** `ai_query_sharing_approved` defaults OFF and remains OFF for this release. No cost, API key, production configuration or existing usage/circuit state was touched.

The full `native-smoke.yml` and static report source are retained as compressed/local artifacts. The committed summary records hashes so the evidence can be checked without storing expanded verbose logs.

## Hermes Local CI

Existing isolated Hermes Local CI validated source commit deff1d810cc174d54ac82cb0eb97346c4af5f161: 51/51 PASS, exit 0, 10,514 ms, actual AI requests 0. No workflow rerun on GitHub Actions was requested or performed.

Cycle121 candidate commit deff1d810cc174d54ac82cb0eb97346c4af5f161 passed existing Hermes Local CI: 51/51, exit 0, 10,514ms, zero actual AI requests. Workflow SHA c5f01e73fc3450760bb2ec8b000f4a7fc51b9de6e91b91c321739e952fcd27ee; adapter SHA 6a5a34d9baa26c7c031abd4007a385c4d3bd9275d90549ce1b47649f4a8dd393; raw log SHA e46f58a65f88ab792a49137233cab346f0ca5a657d9431c11bc21b7346256651; receipt SHA ddbda79dd281f440c9d046b4d8a7da3d26795e3544f85481245d8c6c0d4dc77b. See docs/evidence/cycle-121/README.md. Actual model answer quality remains pending Owner UAT.

## Cycle 123 — RC13 (in progress until Hermes CI receipt)

- Architecture: complete WordPress content blocks, local hybrid ranking, structured query-clause frame and claim-to-source responses. No external embeddings or new outbound permissions.
- Safety: verifier and new source-scope approval default OFF; transport circuit no longer trips on quality rejection; existing quota/credential/ownership/HPOS controls retained.
- Acceptance: synthetic retrieval/agent tests pending complete Local CI. Actual provider inference/model quality not run and requires explicit Owner authorization.
- Release: `0.11.23-dev` RC13 ZIP, 56 plugin files, SHA-256 `bf9d753efd39fd5b57aa5b912775c49af2e80185d96b38ba00cacd4c3fbf0b43`. Candidate code commit `948821175bafb4017d4d7006b9c159bd48647a09`; Hermes CI 51/51 PASS, exit 0, 16,546 ms, 0 actual AI requests. Evidence/receipt hashes: `docs/evidence/cycle-123/README.md`. Actual model answer quality remains a material UAT blocker; no provider request was authorized.


## Cycle 124 — RC14 candidate (2026-12-06)

- Baseline: official remote develop `496166772a4144decb81f83ad928f6e5bd048afa`, verified before editing.
- RAG: compact evidence coverage selection, preserve whole passages, do not pad after needs are covered; encoded context reduction preserves required facets or exits before reservation.
- Generation: clearer low-risk natural synthesis prompt, one bounded call by default; no automatic verifier, no external embeddings; native critical-fact routes unchanged.
- Admin: six primary groups; historic routes preserved; AI quota/routing and verifier settings moved into progressive disclosures; setup checklist language simplified.
- Safety: existing query contract, excerpt fingerprint, credential vault, budget, rate, circuit, ownership and consent gates remain. Changed eligible excerpts invalidate the old fingerprint and must be re-reviewed.
- Validation: local native-smoke equivalent 52/52 PASS including admin navigation; Hermes Local CI 51/51 PASS, exit 0, 14,209ms, zero AI requests on `16d280d7a2452bfc1f2caad22109616c2d9d6b87`. Receipt/log in `docs/evidence/cycle-124/`. No live/provider request. No QA screenshots due unavailable WordPress database.
- Release ZIP and SHA: `dist/sanro-ai-assistant-0.11.25-dev-personal-use-rc14.zip`; see `dist/SHA256SUMS`.


## Cycle 143 — Beginner admin navigation CI (2026-12-06)

- Source commit: `5a15a2d8ed2cae4a5d68d80a90219f1fe63e3817`; tested remote develop checkpoint `c55b7d5a006746c2119c43eafcebdd702cf4adf4`.
- PHP lint: targeted changed admin UI and regression fixture PASS; Local CI all PHP lint PASS.
- Targeted regression `admin-navigation-rc14-smoke.php`: PASS, five primary navigation groups, hidden route registration/capabilities, legacy paths, progressive setup disclosure, mobile CSS safeguards.
- Existing Hermes Local CI: **52/52 PASS**, exit 0, 14,365 ms; actual AI requests 0. Workflow SHA-256 `8ca7c229a90f8c3fd690eece76e6267722d085917e3dbcbd3be98baee0d45667`; compressed log and receipt: `docs/evidence/cycle-143/`.
- Bridge RC8 code contract unchanged in Cycle 143 commit. This does not constitute Bridge runtime verification.
- Candidate status: code lint/static/native smoke PASS. Browser/mobile admin UAT and runtime Bridge checks remain pending; not release/runtime-ready. No GitHub Actions validation run, provider request, LIVE deployment, or production merge.


## Cycle 143 Core package handoff (2026-12-06)

- Built UAT-only ZIP `dist/sanro-ai-assistant-0.11.25-dev-cycle143-uat.zip` from the tested code (version 0.11.25-dev, 56 plugin files); deterministic archive validation PASS and packaged admin UI files match source.
- SHA-256: `025989a68429eed2e370166ddbf946f164f0feba737cbcaa8cb5d8c83675905c` (148,658 bytes). Added checksum manifest entry.
- Reused Local CI evidence from Cycle 143: 52/52 PASS; no CI rerun and no AI request. Existing release ZIP was not used because its UI files predated Cycle 143.
- Bridge RC8 code contract preserved; runtime compatibility remains for Owner Human UAT. No install or LIVE deployment; runtime acceptance remains pending.
- Handoff and rollback: `docs/releases/cycle-143-uat-handoff.md`, `docs/releases/cycle-143-uat-rollback.md`.


## Cycle 144 — Intelligent Response Fix (2026-12-06)

- Baseline `eea1dae1a61196e932b3409ca671d159461f7e6f`; Core `0.11.25-dev`; Bridge RC9 unchanged.
- Aligned response prompt and exact validator schema; diagnostics now distinguish response-shape failures without logging provider prose. Reduced evidence envelope and added clause-specific multi-intent retrieval. Current query is authoritative over stale topic hints; fallback is relevance-filtered for payment/order questions.
- PHP lint PASS. `agent-intelligence-smoke.php` 85 PASS; `sales-agent-smoke.php` 181 PASS including agent suite. Mocked provider only, zero actual AI calls. Actual answer quality and runtime acceptance remain pending Owner UAT.
- Candidate UAT ZIP: `dist/sanro-ai-assistant-0.11.25-dev-cycle144-uat.zip`; SHA-256 `e2cc61963b8b9e851c126030f680d77583f8b410d00021dec2e16bf1a146ae82`.
- Evidence: `docs/evidence/cycle-144/`; checkpoint `docs/checkpoints/native-cycle-144.md`; handoff and rollback in `docs/releases/cycle-144-uat-*.md`.


## Cycle 145 — AI Engine Simplification (2026-12-06)

- Baseline `95dcd507ded0bf5ee7f393e76ff755f3d9d8492e`; tested implementation `8bf62fcbdc7ec10f921c38742bccf6f146812add`; Core `0.11.25-dev`; Bridge RC10 unchanged.
- Intent-first multi-clause retrieval, one exact final-request envelope calculation, safer paraphrase/negation claim validation, and bounded relevance-aware native fallback.
- Targeted regression 10 scripts PASS (800 PASS assertions); synthetic only, 0 actual provider requests. Actual answer quality remains for Owner UAT.
- Candidate `dist/sanro-ai-assistant-0.11.25-dev-cycle145-uat.zip`; SHA-256 `d631b295667c0b85e673c82f02df4a5621f80b0b962b31fa428971ff192e7d16`; ZIP/source comparison PASS.
- Evidence/checkpoint/handoff/rollback: `docs/evidence/cycle-145/`, `docs/checkpoints/native-cycle-145.md`, `docs/releases/cycle-145-uat-*.md`.


## Cycle 146 — Targeted AI Fix (2026-12-06)

- Baseline `c89ee140f901d6c0c0bcd88525f11cad28494425`; target `0.11.26-dev`. RAG ranking now aligns definition/comparison/durability source intent and downranks generic internal-link boilerplate; critical-claim classification no longer flags all numerals, while commercial/transactional/policy gates remain.
- Targeted tests: 5 programs / 357 assertions PASS; PHP lint 4/4 PASS; `git diff --check` PASS. Unaffected Cycle145 evidence (800 assertions and Local CI) reused. Actual AI requests 0.
- Budget rejection diagnosis: no accounting defect reproduced in exact-envelope/atomic reservation/reconciliation paths. Receipt 1164 lacks counters for identifying which existing cap/lock denied the slot; no limit, usage counter or circuit was modified.
- UAT ZIP: `dist/sanro-ai-assistant-0.11.26-dev-cycle146-uat.zip`, SHA-256 `72be48fb3097b948c7458c3b448cd5af145c8ada63527bac0dee761ffb1b41f6`. Actual model answer quality remains unverified; Owner UAT required. See `docs/checkpoints/native-cycle-146.md` and `docs/evidence/cycle-146/`.
