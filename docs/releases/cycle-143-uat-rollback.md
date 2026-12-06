# Cycle 143 Core UAT rollback

This is a rollback procedure for the separately authorized UAT environment only. No rollback or installation was performed by this handoff.

1. Record the currently installed SANRO AI Assistant version and preserve the UAT site's normal backup/restore point.
2. If Cycle 143 Core UAT is installed and must be reverted, replace it with the exact Personal Use RC13.1 package: `dist/sanro-ai-assistant-0.11.24-dev-personal-use-rc13.1.zip`.
3. Verify SHA-256 `74a543f31abd9d5180cae4d548440466cc408fdc5c80591678d4e2b00df5e96c` before installation.
4. Verify SANRO AI Assistant reports `0.11.24-dev` and that the existing Bridge RC8 connection/configuration remains as it was before UAT.
5. Do not reset quota counters, circuit state, credentials, approvals, or database options as part of plugin rollback. If the site reports an issue, restore the UAT backup through its normal owner-controlled process.

Cycle 143 changes admin navigation and related CSS only. The package does not change schema or settings formats. Runtime Bridge compatibility remains pending Human UAT; no LIVE operation is authorized by this document.
