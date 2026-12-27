# laravel-hexa-package-publication-onboarding

Runs the steps that connect one new publication to press release distribution: look, plan, apply, verify, reconcile and roll back, each recorded so a run can be repeated safely. It does not talk to any website, install a plugin, keep a table or handle a password. The application supplies those parts.

## Identity

- Kind: Laravel package
- Package slug: `publication-onboarding`
- Composer name: `hexawebsystems/laravel-hexa-package-publication-onboarding`
- PHP namespace: `hexa_package_publication_onboarding`
- Version: `0.2.1`
- Installed on: Publish

## Required packages and tools

Both are declared in `composer.json`.

- PHP `^8.2`: the language.
- `illuminate/support` `^11.0|^12.0`: the service provider and config.

PHPUnit `^11.0` is declared for tests only.

## Features

- **Look first.** `preflight($outlet)` returns what the source side says about an outlet and the places it can go. It changes nothing.
- **Plan.** `plan($request)` checks the request against the settings below, asks both sides for their actions and returns a fixed plan with a fingerprint.
- **Apply.** `apply($plan, $approvalReceiptId)` runs the source side, then the destination side, and saves the operation after each step. The same run ID never applies twice, takes only the same plan and approval ID, and cannot be used again after a failure or a rollback. The package checks the form of the approval ID, not whether the approval exists; that is the application's job.
- **Verify.** `verify($plan)` reads both sides back and compares them with the plan. The result is `verified` only when a reviewed release was sent through; without one it is `configured_sync_pending`. Any mismatch gives `reconciliation_required` with the reasons.
- **Reconcile.** `reconcile($plan)` reads both sides back for a run whose outcome is unknown, for example after a lost answer. It applies nothing.
- **Roll back.** `rollback($plan)` undoes the destination, then the source, and only what a saved receipt covers.
- **No secrets.** A plan or answer with a field named like a password, token, cookie or username, or with sign-in text, is refused, and error messages are cleaned before they are saved.

The main file for the first six is `src/Orchestration/PublicationOnboardingService.php`; for the last, `src/Support/SecretGuard.php`.

## How it is used

Other code resolves `PublicationOnboardingService` and calls the functions above. The application must first bind the three contracts under Extension points, or the service cannot be built. The package has no pages, routes or commands.

What the source side must return from `verify()`:

- `outlet_id`, `logo_attachment_id` and `icon_attachment_id`
- `hierarchy_path`, `hierarchy_revision`, `source_contract_version` and `press_release_contract_version`, each equal to the reviewed request
- `feed_endpoint`, `logo_url` and `icon_url`, each on the source site

What the destination side must return from `verify()`:

- `plugin_basename` and `plugin_version`, equal to the reviewed request
- `plugin_active`, `images_hosted_on_source` and `deduplication_ready`, each `true`
- `echo_rss_required` and `fifu_required`, each `false`
- `configuration_fingerprint`
- with a reviewed release, `force_sync` holding:
  - `success`, `deduplicated`, `structure_valid`, `category_valid`, `canonical_link_valid` and `images_hosted_on_source`, each `true`
  - `source_release_id` and `canonical_source_url`, equal to the reviewed release
  - `destination_post_id`, and `destination_url` on the destination site
  - `image_urls`, at least one, all on the source site

## Settings

All in `config/publication-onboarding.php`. The host can publish its own copy with the tag `publication-onboarding-config`.

- `source_origin`: the only source site a request may name. Default `https://hexaprwire.com`, also when it is empty. The application reads it with `SourceOrigin::configured()`.
- `distributor_plugin`: the plugin a request must name for the destination. Default `hexa-pr-wire-distributor/hexa-pr-wire-distributor.php`.
- `press_release_contract_version`: the press release format version a request must name. Default `1.0`.
- `allowed_branding_roles`: kinds of image accepted. Default `logo` and `icon`.
- `allowed_branding_mime_types`: image types accepted. Default AVIF, GIF, JPEG, PNG, SVG and WebP.
- `required_press_release_fields`: a list of press release fields. Nothing in the package reads it.

## Extension points

- `Contracts\SourcePublicationPort`: the source side, with `inspect()`, `hierarchy()`, `plan()`, `apply()`, `verify()` and `rollback()`.
- `Contracts\DestinationPublicationPort`: the destination side, with `plan()`, `apply()`, `verify()` and `rollback()`.
- `Contracts\OnboardingOperationStore`: where the application keeps the operations, with `find()` and `save()`.

## What it calls

Only the three contracts above. No other package and no outside service.

## Code layout

- `src/Orchestration/`: the steps, and the comparison after them.
- `src/Contracts/`: what the application supplies.
- `src/Data/`: the request, plan, receipts and operation.
- `src/Enums/`: the states of an operation.
- `src/Exceptions/`: a run that cannot continue, and a step that failed.
- `src/Support/`: site addresses, fingerprints and the check for secrets.
- `src/Providers/`: the service provider.
- `config/`: the settings.
- `tests/`: the tests.
- `AGENTS.md`: the rules for changing this code.
- `BUGLOG.md`: the bug log. Its entries are named `POB-<year>-<number>`.

## Tests

Covered: a stable plan, applying once, a run without a reviewed release, the order of a rollback, refused secrets, site addresses, and that the package starts. A failed step and `reconcile()` are not covered.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-publication-onboarding`
