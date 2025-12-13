<?php

namespace Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use XMultibyte\OneUI\OneUIServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            OneUIServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default view paths
        $app['config']->set('view.paths', [
            __DIR__ . '/../resources/views',
        ]);
        
        // Share empty error bag with views for testing
        $app['view']->share('errors', new \Illuminate\Support\ViewErrorBag);
    }
}
