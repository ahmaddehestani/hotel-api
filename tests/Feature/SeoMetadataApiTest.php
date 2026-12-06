<?php

namespace Tests\Feature;

use App\Models\SeoMetadata;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DomainApiTestCase;

class SeoMetadataApiTest extends DomainApiTestCase
{
    public function test_admin_metadata_fallback_update_and_deletion(): void
    {
        $city = $this->createCity(['name' => 'Real city', 'short_description' => 'Real description']);
        $this->getJson('/api/v1/admin/seo/city/'.$city->id)->assertUnauthorized();
        $this->signInAsAdmin();
        $url = '/api/v1/admin/seo/city/'.$city->id;
        $this->getJson($url)->assertOk()->assertJsonPath('data.resolved.meta_title', 'Real city');
        $this->putJson($url, ['meta_title' => 'Custom', 'is_indexable' => false, 'is_followable' => true])->assertOk()
            ->assertJsonPath('data.resolved.meta_title', 'Custom')->assertJsonPath('data.resolved.is_indexable', false)
            ->assertJsonPath('data.resolved.is_followable', true);
        $this->putJson($url, ['meta_title' => 'Another'])->assertOk();
        $this->assertSame(1, SeoMetadata::query()->where('owner_type', 'city')->where('owner_key', (string) $city->id)->count());
        $this->deleteJson($url)->assertOk();
        $this->getJson($url)->assertJsonPath('data.resolved.meta_title', 'Real city');
    }

    public function test_invalid_owner_and_bad_url_or_html_are_rejected(): void
    {
        $this->signInAsAdmin(); $city = $this->createCity();
        $this->getJson('/api/v1/admin/seo/invalid/1')->assertNotFound();
        $this->getJson('/api/v1/admin/seo/city/999999')->assertNotFound();
        $this->getJson('/api/v1/admin/seo/static_page/invalid')->assertNotFound();
        $url = '/api/v1/admin/seo/city/'.$city->id;
        $this->putJson($url, ['meta_title' => '<script>x</script>', 'canonical_url' => 'https://user:pass@example.com/#x'])->assertUnprocessable();
        $this->putJson($url, ['canonical_url' => 'javascript:alert(1)'])->assertUnprocessable();
    }

    public function test_static_page_and_owner_deletion_cleanup(): void
    {
        $this->signInAsAdmin(); $city = $this->createCity();
        $this->putJson('/api/v1/admin/seo/static_page/homepage', ['meta_title' => 'Home'])->assertOk();
        $this->putJson('/api/v1/admin/seo/city/'.$city->id, ['meta_title' => 'City'])->assertOk();
        $city->delete();
        $this->assertDatabaseMissing('seo_metadata', ['owner_type' => 'city', 'owner_key' => (string) $city->id]);
    }

    public function test_image_must_belong_to_owner(): void
    {
        $this->signInAsAdmin(); Storage::fake('public');
        $city = $this->createCity(); $other = $this->createCity();
        $media = $other->addMedia(UploadedFile::fake()->image('other.jpg'))->toMediaCollection('featured_image', 'public');
        $this->putJson('/api/v1/admin/seo/city/'.$city->id, ['og_image_id' => $media->id])->assertUnprocessable();
    }
    public function test_direct_query_delete_cleans_only_that_owner(): void
    {
        $this->signInAsAdmin(); $first = $this->createCity(); $second = $this->createCity();
        $this->putJson('/api/v1/admin/seo/city/'.$first->id, ['meta_title' => 'First'])->assertOk();
        $this->putJson('/api/v1/admin/seo/city/'.$second->id, ['meta_title' => 'Second'])->assertOk();
        \Illuminate\Support\Facades\DB::table('cities')->where('id', $first->id)->delete();
        $this->assertDatabaseMissing('seo_metadata', ['owner_type' => 'city', 'owner_key' => (string) $first->id]);
        $this->assertDatabaseHas('seo_metadata', ['owner_type' => 'city', 'owner_key' => (string) $second->id]);
    }

    public function test_static_page_image_is_uploaded_replaced_and_deleted(): void
    {
        $this->signInAsAdmin(); Storage::fake('public');
        $url = '/api/v1/admin/seo/static-pages/homepage/og-image';
        $first = $this->postJson($url, ['file' => UploadedFile::fake()->image('first.jpg')])->assertOk()->json('data.override.og_image_id');
        $second = $this->postJson($url, ['file' => UploadedFile::fake()->image('second.jpg')])->assertOk()->json('data.override.og_image_id');
        $this->assertNotEquals($first, $second);
        $this->assertDatabaseMissing('media', ['id' => $first]);
        $this->deleteJson($url)->assertOk()->assertJsonPath('data.override.og_image_id', null);
        $this->assertDatabaseMissing('media', ['id' => $second]);
    }

    public function test_static_page_rejects_another_pages_image(): void
    {
        $this->signInAsAdmin(); Storage::fake('public');
        $id = $this->postJson('/api/v1/admin/seo/static-pages/homepage/og-image', ['file' => UploadedFile::fake()->image('page.jpg')])->assertOk()->json('data.override.og_image_id');
        $this->putJson('/api/v1/admin/seo/static_page/contact', ['og_image_id' => $id])->assertUnprocessable();
    }

}
