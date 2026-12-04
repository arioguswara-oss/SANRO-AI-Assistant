# Cycle 91 — Sandra buyer visual preview

2026-12-04. Baseline GitHub develop **4a9747d94f6475996c8952a453e95fb12611152e** (Cycle 90). Candidate **V0.11.2-dev**; existing QA reused. **UAT READY — Owner visual acceptance PENDING. Stop here for Owner review.**

[Actual candidate preview](uat/cycle-91/owner-preview.md) · [Offline gallery](uat/cycle-91/preview.html) · [Benchmark differences](uat/cycle-91/benchmark-differences.md) · [Screenshot hashes/dimensions](evidence/cycle-91/capture-manifest.json).

## Requested visual scope

1. Applied Aksita V1.3 LOCKED preset using native settings only: Sandra Kaoscetak.id/greeting, left-bottom launcher50×50px, radius14px, side/bottom15px, dark #1a1a1a. No widget source/design change. Approved custom apparel/logo asset was unavailable, so the existing default icon was retained and its empty-glyph rendering is documented.
2. Captured actual closed/open widget on desktop1440×1000 and Chromium mobile390×844, with visible header WhatsApp before close. WhatsApp destination is an explicitly synthetic fixture, never clicked or contacted; not a verified Owner phone.
3. Captured FAQ native answer, approved size-guide KB answer, WooCommerce synthetic catalog, guest order form and successful synthetic OTP-verified order result on both viewports. No mocked DOM/response replacements. All order/product/size/price/content is synthetic and labeled on the QA page. OTP stayed private; no real delivery.
4. Saved **14 actual PNGs** and review galleries for GitHub/develop. Screenshots are viewport captures, not generated images or retouched mockups. Existing theme **Twenty Twenty-Five**, not buyer LIVE Flatsome. The gallery needs no running/public service or external assets/API.
5. Recorded differences without redesign: missing logo/default icon renders empty glyph; header WhatsApp is text rather than36×36 icon; mobile outer panel635px versus633px (75% of844) including border; physical keyboard/orientation/safe areas, buyer theme and Studio editor clearance remain unverified. Source currently excludes Studio editor URLs rather than demonstrating reference85px offset. [Detailed comparison](uat/cycle-91/benchmark-differences.md).

## Execution and restoration

The immutable Cycle 88 ZIP was temporarily loaded; all installed candidate files matched source. Existing DB, schema, cron and HPOS reused without provisioning or upgrade/retest. Temporary PHP/TLS proxy listeners bound only to127.0.0.1. Local certificate trust and exact Chromium SPKI pin used; no blanket TLS bypass. Browser permitted only the local TLS origin; MU guard blocked all WordPress HTTP and intercepted synthetic OTP mail. Public inference/provider flags remained OFF; no Groq credential was read and **zero provider requests** were made. Cycle 90 Groq PASS is reused.

First capture stopped at an overly strict harness assertion: WordPress localizes boolean false as an empty string. Server inference gate was false; the harness was corrected to check the falsey value plus absent AI consent control. No product defect/design change was inferred. [Attempt1](evidence/cycle-91/attempt-1/browser.json) and successful restoration are retained.

The next broad capture persisted13 PNGs, then the process was interrupted with exit143 before a complete browser assertion report. Its cause is not established by evidence. QA was explicitly recovered; [attempt2 recovery](evidence/cycle-91/attempt-2/recovery.json) records cleanup/restoration success. A targeted completion run captured only mobile order form/result. The final set has12 retained broad-run PNGs plus2 completion PNGs; no full14-state assertion PASS is claimed. [Capture summary](evidence/cycle-91/browser.json), [completion report](evidence/cycle-91/browser-completion.json). Three completion checks PASS, including native verified order result and no page errors in that run.

Final [orchestrator](evidence/cycle-91/orchestrator.json) reports no error/restoration error, UAT READY, guard removed, loopback listeners closed. Original **V0.11.0-dev** QA package restored byte for byte; wp-config/wrapper unchanged. [Cleanup](evidence/cycle-91/report-cleanup.json) restores widget settings, site title and currency; [independent restored check](evidence/cycle-91/report-restored.json) verifies schema/cron/HPOS/settings/provider accounting, guest gate OFF and removal of run-owned pages/products/orders. No complete DB snapshot was restored and no provider budget/circuit reset. Application usage remains **3/day, 3/month**; no inference reservation occurred.

No real customer data/mail, paid call, external WhatsApp navigation, public port, sudo, wildcard allowance, merge or LIVE deployment. Candidate/package version unchanged; ZIP SHA-256 **bac46a1ecaae7252e3e9114c82ee155d72add43abe7873bb7d8ee4cce5ce9447**. Prior offline regression117/117commands and483synthetic assertions reused for unchanged source; no broad retest or rebuild.

**UAT READY is not visual acceptance.** Owner can now review the screenshots and recorded differences. Implementation estimate remains89.15%, public inference OFF and release NO-GO. No next-cycle development or redesign proceeds before Owner feedback.
