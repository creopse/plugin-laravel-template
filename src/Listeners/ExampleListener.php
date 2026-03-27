<?php

namespace Vendor\PluginName\Listeners;

/**
 * Example listener subscribing to a core event.
 * Registered in PluginNamePlugin::registerHooks() via $manager->addHook().
 */
class ExampleListener
{
    public function handle(object $event): void
    {
        // React to the core event here
    }
}
