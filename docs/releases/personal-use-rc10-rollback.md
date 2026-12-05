# RC10 rollback — RC9

Cycle120 does not install or roll back LIVE. Existing isolated QA tests RC9→RC10→RC9, then restores its original package/settings/key ciphertext/counters/circuits.

For an independently authorized release, keep protected backup files/database and [RC9 ZIP](../../dist/sanro-ai-assistant-0.11.19-dev-personal-use-rc9.zip), SHA256 `ba6d51f60ae2c959845e68feb4cf43f120c580f46fe3a277b155bc1bb8ebb42e`. No schema migration or credential migration is introduced. Model profiles are additive settings; existing usage digests remain the same.

Before replacing files with RC9, disable Groq inference through its ordinary administrator controls and select20B if a functional Groq route is needed afterward. RC9 does not support120B. A retained120B setting is safely rejected by RC9; this is explicitly tested. Do not uninstall or reset settings/key/usage/circuit to make a rollback work. Confirm the effective20B limits/privacy/no-cost settings and retained shared accounting before separately authorizing further inference.

Replace only SANRO AI Assistant plugin files. Preserve current orders, current database, vault, other plugins/theme/hosting and usage/circuit. Do not restore an old whole database over intervening business activity or refund consumed requests. Any destructive database recovery requires separate authorization and reconciliation. Reuse valid RC9 native/ownership/visual evidence; no API request is a required rollback health check.
