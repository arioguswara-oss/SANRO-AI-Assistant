# Personal Use RC2 — Cycle 106

**RC READY**, 2026-12-04. Repository `arioguswara-oss/SANRO-AI-Assistant`, target `develop`, source `0.11.12-dev`, parent baseline `8773da2e3937b2a44f55af954ceb98f03182ac44` (Cycle 105). This package prepares the private personal-use pilot. It was not merged or deployed to LIVE.

## Package

- ZIP: [`dist/sanro-ai-assistant-0.11.12-dev-personal-use-rc2.zip`](../../dist/sanro-ai-assistant-0.11.12-dev-personal-use-rc2.zip)
- SHA-256: `c040c662b0259b57340fe42facdb9923fd20a764efcc24091e58a7e5af181479`
- 43 plugin files; release ZIP is byte-identical to the tested deterministic QA ZIP. [Integrity evidence](../evidence/cycle-106/package-integrity.json), [SHA256 manifest](../../dist/SHA256SUMS).

## What changed

- Standalone provider settings select Groq or OpenRouter. Groq is fixed to `openai/gpt-oss-20b`; OpenRouter models are constrained to `:free`. Explicit Groq-to-OpenRouter fallback is available only after a transport failure, with per-question consent and separate OpenRouter privacy/no-cost gates. Explicit abstention does not fall through. Paid fallback stays unavailable; all public/provider gates default OFF.
- Dashboard credential replace/delete stores provider-bound AES-256-GCM ciphertext in a separate non-autoload WordPress option. Values are never returned to the dashboard or provider status surface. Deleting a dashboard credential stores a non-autoload tombstone to suppress a legacy server constant without editing server configuration. Legacy constants continue to work until overridden or deleted. Changing WordPress auth salts makes old encrypted credentials unreadable; replace them from the dashboard after a salt rotation.
- “Test Connection” is an explicit administrator action over HTTPS, nonce/capability checked, synthetic prompt only, once per user/minute, bounded by existing daily/monthly reservations and a provider circuit. No provider request was performed for this RC.
- Private Pilot is an authenticated HTTPS-only administrator dashboard with nonce-protected AJAX, private no-store headers, deterministic FAQ/KB response, public catalog price/stock and WhatsApp availability. It has no order identifier or customer lookup input. Guest verification, order/payment ownership, resi and shipment status were exercised only with isolated synthetic QA fixtures; customer ownership checks remain in the customer routes.
- Guest/order and shipment gates now have internal settings, default OFF. AgenWebsite 9.3.0 selects native WooCommerce metadata automatically only when explicit shipment verification is enabled and custom mapping fields are empty. No second courier list/API, polling or webhook is added.
- Visual Sandra Baseline V1 and SANRO Studio source remain unchanged. No commercial license activation or enforcement is introduced.

## Acceptance evidence

The native workflow passed **40 PHP smoke programs / 693 assertions**, plus the separate settings-section program (**19 assertions**); PHP syntax lint, JavaScript syntax checks, two Node browser-DOM tests and `git diff --check` also passed. WPCS was not rerun because the Owner stopped cosmetic remediation; the changed source was not a formatting batch.

The existing isolated WordPress/WooCommerce candidate run passed **59 checks**: 3 baseline, 36 candidate fixtures, 4 cleanup, 11 restoration and 5 orchestrator. It verified settings preservation for synthetic Sandra identity/appearance, 14 KB IDs, 7 FAQs, 4 quick actions and WhatsApp; non-autoload encrypted storage and masked dashboard; deterministic FAQ with public AI OFF; synthetic product price/stock, paid order, owner-only snapshot, guest OTP consume/replay, JNE/JNT metadata, conflicting/missing AWB and shipment opt-out. QA used no real customer data, no actual provider/email/courier request, no blocked HTTP attempt and no extra cost.

Runtime started from the existing QA package (older than LIVE RC1); the preservation source was a synthetic fixture matching the Cycle 105 LIVE counts, not a read/copy of LIVE settings. AgenWebsite itself was absent in QA, so its 9.3.0 version constant was simulated while exercising real WooCommerce metadata storage/reads. The original QA package was restored byte-for-byte, synthetic records and temporary credential removed, `wp-config.php` and wrapper unchanged, external deny guard removed, provider budget retained at day/month **3/3**, circuit unchanged. See [runtime evidence](../evidence/cycle-106/orchestrator.json) and phase reports.

Groq and OpenRouter transport tests are synthetic. Public inference, widget, provider test, guest verification, order lookup and shipment gates remain OFF by default. The dashboard can be configured later in the authorized environment; RC readiness does not enable a provider or certify live eligibility, email delivery, installed AgenWebsite runtime or buyer-theme behavior.

## Rollback

See [Personal Use RC2 rollback](personal-use-rc2-rollback.md). No schema migration was introduced. The QA runner restored the exact prior plugin and settings and retained provider budget/circuit state. No production config was changed.
