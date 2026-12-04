# RC4 targeted rollback

RC4 is not installed LIVE by this cycle; LIVE remains RC3. Future installation or LIVE rollback requires separate explicit Owner authorization.

Before an authorized install, retain the pinned current SANRO ZIP and a private targeted snapshot of `sanro_ai_settings_v1`, provider-bound encrypted `sanro_ai_credential_v1_*`, connection-result options and existing WordPress salts. Never export plaintext keys or commit vault/salt snapshots. RC4 adds no schema migration or new persistent configuration.

For package rollback, replace only SANRO AI Assistant with [RC3](../../dist/sanro-ai-assistant-0.11.13-dev-personal-use-rc3.zip), SHA256 `5adf092373d2ed168a8f2afab3de81c62f3340b91988c90376866a57414e003e`. Keep current WooCommerce orders, settings, vault ciphertext, provider quota and circuit. RC3 reads the same option layout; its former JSON/native-only pilot returns. RC4 conversation has no transcript to migrate.

If necessary, restore only explicitly affected SANRO setting fields by merging with current unrelated values. Restore credential ciphertext only if intended and keep WordPress salts unchanged. Do not restore an old whole database over new customer orders; do not reset/refund rate/budget/circuit or enable public gates. Recheck Sandra identity/appearance, 14 KB/7 FAQ/4 actions, WhatsApp, existing credentials and actual public-gate state.

Actual isolated QA verified RC3→RC4 preservation, RC4→RC3 package rollback with complete settings/ciphertext preservation, targeted settings rollback, and restoration of the original QA plugin/settings/vault/results/cron/HPOS/theme. Temporary synthetic SQL accounting was removed; original budget3/3 and circuits retained. No LIVE rollback or other plugin/hosting change occurred.
