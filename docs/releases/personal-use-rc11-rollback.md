# RC11 rollback

1. Disable the widget and AI gates from SANRO AI settings if RC11 is active in a QA environment. Do not clear quota counters or circuits.
2. Restore the exact previous Personal Use RC10 plugin ZIP from `dist/sanro-ai-assistant-0.11.20-dev-personal-use-rc10.zip` and verify it against the RC10 checkpoint SHA256 `e8fc11977936487f7e78d68efba2ae6241f11d4bb7c175c7c0ef0296e4866bb2`.
3. If database state must be rolled back, restore a database snapshot taken immediately before RC11 installation. Plugin-only replacement is preferred because it leaves usage accounting intact. Do not restore an older database over newer order/customer data.
4. Verify the restored plugin version, stored Groq model, credential-vault availability, request/token counters, shared circuit state, public gates, source list, FAQ and settings before re-enabling any feature.

This procedure is for an isolated QA/pilot recovery only. No LIVE deployment or automatic database rollback is included.
