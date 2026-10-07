<?php

namespace SoftTools\Affiliates\Tests;

use SoftTools\Affiliates\AffiliatesServiceProvider;
use Tests\TestCase;

class PackageBootTest extends TestCase
{
    public function test_provider_is_registered(): void
    {
        $this->assertNotNull($this->app->getProvider(AffiliatesServiceProvider::class));
    }

    public function test_config_is_merged(): void
    {
        $this->assertSame('ref', config('affiliates.query_parameter'));
        $this->assertSame(30, config('affiliates.hold_days'));
    }
}
