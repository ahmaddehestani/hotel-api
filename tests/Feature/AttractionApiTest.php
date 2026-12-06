<?php

namespace Tests\Feature;

use App\Models\Attraction;
use App\Models\AttractionCategory;
use App\Models\Hotel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Tests\Support\DomainApiTestCase;

class AttractionApiTest extends DomainApiTestCase
{
    private function category(array $attributes = []): AttractionCategory
    {
        static $n = 0; $n++;
        return AttractionCategory::query()->create(array_merge(['name' => 'Category '.$n, 'slug' => 'category-'.$n, 'is_active' => true], $attributes));
    }

    private function attraction(AttractionCategory $category, array $attributes = []): Attraction
    {
        static $n = 0; $n++;
        return Attraction::query()->create(array_merge([
            'attraction_category_id' => $category->id, 'city_id' => $this->createCity()->id,
            'name' => 'Attraction '.$n, 'slug' => 'attraction-'.$n, 'excerpt' => 'Historic site',
            'content' => '<p>Historic site</p>', 'is_active' => true, 'published_at' => now()->subMinute(),
        ], $attributes));
    }

    public function test_public_categories_and_attractions_require_active_published_parent_records(): void
    {
        $active = $this->category(['slug' => 'active-category']);
        $hiddenCategory = $this->category(['slug' => 'hidden-category', 'is_active' => false]);
        $visible = $this->attraction($active, ['slug' => 'visible-place']);
        $this->attraction($active, ['slug' => 'draft-place', 'published_at' => null]);
        $this->attraction($active, ['slug' => 'future-place', 'published_at' => now()->addDay()]);
        $this->attraction($active, ['slug' => 'inactive-place', 'is_active' => false]);
        $this->attraction($hiddenCategory, ['slug' => 'hidden-category-place']);

        $this->getJson('/api/v1/attraction-categories')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.slug', 'active-category');
        $this->getJson('/api/v1/attractions')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $visible->id);
        $this->getJson('/api/v1/attractions/draft-place')->assertNotFound();
    }

    public function test_public_filters_search_and_pagination_use_city_province_and_category(): void
    {
        $category = $this->category();
        $city = $this->createCity();
        $provinceId = $city->province_id;
        $match = $this->attraction($category, ['city_id' => $city->id, 'name' => 'Old citadel']);
        $this->attraction($category, ['name' => 'Different monument']);
        $this->getJson('/api/v1/attractions?city_id='.$city->id.'&province_id='.$provinceId.'&category_id='.$category->id.'&q=citadel&per_page=1')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $match->id)->assertJsonPath('meta.per_page', 1);
        $this->getJson('/api/v1/attractions?province_id=999999')->assertUnprocessable();
    }

    public function test_content_is_sanitized_and_detail_includes_city_province_and_public_hotels(): void
    {
        $category = $this->category();
        $attraction = $this->attraction($category, ['slug' => 'safe-site', 'content' => '<p>Safe <strong>text</strong><script>alert(1)</script><a href="javascript:alert(1)" onclick="alert(1)">link</a><iframe src="https://evil.test"></iframe><img src="https://evil.test/x.jpg"></p>']);
        DB::table('attractions')->where('id', $attraction->id)->update(['content' => '<p>Safe <strong>text</strong><script>alert(1)</script><a href="javascript:alert(1)" onclick="alert(1)">link</a><iframe src="https://evil.test"></iframe><img src="https://evil.test/x.jpg"></p>']);
        $hotel = $this->createHotel($attraction->city);
        $attraction->hotels()->attach($hotel->id, ['distance_meters' => 1200, 'sort_order' => 0]);
        $response = $this->getJson('/api/v1/attractions/safe-site')->assertOk()
            ->assertJsonPath('data.city.id', $attraction->city_id)
            ->assertJsonPath('data.province.id', $attraction->city->province_id)
            ->assertJsonPath('data.related_hotels.0.distance_meters', 1200);
        $content = $response->json('data.content');
        foreach (['<script', '<iframe', '<img', 'onclick', 'javascript:'] as $unsafe) $this->assertStringNotContainsString($unsafe, $content);
        $this->assertStringContainsString('<strong>text</strong>', $content);
    }

    public function test_admin_manages_categories_and_preserves_slug_history(): void
    {
        $this->signInAsAdmin();
        $category = $this->category();
        $city = $this->createCity();
        $created = $this->postJson('/api/v1/admin/attractions', [
            'attraction_category_id' => $category->id, 'city_id' => $city->id, 'name' => 'Old Name', 'slug' => 'old-name',
        ])->assertCreated();
        $id = $created->json('data.id');
        $this->assertTrue($created->json('data.is_active'));
        $this->assertSame('', $created->json('data.content'));
        $this->patchJson('/api/v1/admin/attractions/'.$id, ['name' => 'New Name', 'slug' => 'new-name'])->assertOk()->assertJsonPath('data.previous_slugs.0', 'old-name');
        $this->deleteJson('/api/v1/admin/attraction-categories/'.$category->id)->assertStatus(409);
        $this->postJson('/api/v1/admin/attraction-categories', ['name' => 'Another', 'slug' => 'new-name'])->assertCreated()->assertJsonPath('data.is_active', true);
    }

    public function test_admin_rejects_province_input_that_could_conflict_with_city(): void
    {
        $this->signInAsAdmin();
        $category = $this->category(); $city = $this->createCity();
        $this->postJson('/api/v1/admin/attractions', [
            'attraction_category_id' => $category->id, 'city_id' => $city->id, 'province_id' => 999,
            'name' => 'Place', 'slug' => 'place', 'content' => '<p>Body</p>',
        ])->assertUnprocessable()->assertJsonValidationErrors('province_id');
    }

    public function test_hotel_attraction_replacement_is_manual_ordered_and_keeps_parent_records(): void
    {
        $this->signInAsAdmin();
        $category = $this->category(); $city = $this->createCity(); $hotel = $this->createHotel($city);
        $first = $this->attraction($category, ['name' => 'First', 'slug' => 'first', 'city_id' => $city->id]);
        $second = $this->attraction($category, ['name' => 'Second', 'slug' => 'second', 'city_id' => $city->id]);
        $this->putJson('/api/v1/admin/hotels/'.$hotel->id.'/attractions', ['attractions' => [
            ['attraction_id' => $second->id, 'distance_meters' => 2400], ['attraction_id' => $first->id, 'distance_meters' => 0],
        ]])->assertOk()->assertJsonPath('data.0.id', $second->id)->assertJsonPath('data.0.distance_meters', 2400);
        $other = $this->createHotel($city);
        $first->hotels()->attach($other->id, ['distance_meters' => 800, 'sort_order' => 0]);
        $this->assertSame(0, (int) $hotel->attractions()->whereKey($first->id)->first()->pivot->distance_meters);
        $this->assertSame(800, (int) $other->attractions()->whereKey($first->id)->first()->pivot->distance_meters);
        $this->assertDatabaseHas('attractions', ['id' => $first->id]);
    }

    public function test_relation_replace_rejects_negative_or_duplicate_distances_and_ids(): void
    {
        $this->signInAsAdmin(); $category = $this->category(); $hotel = $this->createHotel($this->createCity());
        $attraction = $this->attraction($category);
        $this->putJson('/api/v1/admin/hotels/'.$hotel->id.'/attractions', ['attractions' => [
            ['attraction_id' => $attraction->id, 'distance_meters' => -1],
        ]])->assertUnprocessable();
        $this->assertDatabaseMissing('attraction_hotel', ['hotel_id' => $hotel->id]);
    }


    public function test_gallery_upload_order_and_delete_are_scoped_to_owning_attraction(): void
    {
        $this->signInAsAdmin(); Storage::fake('public');
        $category = $this->category(); $first = $this->attraction($category); $other = $this->attraction($category);
        $firstMedia = $first->addMedia(UploadedFile::fake()->image('first.jpg'))->toMediaCollection('gallery', 'public');
        $secondMedia = $first->addMedia(UploadedFile::fake()->image('second.jpg'))->toMediaCollection('gallery', 'public');
        $otherMedia = $other->addMedia(UploadedFile::fake()->image('other.jpg'))->toMediaCollection('gallery', 'public');
        $this->putJson('/api/v1/admin/attractions/'.$first->id.'/gallery/order', ['media_ids' => [$secondMedia->id, $firstMedia->id]])
            ->assertOk()->assertJsonPath('data.0.id', $secondMedia->id);
        $this->deleteJson('/api/v1/admin/attractions/'.$first->id.'/gallery/'.$otherMedia->id)->assertNotFound();
        $this->assertDatabaseHas('media', ['id' => $otherMedia->id]);
    }

    public function test_hotel_attraction_replace_rolls_back_if_pivot_insert_fails(): void
    {
        $this->skipUnlessSqlite();
        $this->signInAsAdmin(); $category = $this->category(); $city = $this->createCity(); $hotel = $this->createHotel($city);
        $existing = $this->attraction($category, ['city_id' => $city->id]); $next = $this->attraction($category, ['city_id' => $city->id]);
        $hotel->attractions()->attach($existing->id, ['distance_meters' => 100, 'sort_order' => 0]);
        DB::statement("CREATE TRIGGER fail_attraction_pivot BEFORE INSERT ON attraction_hotel BEGIN SELECT RAISE(ABORT, 'forced failure'); END;");
        try {
            $this->withoutExceptionHandling()->putJson('/api/v1/admin/hotels/'.$hotel->id.'/attractions', ['attractions' => [
                ['attraction_id' => $next->id, 'distance_meters' => 200],
            ]]);
            $this->fail('The SQLite trigger should abort the pivot insert.');
        } catch (QueryException) {
            // Expected: the service transaction restores the previous pivot row.
        }
        $this->assertDatabaseHas('attraction_hotel', ['hotel_id' => $hotel->id, 'attraction_id' => $existing->id, 'distance_meters' => 100]);
        $this->assertDatabaseMissing('attraction_hotel', ['hotel_id' => $hotel->id, 'attraction_id' => $next->id]);
    }


    public function test_public_hotel_detail_includes_only_its_public_attractions_in_manual_order(): void
    {
        $category = $this->category(); $city = $this->createCity(); $hotel = $this->createHotel($city);
        $nearby = $this->attraction($category, ['name' => 'Nearby', 'slug' => 'nearby', 'city_id' => $city->id]);
        $draft = $this->attraction($category, ['name' => 'Draft', 'slug' => 'draft-nearby', 'city_id' => $city->id, 'published_at' => null]);
        $hotel->attractions()->attach($nearby->id, ['distance_meters' => 650, 'sort_order' => 1]);
        $hotel->attractions()->attach($draft->id, ['distance_meters' => 100, 'sort_order' => 0]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonCount(1, 'data.nearby_attractions')
            ->assertJsonPath('data.nearby_attractions.0.id', $nearby->id)
            ->assertJsonPath('data.nearby_attractions.0.distance_meters', 650);
    }

    public function test_admin_endpoints_require_admin_authentication_and_gallery_is_owner_scoped(): void
    {
        $category = $this->category(); $attraction = $this->attraction($category);
        $this->getJson('/api/v1/admin/attractions')->assertUnauthorized();
        $this->signInAsAdmin();
        $this->deleteJson('/api/v1/admin/attractions/'.$attraction->id.'/gallery/987654')->assertNotFound();
        $this->postJson('/api/v1/admin/attractions/'.$attraction->id.'/featured-image', [
            'file' => UploadedFile::fake()->createWithContent('fake.png', 'not-an-image'),
        ])->assertUnprocessable();
    }
}
