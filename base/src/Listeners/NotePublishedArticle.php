<?php

namespace VendorName\PluginName\Listeners;

use Creopse\Creopse\Events\Content\ContentPublishedEvent;
use Creopse\Creopse\PluginManager;
use VendorName\PluginName\Models\Note;

class NotePublishedArticle
{
    public function __construct(private readonly PluginManager $manager) {}

    public function handle(ContentPublishedEvent $event): void
    {
        if ($event->type !== ContentPublishedEvent::ARTICLE) {
            return;
        }

        // Declared in plugin.json, changed in the settings of the panel
        if ($this->manager->setting('vendor-name/plugin-name', 'followArticles')) {
            Note::create(['text' => __('vendor-name-plugin-name::notes.article', ['id' => $event->id])]);
        }
    }
}
