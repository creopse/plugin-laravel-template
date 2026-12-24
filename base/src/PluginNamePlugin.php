<?php

namespace VendorName\PluginName;

use Creopse\Creopse\Events\Content\ContentPublishedEvent;
use Creopse\Creopse\Plugin;
use Creopse\Creopse\PluginManager;
use VendorName\PluginName\Listeners\NotePublishedArticle;
use VendorName\PluginName\Models\Note;

/**
 * Where the plugin starts. Its routes, tables, texts and views are found in their folders.
 */
class PluginNamePlugin extends Plugin
{
    public function boot(PluginManager $manager): void
    {
        parent::boot($manager);

        // Given to roles in the panel, asked for by the routes and by plugin.json
        $manager->registerPermissions([[
            'name' => 'vendor-name-plugin-name.manage',
            'display_name' => json_encode(['en' => 'Manage the notes', 'fr' => 'Gérer les notes'], JSON_UNESCAPED_UNICODE),
        ]]);

        $manager->addHook(ContentPublishedEvent::class, NotePublishedArticle::class);

        // Its results in the search of the panel
        $manager->registerSearch(fn (string $query, $user) => $user->can('vendor-name-plugin-name.manage')
            ? Note::where('text', 'like', "%$query%")->limit(5)->get()->map(fn (Note $note) => [
                'title' => $note->text,
                'path' => '/notes',
            ])
            : []);
    }
}
