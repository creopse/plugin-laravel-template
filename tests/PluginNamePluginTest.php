<?php

namespace Vendor\PluginName\Tests;

use Creopse\Creopse\PluginManager;
use Mockery;
use PHPUnit\Framework\TestCase;
use Vendor\PluginName\PluginNamePlugin;

class PluginNamePluginTest extends TestCase
{
    public function test_plugin_has_correct_id(): void
    {
        $plugin = new PluginNamePlugin();
        $this->assertSame('vendor/plugin-name', $plugin->getId());
    }

    public function test_plugin_boots_without_error(): void
    {
        $manager = Mockery::mock(PluginManager::class);

        // Declare every PluginManager method your plugin calls
        $manager->shouldReceive('registerRoutes')->once();
        $manager->shouldReceive('registerMigrations')->once();
        $manager->shouldReceive('registerConfig')->once();

        $plugin = new PluginNamePlugin();
        $plugin->boot($manager);

        $this->assertTrue(true); // boot completed without exception
    }

    protected function tearDown(): void
    {
        Mockery::close();
    }
}
