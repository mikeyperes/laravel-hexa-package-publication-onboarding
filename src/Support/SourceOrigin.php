<?php

namespace hexa_package_publication_onboarding\Support;

/** Names the one source site an onboarding may come from. */
final class SourceOrigin
{
    /** The source site when the settings name none. */
    private const USUAL = 'https://hexaprwire.com';

    /** The source site from this package's settings file, for the application that supplies the publishing side. */
    public static function configured(): string
    {
        return self::fromPolicy((array) config('publication-onboarding'));
    }

    /**
     * The source site from a set of settings.
     *
     * Summary: gives the source site's address, never an empty text.
     * Issue: this package and the application each read the setting with a fallback of their own, which counts only while the
     * setting is missing; an empty one would have refused every onboarding.
     * Solution: one place reads it, and an empty value counts as none.
     * Test: SourceOriginTest
     *
     * @param  array<string, mixed>  $policy
     */
    public static function fromPolicy(array $policy): string
    {
        return trim((string) ($policy['source_origin'] ?? '')) ?: self::USUAL;
    }
}
