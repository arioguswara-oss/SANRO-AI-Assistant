# SANRO AI Assistant V1 — Floating Widget UX Benchmark

- Date: 2026-12-02 (WIB)
- Reference: [Aksita AI](https://aksita.ai/) on Kaoscetak.id
- Decision: Owner approved recording the benchmark for SANRO AI Assistant development.
- Status: documentation only; no SANRO runtime implementation or acceptance test yet.

## Observed reference and lessons

Aksita was embedded using a script in Flatsome Body Scripts - Bottom. Its native bottom-left/bottom-right option allowed moving the launcher away from the existing WhatsApp widget. Initially the launchers overlapped; after relocation the Aksita launcher was larger and vertically misaligned. Owner supplied the rendered launcher HTML (fixed position, original 60 × 60 CSS px, circular shape, image icon). A targeted CSS override set 50 × 50 CSS px, 14 px radius, 15 px bottom and side offsets, fixed positioning and neutralized launcher transforms/animation. Owner confirmed the resulting appearance was good after the final adjustment.

This is an observed UX reference, not a claim about Aksita internals, service capabilities, or measured compatibility. Do not copy its source, identifiers, assets, branding, or third-party embed into SANRO. Do not store the live agent ID.

## Development target

Implement a native, standalone SANRO floating widget. Configure appearance from WordPress admin without requiring custom CSS, theme editing, or external scripts. The existing README V1 business/security scope remains authoritative.

| Setting | Benchmark/preset |
| --- | --- |
| Launcher position | Bottom-left or bottom-right; retain existing V1 default bottom-right |
| Launcher size | 50 × 50 CSS px reference |
| Corner radius | 14 CSS px reference; configurable |
| Bottom and side offsets | 15 CSS px reference; configurable |
| Color and avatar/icon | Configurable; black (#1a1a1a) is a Kaoscetak reference, not a global brand default |
| Responsive layout | Desktop/mobile settings and preview |
| Scroll behavior | Fixed to viewport; no unintended displacement or size changes |
| Popup behavior | Automatic popup OFF by default; expand/minimize without losing session |

Kaoscetak preset: left-bottom AI launcher, right-bottom existing WhatsApp launcher. Exact matching depends on the other widget's actual dimensions and offsets. No changes to third-party WhatsApp widgets, theme or SANRO Studio. Reference values are a preset, not new mandatory global defaults.

## Admin UX and chat

- Appearance controls: left/right placement, size, corner radius, bottom/side spacing, color, icon/avatar and existing identity/greeting settings.
- Live preview for desktop and mobile; show expected placement before saving. Use safe numeric ranges and validated colors, escaping and admin capability/nonce checks.
- Responsive chat panel anchored to the selected side; safe viewport boundaries and mobile safe areas. Minimize/expand retains the session; keyboard-accessible launcher, visible focus, accessible name and controls.
- Configurable quick actions for product/price information, ordering FAQ, verified order lookup, tracking and WhatsApp handover. These are examples, not hardcoded store-specific flows.
- Keep WooCommerce First, AI Second. Read-only native WooCommerce, guest ownership verification, strict business context and bounded provider fallback remain unchanged.

## Targeted acceptance criteria (pending implementation)

- Compare launcher before/after scroll in desktop and mobile; verify actual computed size and viewport offsets.
- With a separate WhatsApp launcher on the opposite side, verify matching dimensions and alignment for the Kaoscetak preset, no overlap, no blocked primary controls, and no modifications to the other widget.
- Verify both placement options, preview/save/reload consistency, keyboard operation, resize/orientation changes, safe-area handling and chat opening/minimizing with session preserved.
- Test representative WordPress pages and SANRO Studio buyer editor on staging; page visibility controls and automatic popup default OFF.
- Validate sanitized settings, cache compatibility and no extra AI requests caused by preview/scroll/minimize.

## Checkpoint

Documentation benchmark added for the existing admin settings / responsive floating widget development tasks. Implementation baseline in README: 0%; no plugin code, runtime test, production deployment or release performed in this cycle. Owner's visual acceptance applies to the Aksita example only. SANRO must pass its own staging acceptance. No merge or production action authorized by this benchmark decision.

## Owner clarification — independent AI resources

Aksita is strictly a UX benchmark, not a runtime provider or dependency. SANRO must use the owner's/user's own configured AI resources via its native multi-provider router and BYOK credentials (server-side). No Aksita account, subscription, agent ID, API, hosted widget or embed.js is required. Provider usage costs may still apply under the user's own account; this is not a promise of free inference. FAQ, deterministic WooCommerce actions, verified order lookup and WhatsApp fallback remain independent of AI availability. No Hermes or other SANRO plugin dependency is introduced.


## LOCK — UX benchmark revision 2 / Aksita WhatsApp Bridge V1.2

Owner decision, 2026-12-02 WIB: lock the current reference and use this interaction model for SANRO AI Assistant. Revision 2 supersedes the earlier two-separate-launcher Kaoscetak preset in this document.

### Locked reference experience

- One floating launcher, AI assistant and human customer service in one chat interface.
- Kaoscetak preset: left bottom, 50 × 50 CSS px, 14 px corner radius, 15 px side/bottom offset, dark background and custom yellow/white apparel-support icon. Configurable logo, colors, position and dimensions; no new mandatory global defaults.
- Open panel: WhatsApp action in the header before the close control; the external standalone WhatsApp launcher is normally hidden. In the temporary Aksita reference, the original Click to Chat button was overlaid at 36 × 36 CSS px and retained its existing destination/configuration.
- Automatic fallback: if the AI widget cannot load, expose direct WhatsApp customer service. In the native SANRO version, implement a fallback independent of AI-provider availability and ensure human handover remains reachable when AI responses fail. Do not rely on the third-party iframe or copy the temporary bridge implementation.
- Mobile editor: avoid covering upload/design toolbar and other primary controls. The V1.2 reference uses an 85 px bottom offset for both the launcher and standalone WhatsApp fallback on the SANRO Studio editor URL (sanro_studio_editor=1) at widths up to 767 px; regular pages retain 15 px. For SANRO use configurable responsive offsets/page rules, not a mandatory SANRO Studio dependency.
- Own AI resources (BYOK), standalone native WordPress/WooCommerce integration. No Aksita subscription, embed, or separate WhatsApp plugin required for SANRO. Native WhatsApp action via configured wa.me link.
- Footer branding concept: Powered by Sanrotech.com for SANRO's own widget, not a modification of Aksita attribution. No commercial white-label policy is established by this benchmark.

### Evidence and limitations

- Owner reported V1.1 worked in Incognito and clicking the header WhatsApp icon opened admin WhatsApp.
- Owner supplied screenshot of Firefox request blocking for aksita.ai/embed.js: AI launcher absent, standalone WhatsApp visible. This demonstrates visual fallback for embed-load failure, not AI API outage handling or a separately confirmed fallback click test.
- Owner supplied screenshot of mobile toolbar overlap. V1.2 full replacement code was provided to preserve the existing bridge logic and add conditional offsets. Owner subsequently explicitly requested LOCK. No independently captured V1.2 runtime regression result, mobile clearance measurement or PageSpeed result is available.
- Native SANRO implementation remains pending. Test the single-launcher flow, verified WhatsApp destination, fallback under script/widget and provider failures, mobile upload controls, responsive layouts and caching on staging before release.

This lock is an approved UX reference and configuration decision, not a claim of SANRO feature completion, a freeze of a third-party service, or a release authorization. Do not continue modifying the temporary live integration unless requested.


## LOCK — UX benchmark revision 3 / Aksita WhatsApp Bridge V1.3

Owner approval: 2026-12-02 WIB. V1.3 supersedes V1.2 as the locked temporary integration reference; all prior approved UX and standalone SANRO architecture requirements remain in force.

### Mobile viewport acceptance

- Problem: on actual Android Chrome, the original chat panel extended above the visible viewport, clipping the agent header and leaving WhatsApp outside the panel.
- V1.3 reference design constrains the mobile panel to the available dynamic viewport (target maximum 75% of viewport height, safe top margin 12 CSS px), preserving the desktop behavior, launcher settings, native WhatsApp destination, bridge and fallback design.
- Owner supplied an actual Chrome Android screenshot showing the corrected panel with its custom logo, complete Sandra name, WhatsApp action in the header, close control, message input and footer all visible. Owner expressed visual acceptance and explicitly authorized baseline LOCK.
- Status: PASS for the observed Chrome Android visual acceptance. This is owner-provided evidence, not independently executed live testing.
- Earlier V1.1 evidence remains valid for that version: WhatsApp handover and embed-load visual fallback. Keyboard-open behavior, orientation changes, V1.3 fallback regression, API outage behavior, mobile editor clearance regression and PageSpeed are not newly verified by this screenshot.

### Native SANRO development requirement

Use responsive native chat layout with dynamic viewport sizing, safe margins, keyboard-aware behavior, accessible header controls and no obstruction of primary store/editor actions. Preserve one launcher, native WhatsApp handover, direct fallback and independent BYOK provider routing. Implement and verify this natively on staging; the temporary Aksita iframe workaround is reference-only and must not become a SANRO runtime dependency.

Checkpoint: V1.3 reference LOCKED; SANRO plugin implementation remains 0% on the documented baseline. No live modification, merge, release or production deployment performed by this documentation update.

### Native implementation update — Cycle 73

The standalone widget now listens to `visualViewport` resize and scroll events and adjusts its mobile bottom position and panel height when the on-screen keyboard changes the visible viewport. A synthetic DOM fixture verifies the viewport values are applied. This is source-level behavior only; Android/iOS browser, keyboard, orientation, editor-clearance and visual-parity acceptance remain pending isolated runtime testing.

Cycle 75 adds a bounded mobile side-spacing setting independent from desktop and mobile bottom offsets. The live preview reflects the mobile side offset. Native browser/runtime acceptance remains pending.

## LOCK — PoC integration milestone (Owner acceptance)

Decision: 2026-12-02 WIB. The Owner explicitly accepts the successful integration of two independent applications, Aksita AI and Click to Chat (WhatsApp), as the pre-development Proof of Concept for SANRO AI Assistant. The locked reference remains SANRO Aksita WhatsApp Bridge V1.3 / UX benchmark revision 3. No further changes to the temporary live integration are authorized by this lock.

Milestone sequence: Proof of Concept (accepted for observed UX and integration) → Owner Acceptance (approved) → Baseline Lock (locked) → Native Development (pending) → Final Release (pending).

The PoC combines AI customer service and human WhatsApp handover in one visual interface via CSS/JavaScript in Flatsome Body Scripts - Bottom, without modifying either application's source. V1.1 evidence includes successful admin WhatsApp handover and visible standalone WhatsApp fallback when embed.js is blocked; V1.3 evidence includes Owner-approved actual Android Chrome panel appearance with full header, WhatsApp action and input visible. This demonstrates the interaction concept, not complete V1.3 runtime regression or native SANRO functionality. Keyboard, orientation, fallback regression, mobile editor clearance regression, AI outage and PageSpeed remain unverified as recorded above.

Native SANRO must implement the same interaction model in one standalone WordPress ZIP with configurable admin settings, native wa.me handover and fallback, responsive viewport handling, WooCommerce First / AI Second, and independent BYOK provider resources. Aksita and Click to Chat are temporary reference applications, not runtime dependencies. Scope freeze, security and staging gates remain unchanged. Native implementation baseline: 0%. No merge, production deployment or release authorized.

## LOCK — Sandra Visual Baseline V1 (Owner, Cycle 92)

Owner accepts the visual concept shown in Cycle91 and locks it as **Visual Baseline V1**. Preserve Sandra Kaoscetak.id identity, existing design, dark color, left position, launcher50×50, radius14 and regular offsets15. The Cycle91 actual screenshots remain immutable before evidence. This approval authorizes only the specified Cycle92 polish: reliable launcher icon using an approved logo if available (no new logo), WhatsApp icon36×36, readable mobile order form, viewport/keyboard/safe-area and Studio control clearance, followed by targeted regression/package/evidence. It does not authorize redesign, new features, public inference, merge or LIVE deployment.

[Cycle92 before/after review](../uat/cycle-92/owner-preview.md). No approved Sandra image asset was found in the repository/QA media; generic local WordPress UI vectors are used pending an approved logo asset. The locked Aksita V1.3 interaction reference remains authoritative. Physical-device and actual Studio acceptance are not implied by synthetic viewport/toolbar tests.
