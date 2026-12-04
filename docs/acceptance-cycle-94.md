# Cycle94 — final integration closure

2026-12-04. Baseline develop `83b4e31c82a311234e1c621cb322c40fdf125dcc`, V0.11.4-dev/Cycle93. Candidate **V0.11.5-dev**. Visual Baseline V1 LOCKED. Five scoped tasks; no further micro-development cycle opened.

## 1. Public Groq wiring, disabled by default

The existing POST `/sanro-ai/v1/knowledge` callback now selects the Groq lane when `SANRO_AI_PUBLIC_GROQ_QA` is exactly boolean true. No extra public endpoint, bypass or alternate paid/provider fallback is registered. Selection alone cannot send: both `SANRO_AI_PUBLIC_GROQ_QA` and `SANRO_AI_PUBLIC_AI_QA`, Groq privacy/no-cost verification constants, TLS, a valid server-side `SANRO_AI_GROQ_KEY`, exact-boolean enabled/provider_test/ai_public_qa settings, positive integer daily<=3/monthly<=30 caps, per-question boolean consent, approved public context, rate admission, budget reservation and the existing shared circuit must permit it. Keys are never fetched from files by this class. These constants/settings were **not enabled on runtime QA**.

Deterministic native FAQ/title/unique relevance runs first without provider usage. Ambiguity may send only matched approved vocabulary and public titles:1536-byte serialized ceiling,128 completion tokens, fixed `openai/gpt-oss-20b`, low reasoning/include_reasoning false. Official `wp_safe_remote_post`, fixed HTTPS endpoint, TLS verification, no redirects,8-second timeout and64KiB response ceiling. Strict parser accepts only a source index or abstention; final business answer is a bounded local excerpt. Refusals include configured WhatsApp handover. No retry; a failed selected Groq lane cannot fall through to OpenRouter even if its independent gates are eligible.

The existing widget consent/readiness function recognizes Groq without changing widget renderer/CSS/JS/settings/icons. Admin Groq QA remains separately gated. `Feature_QA::ranker` cannot create an OpenRouter lane when Groq is selected. Readiness never reserves or sends.

**10 targeted programs /239 assertions PASS**; broad offline regression **125 commands /635 assertions PASS**. Public tests invoke the real REST callback/KB/router/parser with a synthetic WordPress HTTP function; they do not establish a new HTTP session or public/live provider acceptance. [Targeted](evidence/cycle-94/targeted.json), [broad](evidence/cycle-94/static.json).

## 2. AgenWebsite metadata verification

Official documentation reviewed on2026-12-04:

- [Tracking Pengiriman](https://www.agenwebsite.com/documentation/agenwebsite-shipping/tracking-pengiriman/) explains customer tracking and names `[agenwebsite_tracking_title]` and `[agenwebsite_tracking_number]` as email template placeholders. These are **not verified database metadata keys**.
- [Generate Resi](https://www.agenwebsite.com/documentation/agenwebsite-shipping/generate-resi/) describes AWB callbacks and optional order completion after delivery, without publishing an exact versioned WooCommerce metadata schema.
- [Auto-Refresh Tracking](https://www.agenwebsite.com/documentation/agenwebsite-shipping/auto-refresh-tracking/) and [Diagnostic](https://www.agenwebsite.com/documentation/agenwebsite-shipping/diagnostic/) were also checked; neither supplies the required metadata/host contract.

Existing isolated QA plugin directories contain WooCommerce/SANRO/Akismet/Hello, **no AgenWebsite package**. A public search did not identify an authoritative matching source contract. No customer orders or metadata were read, no vendor activation/download purchase, mail or tracking API call occurred. Exact keys, data shapes, plugin version, carrier/status mapping and tracking URL host remain **BLOCKED** pending legitimately supplied matching source or vendor developer documentation. Template placeholders were not copied into configuration. Existing strict metadata guards remain unchanged.

## 3. License foundation independent of commercial decisions

Added `SANRO_AI_Offline_License`, an offline candidate adapter with an explicitly supplied pinned RSA public key (minimum2048bits), SHA-256 signature verification,2048-byte canonical JSON payload, bounded canonical base64 signature, exact schema/version, site binding and integer future expiry. Unknown fields, duplicate/noncanonical JSON, weak/untrusted keys, tampering, foreign site and expiry fail closed. No issuer key is bundled; fixture signing keys are ephemeral in memory. OpenSSL absence reports unavailable. `License::inspect` still defaults OFF and requires the existing administrator/QA gate.

This completes bounded local cryptographic verification for the **candidate protocol**. It does not choose an issuer or commercial service, activate a website, persist entitlements, enforce restrictions, call a server, or promise offline/outage behavior. Owner decisions still required: issuer and pinned-key authority/rotation; term and expiry/grace rules; domain migration/rebinding; revocation/offline/outage behavior; issuance/activation endpoint and enforcement scope. These decisions cannot be inferred from synthetic signatures.

## 4. Comprehensive audit preparation

WPCS is now executed rather than tooling-blocked: official WPCS3.4.1/PHPCS3.13.6, dependencies locked in [audit-composer.lock](evidence/cycle-94/audit-composer.lock). Composer PHAR SHA-256 checked against its official distribution; XML package downloaded with repository checksum verification and extracted only in `/tmp`; extensions loaded for audit processes only. No sudo/system install/runtime PHP modification. Composer plugins/scripts disabled. No PHPCBF, ignore-platform switch, rules exclusion or suppression applied.

**WPCS FAIL:16,596 errors /703 warnings /16,447 fixable across33 PHP files.** Same scanner on immutable Cycle93 ZIP:16,263 errors /684 warnings. Delta+333 errors/+19 warnings; no additional security/DB source-code category count (119 in both). Formatting/docblocks dominate, but standards compliance is not inferred from that fact. [Audit and compatibility gaps](audit-cycle-94.md), [summary](evidence/cycle-94/wpcs.json), [complete compressed findings](evidence/cycle-94/wpcs-full.json.gz), [baseline comparison](evidence/cycle-94/wpcs-baseline-summary.json).

PHPCompatibilityWP2.1.8/PHPCompatibility9.3.5 scan configured8.0–8.5 reports **zero findings**. This older engine does not establish full PHP8.x compatibility; only local PHP8.5.4 syntax/fixtures executed. Multiple PHP versions, actual Studio/buyer theme, physical devices, persistent cache and wider payment/catalog topology remain acceptance gaps. Prior WordPress7.1.5/WooCommerce11.3.1/HPOS/concurrency/TLS/rollback evidence reused, not rerun or relabeled.

## 5. Package, preservation and disposition

`dist/sanro-ai-assistant-0.11.5-dev-qa.zip`,40 files, SHA-256 **e33f9825cbbd283974e9b74d73a20c8743fb36584e9bec588a3ed1b10aab7540**. Every packaged source byte matches; previous ZIP immutable. [Integrity](evidence/cycle-94/package-integrity.json), [checkpoint](checkpoints/native-cycle-94.md), [matrix](feature-matrix-v1.md).

Existing QA was only read for usage/gates: original V0.11.0-dev remains installed, daily3/monthly3, public inference OFF, `WP_HTTP_BLOCK_EXTERNAL=true`, no accessible-host allowlist/public Groq gate. No candidate install, customer access, actual API request, key-file read, counter/circuit reset, mail, port, Studio change, extra cost, merge or LIVE deployment. [Read-only observation](evidence/cycle-94/runtime-readonly.json).

Implementation estimate conservatively **89.15% unchanged**; no artificial90% claim for a wiring fixture or audit. Source integration closure is PASS within the synthetic scope; release remains **NO-GO** for the material vendor/license authority, WPCS remediation and compatibility/Owner acceptance gaps above. Public/paid inference remain OFF. Checkpoint target: develop, exact baseline parent, non-force update.
