# Cycle 84 runtime acceptance — V0.11.0-dev

Date: 2026-12-03. Reused Cycle 83 and the running `/home/sanro/sanro-ai-qa/wpqa` installation/database `sanro_ai_qa`. No provisioning, plugin replacement, dependency installation or version bump. Installed plugin files matched the checkout byte for byte (36 files).

**Result: bounded runtime acceptance PASS — 48/48 runtime checks, 29/29 browser checks and 13/13 independent restoration checks. Release/RC/LIVE remain NO-GO.** These counts are assertion checks, not 90 independent features or full end-to-end sessions. Implementation estimate remains 89.15%; no scope weights changed.

| Authorized task (maximum five) | Executed evidence | Result and boundary |
| --- | --- | --- |
| 1. Native catalog and KB | WordPress REST dispatch on real WP 7.1.5/Woo 11.3.1/MySQL: simple price type/stock, hidden exclusion, variable attribute/stock, approved public KB excerpt/source, private-page exclusion, unknown-answer abstention, no-store response | PASS. No Studio plugin/runtime integration claim. Native formatted price is returned; tax/currency/theme compatibility is not comprehensively certified. |
| 2. Synthetic guest OTP and login ownership | Synthetic WC orders/customers, REST permission callbacks, real SQL challenge creation/HMAC storage/consume, replay/expiry/attempt-cap/billing-change denial, wrong identifier generic response, mail-failure deletion; own/recent-order access and foreign/invalid-nonce/logged-out denial | PASS in both storage modes. TLS is a process-only `HTTPS=on` signal and login uses `wp_set_current_user` plus real WP nonces. Actual HTTPS, cookie login/logout, session expiry, real mail delivery and simultaneous OTP consumers remain unverified. |
| 3. HPOS ON/OFF | Actual `OrdersTableDataStore` and `WC_Order_Data_Store_CPT` selected; full ownership/OTP checks repeated. Official `DataSynchronizer::process_batch` synchronizes only created fixture IDs before switching. | PASS. Woo's pending-sync safety guard retained; no forced storage switch. HPOS restored ON; independent process finds zero pending sync. |
| 4. Schema upgrade/repair | Existing ready schema reused; idempotent migrate, marker 0 → current via real dbDelta, missing OTP expiry-index detection and repair, future-version refusal, lease release and cron presence | PASS. Exercises current migration/repair path on the existing QA database. Not a previous-package upgrade, fresh provisioning or matched DB/package disaster rollback demonstration. No table/customer data dropped. |
| 5. Widget desktop/mobile | Actual WordPress render/localization and installed JS/CSS captured, rendered in real Chromium at 1440×900, 390×844 and 320×568; open/close, FAQ, focus, Escape, clear, input focus, viewport fit and horizontal overflow | PASS for isolated render. Zero page JS errors/network requests. Screenshots retained; small-mobile screenshot visually inspected. Theme integration, full HTTP browser→REST flow, native mobile keyboard/safe-area devices and Aksita comparison remain open. |

## Safety and restoration

- Existing MU `pre_wp_mail` block retained. A process-only later short circuit captures only `@example.test` messages and returns a boolean, preventing PHPMailer. Eight synthetic messages intercepted in the final run (includes Woo notifications); zero real mail sent. OTP values remain in memory and are absent from evidence.
- All WordPress HTTP attempts blocked by `pre_http_request` during the harness; zero attempts occurred. Browser requests blocked; zero attempts occurred. No provider, carrier, license or paid endpoint was enabled or called.
- Guest/login QA constants and the TLS signal exist only in the test process. No wp-config or MU-plugin edit. HTTP access was explicitly rejected with those process flags enabled. An independent process confirms guest/login flags OFF and public AI unavailable afterward.
- Fixture orders, pages, products, variations, users and OTP rows removed; newly introduced rate rows removed. Settings, schema marker and HPOS/sync options restored. Independent checks confirm no synthetic users/pages/products/HPOS orders, no migration lease, no pending order sync, ready schema/indexes, scheduled cron and persistent mail blocking.
- The QA database's normal auto-increment values, Woo cache/transient bookkeeping and scheduled internal work may advance during fixture CRUD. This is cleanup/restoration of the exercised state, not a byte-for-byte DB rollback. No full database backup/restore claim.
- No sudo, new/public listening port, real customer transaction, extra cost, merge, force push or LIVE deployment. Existing Cycle 83 package and safety gates unchanged.

## Harness findings

1. Initial `rest_do_request()` assertions omitted WordPress's outer `rest_post_dispatch` filter, producing a false no-store failure. Corrected the harness to apply the actual registered post-dispatch filters. Production source unchanged. [Initial evidence](evidence/cycle-84/attempt-1-dispatch-harness.json) retained.
2. Initial HPOS switch was correctly refused while synthetic orders were unsynchronized. Added official synchronization of fixture IDs before changing storage and before/after cleanup. The Woo guard was never bypassed. [Initial evidence](evidence/cycle-84/attempt-2-hpos-switch-guard.json) retained.
3. Sandbox denied the database socket and Chromium crashpad socket. Authorized executions outside the sandbox succeeded; no provisioning was retried.

## Evidence and reproduction

- [Runtime report](evidence/cycle-84/cycle-84-runtime.json), [browser report](evidence/cycle-84/cycle-84-browser.json), [independent restoration](evidence/cycle-84/cycle-84-restoration.json).
- [Desktop](evidence/cycle-84/cycle-84-desktop.png), [mobile](evidence/cycle-84/cycle-84-mobile.png), [small mobile](evidence/cycle-84/cycle-84-mobile-small.png), [actual captured widget](evidence/cycle-84/cycle-84-widget.html).
- PHP lint, Node syntax and `git diff --check` passed. Existing Cycle 83 source regression evidence remains applicable because plugin source is unchanged.

From the authorized checkout, using the existing QA DB only:

```bash
/home/sanro/sanro-ai-qa/wpqa eval-file "$PWD/scripts/qa-runtime-cycle-84.php" "$PWD/docs/evidence/cycle-84"
NODE_PATH=/home/sanro/sanro-browser-qa/node_modules SANRO_TEST_CHROMIUM=/home/sanro/.cache/ms-playwright/chromium-1255/chrome-linux64/chrome node scripts/qa-widget-cycle-84.cjs docs/evidence/cycle-84
/home/sanro/sanro-ai-qa/wpqa eval-file "$PWD/scripts/qa-runtime-cycle-84.php" "$PWD/docs/evidence/cycle-84" verify
```

Next acceptance work should address the bounded limitations above and Cycle 83's separate-connection locking/cache, privacy cleanup, provider eligibility, authoritative tracking/license decisions, WPCS and matched rollback requirements. No real provider/email verification is authorized by this report.
