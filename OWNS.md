# What this package owns

The steps that connect a new publication: plan, apply, verify, reconcile and roll back. It holds no table and calls no website; the application supplies those parts.

- `interface SourcePublicationPort`: what the publishing side of an onboarding must offer.
- `interface DestinationPublicationPort`: what the receiving side of an onboarding must offer.

## How to call it

- Call `hexa_package_publication_onboarding\Orchestration\PublicationOnboardingService`: runs one onboarding step.
