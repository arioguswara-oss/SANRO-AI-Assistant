# Cycle 100 — AgenWebsite native resi/tracking candidate (2026-12-04)

Baseline 722f49b5925207af3392a31907cd858d5bcfa62d. Owner supplied matching 9.3.0 ZIP, SHA256 adcf9103606aec8d9e3069fc1be97f52f2b4d43c2a37cec30011ddef0ea18fcb. Version confirmed against live plugin inventory. No vendor source copied to GitHub.

Verified contract:
- includes/class-tracking.php:20–21,112–115: primary _woocommerce_agenwebsite_tracking_number / _woocommerce_agenwebsite_tracking_courier.
- includes/function-shipping.php:1255–1263: fulfillment fallback _aw_fulfillment_tracking_number / _aw_fulfillment_courier. Lines1302–1317: stored tracking message/date/checked_at; checked_at also advances on failure (1283–1285), so not a proof of refreshed status.
- includes/class-awb-callback.php:412–418: _aw_fulfillment_tracking_status. Lines425–439: explicit courier DELIVERED/COMPLETED; do not infer delivery from WC status.
- includes/class-international-resi.php:269–283: static official JNE and POS tracking URLs. includes/class-tracking.php:472–488: native order view tracking UI. Tracking license entitlement and live config not independently verified.

Source candidate V0.11.10-dev: optional adapter selected only by exact existing verified admin metadata mapping and SANRO_AI_SHIPMENT_QA gate. Native Woo CRUD read-only. Returns resi, courier, allowlisted stored status if pair matches (manual/untrackable omitted), validated link (JNE/POS source-derived, configured trusted metadata, or authenticated owner native order view). Guest without known direct link receives resi and available stored state only; no guessed URL or order key. No raw courier messages, history, polling, webhook, external API, AI, secret, customer data, or new endpoint. Generic mapping retained; no change to license or LIVE settings. Buyer ownership checks unchanged. Snapshot is stored, not a real-time guarantee; vendor does not cryptographically bind status to AWB.

PHP 8.4.24 isolated lint PASS, 17/17 synthetic helper assertions PASS (local exact helper FNV1a 2e32815a; test body 45f714c2 before repository-relative require path adjustment). Link validator stub in helper test; existing real validator not modified. Integrated runtime, actual WooCommerce order data and package rebuild not run. Previous V0.11.9-dev ZIP remains historical only. No merge/deploy; public inference and paid tracking remain OFF. Source identification CLOSED; implementation candidate committed, integration acceptance pending. No progress percentage increase without runtime evidence.
