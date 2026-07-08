<?php

namespace humhub\modules\humhubreactions\tests;

use humhub\modules\humhubreactions\tests\support\TestApplication;
use humhub\modules\humhubreactions\tests\support\YiiBootstrap;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected TestApplication $app;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app = YiiBootstrap::boot();
    }

    protected function tearDown(): void
    {
        YiiBootstrap::reset();
        parent::tearDown();
    }
}
