# Cycle 143 — Beginner admin navigation candidate
Baseline develop: d0f4012687ef5eed66f7db362dff38b0aa00dd47 (core RC14 0.11.25-dev). LIVE core 0.11.24-dev; Bridge RC8 LIVE verified in Cycle 142 (read/diagnose/verify 1135–1137, configuration score 100% on 12 assessed of 15 checks, runtime unknown). No LIVE changes in this cycle.
- Five primary navigation groups: Dashboard, Asisten Saya, Pengetahuan Toko, Percakapan, Pengaturan.
- Six secondary pages registered as hidden submenus with manage_options; native URLs retained.
- Setup guide collapsed by default; direct links from primary groups; two-column narrow-screen navigation.
- Existing sections, assets, capability checks, nonce, save, locks, provider and quota methods unchanged (exact source comparison).
- Targeted PHP registration fixture and static CSS assertions added to existing smoke workflow. CI and WordPress/browser runtime evidence pending; no release ZIP or deployment approved.
- Core dev version retained to avoid claiming a release. RC8 bridge contract remains unchanged; actual integration runtime verification pending. No API calls.
- Remaining: runtime/admin mobile UAT, setup wizard refinement, non-admin Bridge UAT, receipt retention and source preservation of Bridge RC1–RC8.
