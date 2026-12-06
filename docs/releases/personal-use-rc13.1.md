# SANRO AI Assistant Personal Use RC13.1

Version `0.11.24-dev`. This targeted hotfix preserves the administrator's claim verifier and verifier-contract approval during settings sanitization and save/reload.

Both settings remain OFF by default. A verifier call remains authorized only when both settings are explicitly enabled and the existing outbound query-sharing approval is present. No actual AI request was made for this hotfix.

- ZIP: `dist/sanro-ai-assistant-0.11.24-dev-personal-use-rc13.1.zip`
- SHA-256: see `docs/evidence/cycle-123.1/README.md`.
- Rollback: reinstall the retained RC13 package. This is package-only; preserve quota counters, circuits, credentials, and approvals.

No deployment or production merge is included.
