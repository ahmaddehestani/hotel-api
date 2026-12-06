<?php

namespace Tests\Feature;

use App\Models\StoryGroup;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DomainApiTestCase;

class PromoApiTest extends DomainApiTestCase
{
    public function test_admin_access_and_banner_publication_require_an_image(): void
    {
        Storage::fake('public');
        $this->getJson('/api/v1/admin/banners')->assertUnauthorized();
        $this->signInAsAdmin();
        $id = $this->postJson('/api/v1/admin/banners', ['title' => 'Banner', 'placement' => 'homepage'])->assertCreated()->json('data.id');
        $this->getJson('/api/v1/banners?placement=homepage')->assertOk()->assertJsonCount(0, 'data');
        $this->postJson('/api/v1/admin/banners/'.$id.'/image', ['file' => UploadedFile::fake()->image('banner.jpg')])->assertCreated();
        $this->getJson('/api/v1/banners?placement=homepage')->assertOk()->assertJsonPath('data.0.id', $id)->assertJsonMissingPath('data.0.title');
    }

    public function test_invalid_window_and_unsafe_link_are_rejected(): void
    {
        $this->signInAsAdmin();
        $this->postJson('/api/v1/admin/banners', ['title' => 'Bad', 'placement' => 'unknown'])->assertUnprocessable();
        $this->postJson('/api/v1/admin/banners', ['title' => 'Bad', 'placement' => 'homepage', 'link_url' => '//evil.test'])->assertUnprocessable();
        $this->postJson('/api/v1/admin/story-groups', ['title' => 'Bad', 'starts_at' => '2026-01-02T00:00:00Z', 'ends_at' => '2026-01-01T00:00:00Z'])->assertUnprocessable();
    }

    public function test_story_items_are_scoped_to_their_group(): void
    {
        $this->signInAsAdmin();
        $first = StoryGroup::query()->create(['title' => 'First']);
        $second = StoryGroup::query()->create(['title' => 'Second']);
        $id = $this->postJson('/api/v1/admin/story-groups/'.$first->id.'/items', ['media_type' => 'image'])->assertCreated()->json('data.id');
        $this->patchJson('/api/v1/admin/story-groups/'.$second->id.'/items/'.$id, ['sort_order' => 3])->assertNotFound();
        $this->deleteJson('/api/v1/admin/story-groups/'.$second->id.'/items/'.$id)->assertNotFound();
        $this->getJson('/api/v1/stories')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_fake_image_is_rejected_without_replacing_existing_image(): void
    {
        Storage::fake('public'); $this->signInAsAdmin();
        $id = $this->postJson('/api/v1/admin/banners', ['title' => 'Banner', 'placement' => 'homepage'])->assertCreated()->json('data.id');
        $path = '/api/v1/admin/banners/'.$id.'/image';
        $media = $this->postJson($path, ['file' => UploadedFile::fake()->image('valid.jpg')])->assertCreated()->json('data.id');
        $this->postJson($path, ['file' => UploadedFile::fake()->createWithContent('fake.png', 'invalid')])->assertUnprocessable();
        $this->assertDatabaseHas('media', ['id' => $media]);
    }
    public function test_non_admin_is_forbidden(): void
    {
        $user = \App\Models\User::query()->create(['name' => 'Viewer', 'email' => 'viewer-promo@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum');
        $this->getJson('/api/v1/admin/banners')->assertForbidden();
    }

    public function test_group_needs_cover_and_valid_item_and_filters_by_its_own_items(): void
    {
        Storage::fake('public'); $this->signInAsAdmin();
        $first = $this->postJson('/api/v1/admin/story-groups', ['title' => 'First', 'sort_order' => 1])->assertCreated()->json('data.id');
        $second = $this->postJson('/api/v1/admin/story-groups', ['title' => 'Second', 'sort_order' => 2])->assertCreated()->json('data.id');
        $this->postJson('/api/v1/admin/story-groups/'.$first.'/cover', ['file' => UploadedFile::fake()->image('cover.jpg')])->assertCreated();
        $item = $this->postJson('/api/v1/admin/story-groups/'.$second.'/items', ['media_type' => 'image'])->assertCreated()->json('data.id');
        $this->postJson('/api/v1/admin/story-groups/'.$second.'/items/'.$item.'/media', ['file' => UploadedFile::fake()->image('item.jpg')])->assertCreated();
        $this->getJson('/api/v1/stories')->assertOk()->assertJsonCount(0, 'data');
        $own = $this->postJson('/api/v1/admin/story-groups/'.$first.'/items', ['media_type' => 'image'])->assertCreated()->json('data.id');
        $this->postJson('/api/v1/admin/story-groups/'.$first.'/items/'.$own.'/media', ['file' => UploadedFile::fake()->image('item.jpg')])->assertCreated();
        $this->getJson('/api/v1/stories')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $first);
        $this->patchJson('/api/v1/admin/story-groups/'.$first.'/items/'.$own, ['media_type' => 'video'])->assertUnprocessable();
    }

    public function test_partial_update_checks_previous_start_date(): void
    {
        $this->signInAsAdmin();
        $id = $this->postJson('/api/v1/admin/banners', ['title' => 'Scheduled', 'placement' => 'homepage', 'starts_at' => '2026-01-02T00:00:00Z'])->assertCreated()->json('data.id');
        $this->patchJson('/api/v1/admin/banners/'.$id, ['ends_at' => '2026-01-01T00:00:00Z'])->assertUnprocessable();
    }

    public function test_image_replacement_and_delete_are_scoped(): void
    {
        Storage::fake('public'); $this->signInAsAdmin();
        $id = $this->postJson('/api/v1/admin/banners', ['title' => 'Banner', 'placement' => 'homepage'])->assertCreated()->json('data.id');
        $url = '/api/v1/admin/banners/'.$id.'/image';
        $old = $this->postJson($url, ['file' => UploadedFile::fake()->image('old.jpg')])->assertCreated()->json('data.id');
        $new = $this->postJson($url, ['file' => UploadedFile::fake()->image('new.jpg')])->assertCreated()->json('data.id');
        $this->assertDatabaseMissing('media', ['id' => $old]);
        $this->assertDatabaseHas('media', ['id' => $new]);
        $this->deleteJson($url)->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $new]);
    }

}
