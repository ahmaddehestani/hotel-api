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

    public function test_non_admin_is_forbidden(): void
    {
        $user = \App\Models\User::query()->create(['name' => 'Viewer', 'email' => 'viewer@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum');
        $this->getJson('/api/v1/admin/seo/static_page/homepage')->assertForbidden();
    }

    public function test_all_six_owner_types_can_store_and_read_metadata(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $article = $this->createArticle($this->createArticleCategory());
        $landingCategory = \App\Models\LandingCategory::query()->create(['name' => 'Category', 'slug' => 'seo-landing-cat']);
        $landing = \App\Models\Landing::query()->create(['landing_category_id' => $landingCategory->id, 'title' => 'Landing', 'slug' => 'seo-landing', 'content' => '<p>Text</p>']);
        $attractionCategory = \App\Models\AttractionCategory::query()->create(['name' => 'Category', 'slug' => 'seo-attraction-cat']);
        $attraction = \App\Models\Attraction::query()->create(['attraction_category_id' => $attractionCategory->id, 'city_id' => $city->id, 'name' => 'Place', 'slug' => 'seo-place', 'content' => '<p>Text</p>']);
        foreach (['hotel' => $hotel, 'article' => $article, 'landing' => $landing, 'attraction' => $attraction, 'city' => $city, 'province' => $city->province] as $type => $owner) {
            $url = '/api/v1/admin/seo/'.$type.'/'.$owner->getKey();
            $this->putJson($url, ['meta_title' => 'Custom '.$type])->assertOk()->assertJsonPath('data.resolved.meta_title', 'Custom '.$type);
            $this->getJson($url)->assertOk()->assertJsonMissing(['owner_type' => $type]);
        }
    }

    public function test_failed_image_validation_preserves_existing_image(): void
    {
        $this->signInAsAdmin(); Storage::fake('public');
        $url = '/api/v1/admin/seo/static-pages/homepage/og-image';
        $id = $this->postJson($url, ['file' => UploadedFile::fake()->image('existing.jpg')])->assertOk()->json('data.override.og_image_id');
        $this->postJson($url, ['file' => UploadedFile::fake()->createWithContent('fake.png', 'invalid')])->assertUnprocessable();
        $this->getJson('/api/v1/admin/seo/static_page/homepage')->assertOk()->assertJsonPath('data.override.og_image_id', $id);
        $this->assertDatabaseHas('media', ['id' => $id]);
    }

    public function test_deleting_static_override_cleans_only_its_image(): void
    {
        $this->signInAsAdmin(); Storage::fake('public');
        $id = $this->postJson('/api/v1/admin/seo/static-pages/homepage/og-image', ['file' => UploadedFile::fake()->image('page.jpg')])->assertOk()->json('data.override.og_image_id');
        $this->deleteJson('/api/v1/admin/seo/static_page/homepage')->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $id]);
    }

    public function test_failed_metadata_update_preserves_previous_override(): void
    {
        $this->skipUnlessSqlite();
        $this->signInAsAdmin(); $city = $this->createCity();
        $url = '/api/v1/admin/seo/city/'.$city->id;
        $this->putJson($url, ['meta_title' => 'Before'])->assertOk();
        \Illuminate\Support\Facades\DB::unprepared("CREATE TRIGGER reject_seo_update BEFORE UPDATE ON seo_metadata BEGIN SELECT RAISE(ABORT, 'forced'); END");
        try {
            $this->withoutExceptionHandling()->putJson($url, ['meta_title' => 'After']);
            $this->fail('The SQLite trigger should prevent the update.');
        } catch (\Illuminate\Database\QueryException) {
            $this->assertDatabaseHas('seo_metadata', ['owner_type' => 'city', 'owner_key' => (string) $city->id, 'meta_title' => 'Before']);
        }
    }

}
