<?php

namespace Vendor\PluginName\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Example event dispatched by this plugin.
 * Other plugins can hook into it via $manager->addHook().
 */
class ExampleEvent
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly array $payload
    ) {}
}
