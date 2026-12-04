# Cycle 106 — SANRO Standalone Configuration & Private Pilot

2026-12-04. `develop` parent: `8773da2e3937b2a44f55af954ceb98f03182ac44` (Cycle 105). Source version `0.11.12-dev`. **Personal Use RC2 READY.** No merge or LIVE deployment.

## Delivered

- Dashboard provider selection Groq/OpenRouter, fixed Groq model, free-only OpenRouter model/fallback, explicit privacy/no-cost gates and budget-bounded synthetic Test Connection.
- Separate AES-256-GCM credential vault with auth-salt-derived key, provider-bound authentication, non-autoload option, replace/delete, status-only masking, legacy server-constant compatibility and dashboard nonce/capability authorization.
- HTTPS administrator-only Private Pilot with nonce-protected AJAX and private no-store responses. Native FAQ/KB, public catalog/price/stock and WhatsApp status are interactive. It exposes no order/customer input; synthetic QA separately exercises verified owner/guest order workflows.
- Internal guest verification, logged-in lookup, shipment verification and metadata mapping controls, all default OFF. AgenWebsite 9.3.0 native selection stays dependent on explicit verification and empty custom mapping.
- Optional Groq→OpenRouter `:free` fallback after transport failure only, requiring explicit selection, per-question consent, separate OpenRouter privacy/no-cost verification, strict vocabulary/title-only selection and its own budget reservation. Provider abstention does not trigger a fallback. No paid fallback.

## Verification

- 40 PHP workflow tests / 693 PASS assertions; standalone settings sections add 19. PHP syntax lint, JavaScript syntax, two Node tests and `git diff --check` PASS.
- QA reports: baseline 3/3, candidate fixtures 36/36, cleanup 4/4, restoration 11/11, orchestrator 5/5 = 59/59.
- Package: `dist/sanro-ai-assistant-0.11.12-dev-personal-use-rc2.zip`, 43 plugin files, SHA-256 `c040c662b0259b57340fe42facdb9923fd20a764efcc24091e58a7e5af181479`.
- Actual QA used only synthetic data. Original package/settings and environment wrapper/config restored; fixture rows and temporary credential removed. Provider day/month budgets remain 3/3, circuit unchanged, public inference OFF and actual outbound/provider/email/courier requests = 0.

## Limits retained

QA started from an older plugin package than LIVE RC1. Preservation test used a synthetic Sandra config matching the approved identity/appearance and Cycle 105 counts (14 KB IDs, 7 FAQs, 4 actions, WhatsApp); no LIVE option was read or written. AgenWebsite 9.3.0 was simulated because the plugin is absent in QA. Its source-verified metadata layout was exercised through real WooCommerce order metadata. No actual provider request, email delivery, live eligibility, production theme or buyer-device acceptance is claimed. Visual Baseline V1 remains locked; SANRO Studio/AgenWebsite/Aksita and production configuration were not changed.

Commercial licensing stays deferred; cosmetic WPCS remediation stays stopped. The historical implementation coverage remains 89.15%; no score increase is inferred from this cycle. See [Cycle 106 acceptance](../acceptance-cycle-106.md), [RC2 package/acceptance](../releases/personal-use-rc2.md) and [rollback](../releases/personal-use-rc2-rollback.md).
