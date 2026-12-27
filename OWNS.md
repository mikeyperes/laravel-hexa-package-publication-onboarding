# What this package owns

The steps that connect a new publication: plan, apply, verify, reconcile and roll back. It holds no table and calls no website; the application supplies those parts.

- `interface SourcePublicationPort`: what the publishing side of an onboarding must offer.
- `interface DestinationPublicationPort`: what the receiving side of an onboarding must offer.
- `interface OnboardingOperationStore`: where the application keeps the operations.

## How to call it

- Call `hexa_package_publication_onboarding\Orchestration\PublicationOnboardingService`: runs one onboarding step.
- Call `hexa_package_publication_onboarding\Contracts\SourcePublicationPort`: what the application supplies for the publishing side.
- Call `hexa_package_publication_onboarding\Contracts\DestinationPublicationPort`: what the application supplies for the receiving side.
- Call `hexa_package_publication_onboarding\Contracts\OnboardingOperationStore`: what the application supplies to keep the operations.
- Call `hexa_package_publication_onboarding\Support\SourceOrigin::configured`: the one source site an onboarding may come from.
