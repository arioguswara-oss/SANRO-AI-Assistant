# Cycle92 — final visual polish, locked Sandra baseline

2026-12-04. Baseline develop **bed3090fffcbddd37d6e39110fc554d5e3dda6d1**. Owner accepts Cycle91 visual concept as **LOCKED Visual Baseline V1**. New immutable candidate **V0.11.3-dev**; design/colors/regular placement/launcher dimensions and existing functions preserved. **Targeted polish regression PASS, ready for Owner review.** Release/public inference remain NO-GO/OFF.

[Before/after Owner preview](uat/cycle-92/owner-preview.md), [offline gallery](uat/cycle-92/preview.html), [capture manifest](evidence/cycle-92/capture-manifest.json).

## Five authorized tasks

1. **Launcher:** no approved Sandra image asset found in repository or QA media; no new logo made. Existing configured avatar support retained. Replace font-dependent emoji fallback with local WordPress Dashicons chat vector; admin preview uses the same vector. Standard UI icon, not new Sandra branding. Attribution included in package.
2. **WhatsApp:** local WordPress WhatsApp vector, decorative SVG with accessible link name/title, exact **36×36px** header target and24px glyph. Existing native wa.me destination/consent behavior retained; no navigation/contact in QA. Admin preview reflects the icon.
3. **Mobile order form:** stack guest-order inputs/buttons full-width at mobile sizes; complete placeholders fit actual390px and320px browser viewports. Existing challenge/verification logic unchanged. Order forms live inside a scrollable secondary-content region; header, primary input and footer remain outside that region.
4. **Viewport/Studio:** border-box fixes635→**633px** outer mobile panel on844px viewport (75%). Remove forced minimum that could exceed a short visual viewport; account for visible viewport, top/bottom/side safe insets and12px top allowance. Existing visualViewport resize/scroll listener drives sizing. Exact editor marker `sanro_studio_editor=1` receives minimum85px mobile clearance; malformed/array/other values remain excluded. Purchase/account/admin/selected-page restrictions retained. **No Studio source/API change.** Actual Studio is absent;70px synthetic toolbar demonstrates native placement and clickable upload/design controls, not full Studio certification.
5. **Regression/package:** seven targeted existing/new local test programs PASS; no Groq test rerun. Actual QA candidate installed from ZIP, all source bytes matched. Ten after screenshots, five immutable before references, PNG hashes, package checksum, checkpoint and matrix saved to develop. Prior provider/runtime evidence reused within unchanged scope.

## Actual targeted checks and limits

[Initial browser run](evidence/cycle-92/browser-initial.json): **16/16 checks PASS**, including vector rendering,36px target, FAQ/minimize state,75% mobile cap, full placeholders390/320, simulated keyboard/safe insets, editor offset, clickable controls and landscape. The first toolbar fixture accidentally had70px content height plus24px padding. Its screenshots/checks do not establish non-overlap against an exact70px toolbar.

Fixture corrected to border-box70px; reran **only three affected Studio/landscape captures**. [Studio targeted report](evidence/cycle-92/browser-studio.json): **8/8 PASS**, now explicitly verifying toolbar height and launcher non-overlap. Launcher bottom759 and toolbar top774 on844px viewport give15px clearance. A final viewport-focus finding was then closed: the active order field is scrolled into the visible content region when visualViewport changes. Reran the widget-flow local fixture and only four affected mobile/keyboard captures; [final keyboard report](evidence/cycle-92/browser.json) is8/8 PASS, including actual focused-field geometry inside the scroll region. [Studio report](evidence/cycle-92/browser-studio.json) retains the corrected8/8 checks. Final ten PNGs contain six unchanged-scene captures from the initial source revision and four from the final focus correction; the manifest records each revision checksum. The final ZIP was rebuilt before publication and all installed source bytes matched it. No product change for the toolbar fixture correction; no full-suite rerun. The final focus correction changes only viewport focus behavior, with the affected paths rechecked.

Mobile regular launcher remains50×50/radius14/offset15/dark. Panel outer box360×633; header WhatsApp36×36. Synthetic keyboard/insets keep header/primary input in the available viewport and allow secondary controls to scroll. These are browser simulations, **not Android/iOS physical keyboard/safe-area acceptance**. Actual buyer theme/Studio compatibility still requires those targets; no blanket certification. Before/after conversation contents may differ due to the targeted FAQ regression; all are real screenshots, not retouched images.

Local checks: widget FAQ/session/handover/order-flow fixture, admin preview, experience/page rules, admin settings sections, KB picker, KB search, and new widget visibility policy test. New policy test is added to existing CI; baseline Groq fixtures are unchanged and were not invoked this cycle. Full historical117-command/483-assertion suite is reused, not relabeled as current full regression. [Validation](evidence/cycle-92/validation.json).

## Restoration and safety

Existing WP/Woo/DB/schema/HPOS reused, no provisioning. Temporary listeners only127.0.0.1, local CA/exact Chromium SPKI pin; no TLS weakening. WordPress external deny and MU HTTP/mail guard active; browser allows local origin only. **Zero Groq/provider requests**, no credential read, no inference reservation, no actual OTP/email request in browser. Synthetic product/order creation notifications blocked. Public inference OFF throughout.

[Orchestrator](evidence/cycle-92/orchestrator.json) reports no error/restoration error, original V0.11.0-dev QA package byte-identical, wp-config/wrapper unchanged, guard/listeners removed. [Restored checks](evidence/cycle-92/report-restored.json) verify original settings/cron/HPOS/schema, guest gate OFF, run-owned pages/products/orders removed and provider usage exactly retained. No full DB restore, budget/circuit reset, real customer data/mail, paid call, public port, sudo, wildcard allowance, merge or LIVE deployment.

## Artifact and gate

`dist/sanro-ai-assistant-0.11.3-dev-qa.zip` — **39 files**, SHA-256 **4a1b4667379db4179cf1ac3090dd4c92a012c0e7f77ff8950712bcebe5f319af**. Archive integrity and every source byte verified; old ZIP/checksum unchanged. [Package evidence](evidence/cycle-92/package-integrity.json).

Owner concept approval remains LOCKED; polish screenshots are ready for review. No new visual concept, logo, scope or release approval inferred. Implementation estimate remains89.15%; no point padding for polish/test counts. Remaining material acceptance: approved logo asset if desired, physical devices, actual buyer theme/Studio, and Owner review of polish. Public inference OFF; no merge/LIVE.
