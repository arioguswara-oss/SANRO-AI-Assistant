# Cycle 122 evidence

- Hermes Local CI receipt: [JSON](hermes-local-ci-receipt.json); 51/51 PASS, exit 0, 11,301 ms, target commit `51f6792312c651232e4c3f0d74959b8792ddf2e2`, actual AI requests 0.
- Full native-smoke output: [log](native-smoke.log) and [compressed copy](native-smoke.log.gz). SHA-256 `1b4066b1d93e0f142a171248eebcbd86a148a0f92c3b7864616b72a49c7683a4` (plain), `3ede96eae4d40d3a4430219700953e3d06dac49a6547609e12cc4639f7d50d9a` (gzip).
- Native smoke workflow SHA-256: `c5f01e73fc3450760bb2ec8b000f4a7fc51b9de6e91b91c321739e952fcd27ee`.
- Targeted WordPress/provider transport tests use synthetic HTTP only; Post 781 is a bounded excerpt of the actual public article verified via WordPress Connector. No customer data or real provider response was used.
- RC12 ZIP SHA-256: `bbbac7f170695c7cacd8e3604f797a5a76c480acbb2d13c1cb7607226b1d92dd`.
- The original RC11 provider response was not retained, so its specific rejection category cannot be inferred. No actual-model quality PASS is asserted.
