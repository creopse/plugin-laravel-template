<?php

namespace Vendor\PluginName\Tests;

use Creopse\Creopse\Models\User;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Vendor\PluginName\PluginNamePlugin;

class PluginNamePluginTest extends TestCase
{
    public function test_the_manifest_describes_the_plugin(): void
    {
        $manifest = $this->manager->readManifest(dirname(__DIR__));
        $plugin = new PluginNamePlugin();

        $this->assertSame($manifest['id'], $plugin->getId());
        $this->assertSame($manifest['version'], $plugin->getVersion());
        $this->assertSame($manifest['plugin'], $plugin::class);
        $this->assertSame($manifest['dependencies'], $plugin->getDependencies());
    }

    public function test_creopse_loads_the_plugin(): void
    {
        $this->assertTrue($this->manager->hasPlugin('vendor/plugin-name'));
        $this->assertTrue(config('plugin-name.enabled'));
    }

    public function test_the_migrations_create_the_tables(): void
    {
        $this->assertTrue(Schema::hasTable('plugin_name_examples'));
    }

    public function test_the_routes_are_closed_to_visitors(): void
    {
        $this->getJson('/api/vendor/plugin-name')->assertUnauthorized();
        $this->postJson('/api/vendor/plugin-name')->assertUnauthorized();
    }

    public function test_the_routes_answer_to_a_user(): void
    {
        Sanctum::actingAs(new User());

        $this->getJson('/api/vendor/plugin-name')
            ->assertOk()
            ->assertJson(['plugin' => 'vendor/plugin-name', 'data' => []]);

        $this->postJson('/api/vendor/plugin-name')->assertCreated();
    }
}
