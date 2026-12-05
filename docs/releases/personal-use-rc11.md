# SANRO AI Assistant Personal Use RC11

**Version:** V0.11.21-dev  
**Branch:** develop  
**Baseline:** RC10 V0.11.20-dev, owner baseline SHA `dcc7c2a0813b0314cae6f54b943406f3b6406648`

RC11 passes normalized business intent and a bounded set of relevant public source excerpts to the generator only after an administrator explicitly approves the new outbound-query contract. The provider receives a structured topic/intent/business-term frame rather than the buyer's original sentence or session transcript. Requests containing numeric identifiers, contact details, order/payment data, OTP or suspicious instructions fail closed. Existing native FAQ, WooCommerce, sizing and WhatsApp paths remain available.

Retrieval now gives stronger weight to intent/facet coverage and informative content. Answer validation checks cited source identity, relevance, requested intent coverage, negation, critical terms and response bounds. These local checks cannot prove semantic equivalence or actual model quality. Freeform admin behavior is separated from facts and immutable security; routine mentions of price, stock and payment are allowed as behavior guidance.

The five-stage setup remains resumable. A local quota recommendation button fills only SANRO limits for review; it does not verify account limits, save by itself, reset counters, change account caps or enable AI. Connection testing remains available with public inference active; it still requires administrator authorization and its existing provider/rate/budget gates.

## Acceptance status

Synthetic provider contracts and regression fixtures PASS, including varied versions of the three previously failing RC10 buyer scenarios and reuse of the two sizing/context scenarios. Transport counters show zero real AI requests during development. Existing 20B/120B shared quota, circuit, authentication, WooCommerce read-only, OTP ownership, tracking and WhatsApp regressions are retained.

Synthetic acceptance establishes routing, payload minimization, retrieval coverage and fallback behavior only. **Actual inference quality is not tested or claimed.** The new outbound-query approval defaults OFF and remains OFF in this build. Owner UAT must review the data contract and explicitly enable it before buyer questions can be sent to a provider.

See [checkpoint](../checkpoints/native-cycle-121.md), [rollback](personal-use-rc11-rollback.md) and [evidence](../evidence/cycle-121/README.md).

## Build artifact

Personal Use ZIP SHA-256: `8c877be4bcffe78b0bd6ccda8a4b6fed5de4933456b2575be74eaf753ec59b13`. The same deterministic archive passes integrity validation; the repository checksum manifest carries the release path.
