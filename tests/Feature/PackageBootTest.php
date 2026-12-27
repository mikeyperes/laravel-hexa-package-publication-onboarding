<?php

namespace hexa_package_publication_onboarding\Tests\Feature;

use hexa_package_publication_onboarding\Orchestration\VerificationPolicy;
use hexa_package_publication_onboarding\Providers\PublicationOnboardingServiceProvider;
use Tests\TestCase;

/** The package starts inside the application that hosts it. */
final class PackageBootTest extends TestCase
{
    /** The provider loads with its settings, and one verification policy serves the whole request. */
    public function test_the_package_starts(): void
    {
        $this->assertArrayHasKey(PublicationOnboardingServiceProvider::class, $this->app->getLoadedProviders());
        $this->assertNotEmpty(config('publication-onboarding'));
        $this->assertSame(app(VerificationPolicy::class), app(VerificationPolicy::class));
    }
}
