<?php

namespace Tests\Feature;

use App\Enums\FaqScope;
use App\Models\CustomFaq;
use App\Models\FaqBankItem;
use App\Models\Hotel;
use App\Models\Landing;
use App\Models\LandingCategory;
use App\Services\FaqService;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\Support\DomainApiTestCase;

class LandingApiTest extends DomainApiTestCase
{
    public function test_public_categories_include_only_active_categories_in_stable_order(): void
    {
        LandingCategory::query()->create(['name' => 'Later', 'slug' => 'later', 'sort_order' => 2]);
        LandingCategory::query()->create(['name' => 'First', 'slug' => 'first', 'sort_order' => 1]);
        LandingCategory::query()->create(['name' => 'Hidden', 'slug' => 'hidden', 'is_active' => false]);

        $this->getJson('/api/v1/landing-categories')->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'first')
            ->assertJsonPath('data.1.slug', 'later');
    }

    public function test_public_landing_search_filter_and_pagination_only_include_publishable_rows(): void
    {
        $category = $this->createCategory();
        $other = $this->createCategory(['slug' => 'other-category']);
        $first = $this->createLanding($category, ['title' => 'Mashhad family', 'slug' => 'mashhad-family', 'published_at' => now()->subDay()]);
        $this->createLanding($category, ['title' => 'Mashhad hidden', 'slug' => 'mashhad-hidden', 'published_at' => null]);
        $this->createLanding($category, ['title' => 'Inactive', 'slug' => 'inactive', 'is_active' => false, 'published_at' => now()->subDay()]);
        $this->createLanding($other, ['title' => 'Other category', 'slug' => 'other', 'published_at' => now()->subDay()]);
        $category->update(['is_active' => false]);

        $this->getJson('/api/v1/landings?q=Mashhad&category_id='.$category->id.'&per_page=1')
            ->assertOk()->assertJsonCount(0, 'data');

        $category->update(['is_active' => true]);
        $this->getJson('/api/v1/landings?q=Mashhad&category_id='.$category->id.'&per_page=1')
            ->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $first->id)
            ->assertJsonPath('meta.per_page', 1);
        $this->getJson('/api/v1/landings?category_id=99999')->assertUnprocessable();
    }

    public function test_public_detail_includes_safe_content_selected_public_hotels_and_faqs(): void
    {
        $this->signInAsAdmin();
        $category = $this->createCategory();
        $landing = $this->createLanding($category, [
            'slug' => 'public-detail',
            'published_at' => now()->subMinute(),
            'content' => '<p>Allowed <strong>format</strong><script>alert(1)</script><a href="javascript:alert(1)" onclick="alert(1)">link</a><img src="data:image/svg+xml,<svg onload=alert(1)>"><iframe src="https://evil.example"></iframe><span style="background:url(javascript:alert(1))">text</span></p>',
        ]);
        $city = $this->createCity();
        $publicHotel = $this->createHotel($city);
        $inactiveHotel = $this->createHotel($city, ['is_active' => false]);
        $unpublishedHotel = $this->createHotel($city, ['is_published' => false]);
        $landing->hotels()->sync([$publicHotel->id => ['sort_order' => 1], $inactiveHotel->id => ['sort_order' => 0], $unpublishedHotel->id => ['sort_order' => 2]]);
        $bank = FaqBankItem::query()->create(['scope' => FaqScope::Landing, 'question' => 'Parent Q', 'answer' => 'Parent A', 'sort_order' => 1]);
        app(FaqService::class)->replaceBankItems(FaqScope::Landing, (int) $landing->id, [(int) $bank->id]);
        CustomFaq::query()->create(['owner_type' => 'landing', 'owner_id' => $landing->id, 'question' => 'Custom Q', 'answer' => 'Custom A']);

        $response = $this->getJson('/api/v1/landings/public-detail')->assertOk()
            ->assertJsonPath('data.hotels.0.id', $publicHotel->id)
            ->assertJsonCount(1, 'data.hotels')
            ->assertJsonPath('data.faqs.0.question', 'Parent Q')
            ->assertJsonPath('data.faqs.1.question', 'Custom Q');

        $content = $response->json('data.content');
        $this->assertStringContainsString('<p>Allowed', $content);
        $this->assertStringContainsString('<strong>format</strong>', $content);
        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringNotContainsString('<iframe', $content);
        $this->assertStringNotContainsString('data:image', $content);
        $this->assertStringNotContainsString('style=', $content);
        $this->assertStringNotContainsString('onclick', $content);
        $this->assertStringNotContainsString('javascript:', $content);
    }

    public function test_future_inactive_unpublished_and_inactive_category_landings_are_404(): void
    {
        $category = $this->createCategory();
        $future = $this->createLanding($category, ['slug' => 'future', 'published_at' => now()->addDay()]);
        $inactive = $this->createLanding($category, ['slug' => 'inactive-page', 'is_active' => false, 'published_at' => now()->subDay()]);
        $draft = $this->createLanding($category, ['slug' => 'draft', 'published_at' => null]);
        $category->update(['is_active' => false]);
        $hiddenCategory = $this->createCategory(['slug' => 'inactive-category', 'is_active' => false]);
        $hidden = $this->createLanding($hiddenCategory, ['slug' => 'hidden-category-page', 'published_at' => now()->subDay()]);

        foreach ([$future, $inactive, $draft, $hidden] as $landing) {
            $this->getJson('/api/v1/landings/'.$landing->slug)->assertNotFound();
        }
    }

    public function test_admin_manages_categories_and_cannot_delete_a_category_in_use(): void
    {
        $this->signInAsAdmin();
        $created = $this->postJson('/api/v1/admin/landing-categories', ['name' => 'Travel', 'slug' => 'travel'])
            ->assertCreated()->assertJsonPath('data.slug', 'travel');
        $id = $created->json('data.id');
        $this->patchJson('/api/v1/admin/landing-categories/'.$id, ['sort_order' => 3, 'is_active' => false])
            ->assertOk()->assertJsonPath('data.sort_order', 3)->assertJsonPath('data.is_active', false);
        $category = LandingCategory::query()->findOrFail($id);
        $this->createLanding($category);
        $this->deleteJson('/api/v1/admin/landing-categories/'.$id)->assertStatus(409);
        $this->postJson('/api/v1/admin/landing-categories', ['name' => 'Duplicate', 'slug' => 'travel'])->assertUnprocessable();
    }

    public function test_admin_manages_landings_and_slug_changes_preserve_previous_paths(): void
    {
        $this->signInAsAdmin();
        $category = $this->createCategory();
        $created = $this->postJson('/api/v1/admin/landings', [
            'landing_category_id' => $category->id,
            'title' => 'Draft Page',
            'slug' => 'draft-page',
            'content' => '<h2>Draft</h2>',
        ])->assertCreated()->assertJsonPath('data.published_at', null);
        $id = $created->json('data.id');
        $this->patchJson('/api/v1/admin/landings/'.$id, [
            'slug' => 'new-page',
            'published_at' => CarbonImmutable::now('UTC')->subMinute()->toIso8601String(),
            'is_featured_homepage' => true,
            'homepage_sort_order' => 4,
        ])->assertOk()
            ->assertJsonPath('data.slug', 'new-page')
            ->assertJsonPath('data.previous_slugs.0', 'draft-page')
            ->assertJsonPath('data.is_featured_homepage', true);
        $this->assertDatabaseHas('landing_slug_histories', ['landing_id' => $id, 'slug' => 'draft-page']);
        $this->postJson('/api/v1/admin/landings', [
            'landing_category_id' => $category->id, 'title' => 'Duplicate', 'slug' => 'new-page', 'content' => '',
        ])->assertUnprocessable();
    }

    public function test_publication_time_requires_an_explicit_timezone_and_slug_format_is_restricted(): void
    {
        $this->signInAsAdmin();
        $category = $this->createCategory();
        $payload = ['landing_category_id' => $category->id, 'title' => 'Invalid', 'slug' => 'bad--slug', 'content' => ''];
        $this->postJson('/api/v1/admin/landings', $payload + ['published_at' => '2026-12-01T10:00:00'])->assertUnprocessable();
        $this->postJson('/api/v1/admin/landings', $payload)->assertUnprocessable();
    }

    public function test_content_sanitizer_preserves_allowed_markup_and_removes_script_attributes_and_unsafe_urls(): void
    {
        $category = $this->createCategory();
        $landing = $this->createLanding($category, [
            'content' => '<p onclick="x()">Hello <strong>safe</strong><script>alert(1)</script></p><a href="javascript:alert(1)">bad</a><a href="https://example.test" title="ok">safe link</a><img src="https://example.test/image.jpg" alt="safe image"><iframe src="https://evil.example"></iframe><div style="color:red">styled</div>',
        ]);

        $this->assertStringContainsString('<p>', $landing->fresh()->content);
        $this->assertStringContainsString('<strong>safe</strong>', $landing->fresh()->content);
        $this->assertStringContainsString('href="https://example.test"', $landing->fresh()->content);
        $this->assertStringContainsString('src="https://example.test/image.jpg"', $landing->fresh()->content);
        $this->assertStringNotContainsString('<script', $landing->fresh()->content);
        $this->assertStringNotContainsString('<iframe', $landing->fresh()->content);
        $this->assertStringNotContainsString('style=', $landing->fresh()->content);
        $this->assertStringNotContainsString('onclick', $landing->fresh()->content);
        $this->assertStringNotContainsString('javascript:', $landing->fresh()->content);
    }

    public function test_hotel_replacement_is_ordered_unique_and_keeps_hidden_selections_for_admin(): void
    {
        $this->signInAsAdmin();
        $category = $this->createCategory();
        $landing = $this->createLanding($category);
        $city = $this->createCity();
        $first = $this->createHotel($city);
        $inactive = $this->createHotel($city, ['is_active' => false]);

        $this->putJson('/api/v1/admin/landings/'.$landing->id.'/hotels', ['hotel_ids' => [$inactive->id, $first->id]])
            ->assertOk()->assertJsonPath('data.hotels.0.id', $inactive->id);
        $this->getJson('/api/v1/landings/'.$landing->slug)->assertNotFound();
        $landing->update(['published_at' => now()->subMinute()]);
        $this->getJson('/api/v1/landings/'.$landing->slug)->assertOk()
            ->assertJsonCount(1, 'data.hotels')
            ->assertJsonPath('data.hotels.0.id', $first->id);
        $this->putJson('/api/v1/admin/landings/'.$landing->id.'/hotels', ['hotel_ids' => [$first->id, $first->id]])->assertUnprocessable();
        $this->putJson('/api/v1/admin/landings/'.$landing->id.'/hotels', ['hotel_ids' => []])->assertOk()->assertJsonCount(0, 'data.hotels');
    }

    public function test_hotel_replacement_rolls_back_when_a_pivot_insert_fails(): void
    {
        $this->skipUnlessSqlite();
        $this->signInAsAdmin();
        $landing = $this->createLanding($this->createCategory());
        $city = $this->createCity();
        $old = $this->createHotel($city);
        $new = $this->createHotel($city);
        $landing->hotels()->attach($old->id, ['sort_order' => 0]);
        DB::unprepared("CREATE TRIGGER fail_landing_hotel_insert BEFORE INSERT ON landing_hotel BEGIN SELECT RAISE(FAIL, 'injected test failure'); END");

        try {
            $this->putJson('/api/v1/admin/landings/'.$landing->id.'/hotels', ['hotel_ids' => [$new->id]])->assertServerError();
        } finally {
            DB::unprepared('DROP TRIGGER IF EXISTS fail_landing_hotel_insert');
        }

        $this->assertDatabaseHas('landing_hotel', ['landing_id' => $landing->id, 'hotel_id' => $old->id]);
        $this->assertDatabaseMissing('landing_hotel', ['landing_id' => $landing->id, 'hotel_id' => $new->id]);
    }

    public function test_landing_can_exist_without_hotels_and_featured_homepage_scope_requires_publication(): void
    {
        $category = $this->createCategory();
        $draft = $this->createLanding($category, ['slug' => 'featured-draft', 'is_featured_homepage' => true]);
        $published = $this->createLanding($category, ['slug' => 'featured-live', 'is_featured_homepage' => true, 'homepage_sort_order' => 2, 'published_at' => now()->subDay()]);
        $this->assertSame([$published->id], Landing::query()->featuredForHomepage()->pluck('id')->all());
        $this->getJson('/api/v1/landings/featured-live')->assertOk()->assertJsonCount(0, 'data.hotels');
        $this->assertDatabaseHas('landings', ['id' => $draft->id, 'is_featured_homepage' => true]);
    }

    public function test_featured_image_validates_uploads_and_supports_replace_and_delete(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $landing = $this->createLanding($this->createCategory());

        $this->post('/api/v1/admin/landings/'.$landing->id.'/featured-image', ['file' => UploadedFile::fake()->createWithContent('fake.png', 'not-an-image')], ['Accept' => 'application/json'])
            ->assertUnprocessable();
        $this->post('/api/v1/admin/landings/'.$landing->id.'/featured-image', ['file' => UploadedFile::fake()->image('first.png')], ['Accept' => 'application/json'])
            ->assertCreated();
        $this->post('/api/v1/admin/landings/'.$landing->id.'/featured-image', ['file' => UploadedFile::fake()->image('second.png')], ['Accept' => 'application/json'])
            ->assertCreated();
        $this->assertSame(1, $landing->fresh()->getMedia('featured_image')->count());
        $this->deleteJson('/api/v1/admin/landings/'.$landing->id.'/featured-image')->assertOk();
        $this->assertSame(0, $landing->fresh()->getMedia('featured_image')->count());
    }

    public function test_landing_faq_uses_existing_landing_scope_and_deletes_only_owner_data(): void
    {
        $this->signInAsAdmin();
        $landing = $this->createLanding($this->createCategory(), ['published_at' => now()->subMinute()]);
        $master = FaqBankItem::query()->create(['scope' => FaqScope::Landing, 'question' => 'Master', 'answer' => 'Master answer']);
        $this->putJson('/api/v1/admin/faqs/landing/'.$landing->id.'/bank-items', ['faq_bank_item_ids' => [$master->id]])->assertOk();
        $this->postJson('/api/v1/admin/faqs/landing/'.$landing->id.'/custom', ['question' => 'Custom', 'answer' => 'Custom answer'])->assertCreated();
        $this->getJson('/api/v1/admin/landings/'.$landing->id)->assertJsonCount(1, 'data.faqs.bank_items')->assertJsonCount(1, 'data.faqs.custom_items');
        $this->getJson('/api/v1/landings/'.$landing->slug)->assertJsonPath('data.faqs.0.question', 'Master');
        $landing->delete();
        $this->assertDatabaseHas('faq_bank_items', ['id' => $master->id]);
        $this->assertDatabaseMissing('faq_assignments', ['owner_type' => 'landing', 'owner_id' => $landing->id]);
        $this->assertDatabaseMissing('custom_faqs', ['owner_type' => 'landing', 'owner_id' => $landing->id]);
    }

    public function test_management_routes_require_admin_and_nested_faq_owner_is_scoped(): void
    {
        $landing = $this->createLanding($this->createCategory());
        $this->getJson('/api/v1/admin/landings')->assertUnauthorized();
        $user = \App\Models\User::query()->create(['name' => 'Regular user', 'email' => 'regular-landing@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/landings')->assertForbidden();
        $this->signInAsAdmin();
        $this->getJson('/api/v1/admin/faqs/landing/99999')->assertNotFound();
        $this->getJson('/api/v1/landings/not-a-real-page')->assertNotFound();
    }

    public function test_landing_module_uses_dedicated_routes_without_article_prefix(): void
    {
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('landings'));
        $this->assertTrue(class_exists(Landing::class));
        $category = $this->createCategory();
        $landing = $this->createLanding($category, ['published_at' => now()->subMinute()]);
        $this->getJson('/api/v1/landings/'.$landing->slug)->assertOk()->assertJsonPath('data.slug', $landing->slug);
        $this->getJson('/api/v1/articles/'.$landing->slug)->assertNotFound();
    }

    private function createCategory(array $attributes = []): LandingCategory
    {
        static $sequence = 0;
        $sequence++;

        return LandingCategory::query()->create(array_merge([
            'name' => 'Landing category '.$sequence,
            'slug' => 'landing-category-'.$sequence,
            'is_active' => true,
        ], $attributes));
    }

    private function createLanding(LandingCategory $category, array $attributes = []): Landing
    {
        static $sequence = 0;
        $sequence++;

        return Landing::query()->create(array_merge([
            'landing_category_id' => $category->id,
            'title' => 'Landing '.$sequence,
            'slug' => 'landing-'.$sequence,
            'excerpt' => 'Short excerpt',
            'content' => '<p>Safe content</p>',
            'is_active' => true,
            'is_featured_homepage' => false,
        ], $attributes));
    }
}
