# RC3 rollback — Personal Use

RC3 is a review candidate only; LIVE remains RC2. Any LIVE install/rollback requires separate Owner authorization.

Before a future authorized install, retain the current SANRO package, a private targeted snapshot of `sanro_ai_settings_v1`, provider-bound `sanro_ai_credential_v1_*` encrypted options and `sanro_ai_connection_results_v1`, and the existing WordPress salts. Never put vault snapshots or keys in a public export/log. No schema migration is introduced by RC3.

For package rollback, replace only `sanro-ai-assistant` with [the pinned RC2 ZIP](../../dist/sanro-ai-assistant-0.11.12-dev-personal-use-rc2.zip), SHA-256 `c040c662b0259b57340fe42facdb9923fd20a764efcc24091e58a7e5af181479`. Keep the current database, vault, provider usage, circuit and recent WooCommerce orders. RC2 reads the same settings/FAQ/KB/actions/WhatsApp data; the new connection-result option is harmless.

If a setting must be undone, restore only the explicitly affected SANRO setting fields from the private pre-upgrade snapshot, merging with current unrelated values. Restore credential ciphertext only if explicitly intended, without changing WordPress salts. Do not restore an old whole database over new customer orders; do not reset/refund budget or circuit. Recheck Sandra identity, 14 KB/7 FAQ/4 actions, WhatsApp and the actual public-gate state. Do not enable public gates as a rollback step.

Actual isolated QA verified RC2→RC3 preservation, RC3→RC2 package rollback, targeted settings-snapshot rollback, and restoration of the original QA package, settings/vault/results/cron/HPOS. No LIVE rollback or database restoration was performed.
