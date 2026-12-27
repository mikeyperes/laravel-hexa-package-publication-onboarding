<?php

namespace hexa_package_publication_onboarding\Tests\Feature;

use hexa_package_publication_onboarding\Support\SourceOrigin;
use Tests\TestCase;

/** The source site is always named, whatever the settings file holds. */
final class SourceOriginTest extends TestCase
{
    /** The saved site counts; without one, and with an empty one, the usual site is named. */
    public function test_a_missing_or_empty_setting_gives_the_usual_site(): void
    {
        config(['publication-onboarding' => ['source_origin' => ' https://wire.example.com ']]);
        $this->assertSame('https://wire.example.com', SourceOrigin::configured());

        foreach ([['source_origin' => ''], ['source_origin' => null], []] as $settings) {
            config(['publication-onboarding' => $settings]);
            $this->assertSame('https://hexaprwire.com', SourceOrigin::configured());
        }
    }
}
