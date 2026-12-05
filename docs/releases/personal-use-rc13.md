# SANRO AI Assistant Personal Use RC13

Version `0.11.23-dev`. RC13 changes local retrieval composition and evidence validation after repeated owner-reported answer-quality failures.

- WordPress heading/paragraph/list/table blocks stay connected through indexing; hybrid local BM25/intent/completeness ranking and source diversity replace sentence-only selection.
- AI output uses claim-to-source references and can synthesize multiple approved sources. Critical, qualified or uncertain claims fail closed unless a separately approved bounded verifier is enabled.
- Quality rejection is separated from provider outage and does not open the transport circuit. Fallback only uses relevant evidence or a specific clarification.
- Existing outbound approval remains in force. Sanitized ordered clause frame is bounded and does not send raw query/transcript or private transaction data.
- Knowledge Base scope requires explicit current-policy approval; existing selections are not silently expanded.

Actual model inference and answer quality remain unverified. Synthetic tests do not represent model quality. See [Cycle 123 checkpoint](../checkpoints/native-cycle-123.md), [Local CI evidence](../evidence/cycle-123/README.md), and [rollback](personal-use-rc13-rollback.md).

## Build

- ZIP: `dist/sanro-ai-assistant-0.11.23-dev-personal-use-rc13.zip`
- SHA-256: `bf9d753efd39fd5b57aa5b912775c49af2e80185d96b38ba00cacd4c3fbf0b43`.
- Candidate commit `948821175bafb4017d4d7006b9c159bd48647a09`; Hermes Local CI 51/51 PASS, exit 0, 16,546 ms, 0 actual AI requests. Evidence: [receipt and log](../evidence/cycle-123/README.md).
