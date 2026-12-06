# RC13.1 verifier persistence hotfix evidence

- Candidate: SANRO AI Assistant Personal Use RC13.1, version `0.11.24-dev`.
- Source change: `SANRO_AI_Intelligence::clean()` now retains the two verifier booleans. Defaults remain false. Authorization helper requires both booleans and the existing outbound sharing approval; `answer()` uses that helper.
- Targeted persistence and authorization regression: `php cycle123/tests/settings-kb-picker-smoke.php` — PASS (11 checks), including defaults OFF, sanitize, option save/reload and negative cases for each missing authorization gate.
- Intelligence regression: `php cycle123/tests/agent-intelligence-smoke.php` — PASS; synthetic provider transport only.
- PHP lint: changed plugin and test files PASS.
- ZIP integrity: PASS, 56 plugin files.
- ZIP SHA-256: `74a543f31abd9d5180cae4d548440466cc408fdc5c80591678d4e2b00df5e96c`.
- Actual AI requests: 0. No LIVE access, deployment, quota/circuit reset, Local CI rerun, or broad audit.
- GitHub ancestry verified: official `develop` head `439837fa97b9cb278bdcaf359444288ebaa71758` is a direct child of RC13 baseline `948821175bafb4017d4d7006b9c159bd48647a09`. Hotfix commit `676f091a784478a482de1bc54ab01fefb0d4b132` was pushed with an expected-head check and `force=false`; fast-forward succeeded.
