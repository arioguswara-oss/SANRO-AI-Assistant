# RC6 rollback to RC5

No LIVE deployment or LIVE rollback performed. LIVE remains Cycle113 RC5. Future LIVE changes require separate authorization.

Before an authorized install, retain pinned RC5 ZIP and a private snapshot of SANRO settings, credential ciphertext/connection options and existing WordPress salts. Never export plaintext keys or commit the snapshot. RC6 changes no schema/settings layout and requires no data migration.

Replace only SANRO AI Assistant with [RC5](../../dist/sanro-ai-assistant-0.11.15-dev-personal-use-rc5.zip), SHA256 `5b1e7159c76c4d64737f8b4c13b516f5381fc87063f249799d03811894ae5eda`. Keep current settings/vault/orders/quota/circuit. RC5 restores the former optional buyer FAQ-summary checkbox and consent-based summary behavior; this is the expected UI difference. Standard administrator message and local FAQ state remain available.

Do not restore an old whole database over new customer orders or reset/refund rate/budget/circuit. If an explicitly authorized settings rollback is needed, merge only affected SANRO fields, preserve unrelated values/salts/ciphertext and actual public/private gates. Recheck Sandra identity, KB/FAQ/actions/WhatsApp and current permissions. Previous14KB/7FAQ/4actions preservation evidence is reused; LIVE configuration was not inspected or modified here.

Actual isolated QA verified RC5→RC6 exact raw setting/vault preservation, RC6→RC5 package rollback, and restoration of original QA package/settings/vault/connection records/review rows/cron/HPOS/theme, config/wrapper bytes and real quota3/3/circuit. Disposable rate namespace removed and independently checked. No provider request or full-database rollback.
