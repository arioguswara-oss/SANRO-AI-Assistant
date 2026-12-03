# Cycle 73 checkpoint — visual viewport-aware mobile widget

- Previous implementation estimate: **80.65%** (Cycle 72). Current: **80.95%** (**81% rounded**, +0.30 percentage points). The widget row (weight 12) advances from 87.5% to 90%, adding 0.30 weighted points.
- Runtime acceptance: **BLOCKED**. Browser emulation was not available; only a synthetic `visualViewport` event fixture was used.
- Feature work: Widget JS now observes visual viewport resize and scroll events and updates CSS viewport height/top variables. Mobile positioning tracks the visible viewport when the on-screen keyboard shifts/resizes it; panel height reserves a 12 px top margin while retaining the dynamic viewport and safe-area fallback. No third-party widget, script or external asset was added.
- Source changes: `assets/widget.js`, `assets/widget.css`, `tests/widget-faq-smoke.cjs`; benchmark note, version/changelog, feature matrix, install guide and standalone QA package updated.
- Branch: `develop`; local source commit **0f4ed81471610a89722a78ba5c093ab571e83a95**; GitHub source commit **a7a475444a384f7125f5d91bf80edc7a34e75bf1**. The checkpoint commit follows the source update.
- QA evidence: Node syntax checks passed for widget and fixture; `widget-faq-smoke.cjs` passed including synthetic resize assertions; `git diff --check` passed. Python standard-library `zipfile` build and integrity check passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.48-dev-qa.zip`; SHA-256: `6a30ef6b326e5ea0081a939231d6074916356f6047e09683617b2e84eed2e5bc`.
- Material blockers: Isolated WP/Woo runtime/browser remains unavailable; Aksita V1.3 visual, Android/iOS keyboard/orientation, and Studio editor clearance acceptance remain pending. Provider privacy/no-cost verification remains unset; actual carrier mapping/API is not approved; license server and commercial terms remain pending Owner. No provider/courier API request or additional cost occurred.
- Next: Continue implementation closure toward 90%; comprehensive audit follows the 90% threshold. Runtime acceptance remains separately blocked. Owner action: **DIAM**.
