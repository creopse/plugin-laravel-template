<?php

namespace VendorName\PluginName\Tests;

use Creopse\Creopse\CreopseServiceProvider;
use Creopse\Creopse\Models\User;
use Creopse\Creopse\PluginManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Permission\Middleware\PermissionMiddleware;

use function Orchestra\Testbench\default_skeleton_path;

/**
 * Runs the plugin in a real Creopse, as if it had been installed there.
 */
abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected PluginManager $manager;

    protected function setUp(): void
    {
        // Creopse looks for the autoloader in the folder of the site
        $link = default_skeleton_path() . '/vendor';

        if (! is_link($link)) {
            symlink(__DIR__ . '/vendor', $link);
        }

        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [CreopseServiceProvider::class];
    }

    public function ignorePackageDiscoveriesFrom(): array
    {
        return [];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        // For the sessions of the public pages and the secret settings
        $app['config']->set('app.key', 'base64:' . base64_encode(random_bytes(32)));
        $app['config']->set('auth.guards.admin', ['driver' => 'session', 'provider' => 'admin_users']);
        $app['config']->set('auth.providers.admin_users', ['driver' => 'eloquent', 'model' => User::class]);

        // As in the bootstrap/app.php of a site
        $app['router']->aliasMiddleware('permission', PermissionMiddleware::class);

        // Installs the plugin before the database is created
        $app->booted(function () use ($app) {
            $this->manager = $app->make(PluginManager::class);
            $this->manager->loadFromPath(dirname(__DIR__));
            $this->manager->bootAll();
        });
    }
}
