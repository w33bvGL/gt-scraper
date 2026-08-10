<?php

declare(strict_types=1);

/*
 * Copyright @w33bvgl
 */

namespace W33bvgl\GtxTranslate\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use W33bvgl\GtxTranslate\Providers\GtxTranslateServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            GtxTranslateServiceProvider::class,
        ];
    }
}
