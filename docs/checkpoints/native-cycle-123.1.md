# RC13.1 Targeted Verifier Persistence Hotfix

- Base: RC13 `0.11.23-dev`, candidate source snapshot identified by owner baseline `948821175bafb4017d4d7006b9c159bd48647a09`.
- Target: Personal Use RC13.1 `0.11.24-dev`.
- Root cause: `SANRO_AI_Intelligence::clean()` defaulted both verifier switches to false without copying submitted values. `SANRO_AI_Settings::clean()` then merged those defaults over checked values.
- Fix: preserve both booleans during sanitization, with defaults still false. Centralize verifier authorization as an explicit requirement for both saved administrator switches and the existing `ai_query_sharing_approved` contract.
- Regression: settings default OFF, submit/sanitize, option save/reload, no outbound-contract bypass, and each required authorization switch independently checked.
- Validation: settings persistence test PASS (11 assertions); agent intelligence synthetic regression PASS; PHP lint PASS for changed PHP files. No provider request, LIVE access, quota/circuit reset, Local CI rerun, or deployment.
- Scope: no RAG, model, prompt, quota, provider, or feature changes.
- Package: `dist/sanro-ai-assistant-0.11.24-dev-personal-use-rc13.1.zip`; SHA-256 recorded in `docs/evidence/cycle-123.1/README.md` and `dist/SHA256SUMS`.
- Rollback: reinstall retained RC13 package only. Do not roll back counters, circuits, credentials, approvals, or other database state.
- GitHub handoff: official `develop` head was verified at `439837fa97b9cb278bdcaf359444288ebaa71758`, whose direct parent is RC13 baseline `948821175bafb4017d4d7006b9c159bd48647a09`. Hotfix commit `676f091a784478a482de1bc54ab01fefb0d4b132` was pushed with an expected-head check and `force=false`; fast-forward succeeded.
