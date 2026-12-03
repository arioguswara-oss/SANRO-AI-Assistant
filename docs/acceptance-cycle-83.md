# Cycle 83 acceptance, blockers and rollback plan

Candidate: **V0.11.0-dev QA milestone**. Implementation estimate: **89.15%** from the unchanged feature weights. Runtime acceptance: **BLOCKED, 0 verified runtime gates**. Final release/RC: **NO-GO**. All development is confined to the existing isolated checkout; no LIVE deployment, merge, external API request, real customer transaction or paid fallback occurred.

## Completed milestone

1. Actual grounded KB response engine shares a capped, consent/privacy/cost-gated router with synthetic OpenRouter and injected OpenAI-compatible source selectors. It returns approved source text, never arbitrary provider business answers. Provider exceptions, malformed responses, explicit abstention, budgets and fallback are exercised together.
2. Internal tracking adapter engine integrates verified synthetic order metadata, local cache, atomic option lease, DB serialization, budgets, normalized history, terminal delivery and guaranteed lease release. No default carrier adapter, public refresh route or real carrier API is installed.
3. Login access denies an unready schema; guest OTP and ownership lifecycle evidence is retained. Product/current-customer result iteration stays bounded even if Woo filters return oversized lists. Studio remains unmodified and read-only.
4. Schema readiness repairs stale markers under a migration lease, checks expiry indexes and refuses future-version downgrades. Local license adapter inspection validates site/expiry/status without activation, enforcement or server policy.
5. Consolidated offline regression/audit artifacts and one reproducible standalone development ZIP replace repeated version bumps for these related changes.

## Release blockers and required evidence

| Gate | Specific missing evidence/decision | Next allowed action |
|---|---|---|
| Isolated runtime | Working isolated WordPress/WooCommerce with PHP MySQL driver, disposable DB and browser. Prior installation failures remain recorded; they were not retried. | Supply an authorized working QA runtime; run fresh activation and upgrade using synthetic data. No sudo or changes to LIVE. |
| SQL/locking/cache | Real dbDelta verification, concurrent OTP consume/rate reservations, migration leases and tracking advisory locks across separate DB connections with the actual persistent object cache/proxy topology. | Test lock denial, expired-writer fencing, terminal delivery and cache behavior on that runtime. |
| Provider eligibility/privacy/cost | Independent provider/model eligibility, privacy/data handling and assured no-cost operation. Verification constants remain unset. OpenAI-compatible has no default transport. | Owner-approved evidence is needed before setting verification flags or authorizing any actual request; keep inference OFF. |
| Shipment integration | Verified AgenWebsite metadata/host and approved carrier mapping/transport, terms, privacy, cache policy and budget interpretation. | Review synthetic metadata mapping against supplied authoritative specifications. No guessed keys, live shipment lookup or paid service. |
| License lifecycle | Issuer/server/signing authority, issuance, staging/domain migration and outage/commercial policy. | Owner decisions required. Local adapter QA does not establish token authenticity or activate/enforce a license. |
| Customer/Woo/HPOS | Real mail delivery, session expiry/logout, cross-customer denial, OTP expiry/replay/rate behavior, HPOS on/off, native stock/variation/prices and Studio compatibility. | Execute acceptance on synthetic users/products/orders in isolated runtime. |
| UX/privacy/performance | Real desktop/mobile render, Aksita V1.3 comparison, mobile keyboard, WC/full-page/object cache, consent/retention deletion, load/timing and automated WPCS evidence. | Complete runtime/browser and standards audit; fix any critical/high findings before RC. |
| Release | Runtime acceptance report, limitations sign-off and rollback execution proof. | Build V1.0.0-RC only when required gates pass; final release remains Owner acceptance. |

No further independently closable functional milestone was identified without these integrations/decisions. Implementation stops below 90% rather than adding minor changes to reach a percentage. The comprehensive source/synthetic audit was performed under the explicit instruction to audit at this point.

## Rollback plan — not yet executed

1. Before installing on a future disposable QA site, snapshot its DB, plugin directory, settings, schema markers, cron state and explicit QA constants. Preserve the baseline 0.10.57-dev ZIP and SHA manifest. Never use a production backup for these tests.
2. If activation/upgrade fails, deactivate SANRO AI, leave provider/carrier/license QA flags unset, restore the disposable DB snapshot and previous plugin directory together, then verify schema markers and cron state. The migration is additive/idempotent and does not drop tables, but downgrade safety still requires the matched backup.
3. Do not edit a future schema marker to force an older package to accept a newer database. Restore the matching DB snapshot instead. Migration/refresh leases are bounded; inspect lock state on QA rather than deleting another worker's live lease.
4. Confirm deterministic FAQ/catalog behavior, disabled customer/provider gates, no pending plugin cron after deactivation and no unexpected outbound calls. Retain the failed QA evidence for analysis.
5. Record actual rollback steps/results before RC. No rollback has been executed on WordPress in this environment.

## Historical artifact integrity

GitHub baseline ZIP blobs 0.10.27–0.10.40 differed from the local baseline. Each local archive passes ZIP integrity and matches the existing SHA-256 manifest. Cycle 83 restores those 14 blobs alongside the new package without changing commit history. Plugin source baseline matched; the historical Cycle 28 checkpoint retains its GitHub mapping. See [baseline integrity evidence](evidence/cycle-83-baseline-integrity.json).

## Package

`dist/sanro-ai-assistant-0.11.0-dev-qa.zip` is a development QA artifact with a single `sanro-ai-assistant/` root and no repository tests/docs/secrets. Verify the SHA in `dist/SHA256SUMS` and the Cycle 83 checkpoint. Packaging integrity and reproducibility do not imply runtime acceptance.
