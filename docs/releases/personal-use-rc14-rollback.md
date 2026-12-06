# RC14 rollback

To roll back on a separately authorized site, restore the exact RC13.1 Personal Use package `dist/sanro-ai-assistant-0.11.24-dev-personal-use-rc13.1.zip` and verify SHA-256 `74a543f31abd9d5180cae4d548440466cc408fdc5c80591678d4e2b00df5e96c` before installation.

RC14 changes no database schema or stored setting format. Its source approval fingerprint may require review again because eligible excerpt length changed; installing the prior plugin restores RC13.1 behavior but does not restore prior counters, credentials, approvals, or provider circuit state. Do not reset counters or circuit while rolling back. No live rollback was performed.
