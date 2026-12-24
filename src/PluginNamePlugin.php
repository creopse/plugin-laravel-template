<?php

namespace Vendor\PluginName;

use Creopse\Creopse\Contracts\PluginInterface;
use Creopse\Creopse\PluginManager;

class PluginNamePlugin implements PluginInterface
{
    public function getId(): string
    {
        return 'vendor/plugin-name';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    /**
     * Declare dependencies on other plugins.
     * Key   = plugin id
     * Value = Composer constraint: this plugin only runs with a version that suits it
     *
     * Example: ['vendor/other-plugin' => '^1.0']
     */
    public function getDependencies(): array
    {
        return [];
    }

    /**
     * Main boot method — called by PluginManager after all plugins are registered.
     * Use $manager methods to hook into the core.
     */
    public function boot(PluginManager $manager): void
    {
        $this->registerRoutes($manager);
        $this->registerMigrations($manager);
        $this->registerConfig($manager);
        $this->registerHooks($manager);
    }

    // -------------------------------------------------------------------------
    // Private boot steps — split for readability
    // -------------------------------------------------------------------------

    private function registerRoutes(PluginManager $manager): void
    {
        $manager->registerRoutes(__DIR__ . '/../routes/api.php');
    }

    private function registerMigrations(PluginManager $manager): void
    {
        $manager->registerMigrations(__DIR__ . '/../database/migrations');
    }

    private function registerConfig(PluginManager $manager): void
    {
        $manager->registerConfig('plugin-name', __DIR__ . '/../config/plugin-name.php');
    }

    private function registerHooks(PluginManager $manager): void
    {
        // Subscribe to core events
        // $manager->addHook('core.some.event', [SomeListener::class, 'handle']);
    }
}
