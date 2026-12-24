<?php

namespace VendorName\PluginName\Tests;

use Creopse\Creopse\Enums\AccessGuard;
use Creopse\Creopse\Events\Content\ContentPublishedEvent;
use Creopse\Creopse\Models\User;
use Creopse\Creopse\Services\PluginSettings;
use Creopse\Creopse\Support\PluginManifest;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use VendorName\PluginName\Models\Note;

class PluginNamePluginTest extends TestCase
{
    public function test_creopse_runs_the_plugin(): void
    {
        $this->assertSame([], PluginManifest::errors($this->manager->readManifest(dirname(__DIR__))));
        $this->assertTrue($this->manager->hasPlugin('vendor-name/plugin-name'));
    }

    public function test_the_notes_are_for_those_who_may_manage_them(): void
    {
        $this->getJson('/api/vendor-name/plugin-name/notes')->assertUnauthorized();

        Sanctum::actingAs($this->user());
        $this->getJson('/api/vendor-name/plugin-name/notes')->assertForbidden();
    }

    public function test_a_note_is_added_and_deleted(): void
    {
        Sanctum::actingAs($this->user('vendor-name-plugin-name.manage'));

        $this->postJson('/api/vendor-name/plugin-name/notes')->assertJsonValidationErrors('text');
        $id = $this->postJson('/api/vendor-name/plugin-name/notes', ['text' => 'Hello'])->assertCreated()->json('data.id');
        $this->getJson('/api/vendor-name/plugin-name/notes')->assertExactJson(['data' => [['id' => $id, 'text' => 'Hello']]]);

        $this->deleteJson("/api/vendor-name/plugin-name/notes/$id")->assertNoContent();
        $this->assertSame(0, Note::count());
    }

    public function test_it_follows_the_articles_when_asked_to(): void
    {
        event(new ContentPublishedEvent(ContentPublishedEvent::ARTICLE, 7));
        $this->assertSame(0, Note::count());

        $this->app->make(PluginSettings::class)->save('vendor-name/plugin-name', ['followArticles' => true]);
        event(new ContentPublishedEvent(ContentPublishedEvent::ARTICLE, 7));
        $this->assertSame(['Article 7 was published'], Note::pluck('text')->all());
    }

    private function user(string ...$permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $name) {
            $user->givePermissionTo(Permission::firstOrCreate(['name' => $name, 'guard_name' => AccessGuard::ADMIN->value]));
        }

        return $user;
    }
}
