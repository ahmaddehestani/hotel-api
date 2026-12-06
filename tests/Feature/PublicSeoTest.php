<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class PublicSeoTest extends DomainApiTestCase
{
    public function test_city_detail_uses_real_name_and_canonical_path_without_backend_domain(): void
    {
        config(['seo.frontend_url' => null]);
        $city = $this->createCity(['name' => 'Real City', 'slug' => 'real-city']);
        $this->getJson('/api/v1/cities/real-city')->assertOk()
            ->assertJsonPath('data.seo.meta_title', 'Real City')
            ->assertJsonPath('data.seo.canonical_url', null)
            ->assertJsonPath('data.seo.canonical_path', '/cities/real-city');
    }

    public function test_static_page_overrides_are_public_and_follow_flags_are_independent(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $this->signInAsAdmin();
        $this->putJson('/api/v1/admin/seo/static_page/homepage', ['meta_title' => 'Home', 'is_indexable' => false, 'is_followable' => true])->assertOk();
        $this->getJson('/api/v1/seo/static-pages/homepage')->assertOk()
            ->assertJsonPath('data.canonical_path', '/')->assertJsonPath('data.canonical_url', 'https://frontend.example.test/')
            ->assertJsonPath('data.is_indexable', false)->assertJsonPath('data.is_followable', true);
        $this->getJson('/api/v1/seo/static-pages/unknown')->assertNotFound();
    }

    public function test_hidden_hotel_is_not_exposed_and_no_fake_rating_is_created(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city, ['slug' => 'test-hotel-seo', 'is_active' => true, 'is_published' => true]);
        $response = $this->getJson('/api/v1/hotels/test-hotel-seo')->assertOk()
            ->assertJsonPath('data.seo.canonical_path', '/hotels/test-hotel-seo')
            ->assertJsonPath('data.structured_data.@type', 'Hotel');
        $this->assertArrayNotHasKey('aggregateRating', $response->json('data.structured_data'));
        $hotel->update(['is_active' => false]);
        $this->getJson('/api/v1/hotels/test-hotel-seo')->assertNotFound();
    }
    public function test_breadcrumbs_use_actual_geography_and_configured_domain(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $city = $this->createCity(['name' => 'City', 'slug' => 'city-seo']);
        $this->createHotel($city, ['name' => 'Hotel', 'slug' => 'hotel-seo', 'is_active' => true, 'is_published' => true]);
        $this->getJson('/api/v1/hotels/hotel-seo')->assertOk()
            ->assertJsonPath('data.breadcrumbs.@type', 'BreadcrumbList')
            ->assertJsonPath('data.breadcrumbs.itemListElement.1.name', 'City')
            ->assertJsonPath('data.breadcrumbs.itemListElement.2.item', 'https://frontend.example.test/hotels/hotel-seo');
    }

    public function test_article_structured_author_and_publication_are_real(): void
    {
        $article = $this->createArticle($this->createArticleCategory(), ['slug' => 'seo-article']);
        $result = $this->getJson('/api/v1/articles/seo-article')->assertOk();
        $result->assertJsonPath('data.structured_data.@type', 'Article')
            ->assertJsonPath('data.structured_data.author.name', $article->author->name)
            ->assertJsonPath('data.structured_data.datePublished', $article->published_at->toIso8601String());
        $this->assertArrayNotHasKey('aggregateRating', $result->json('data.structured_data'));
    }

    public function test_explicit_canonical_override_is_preserved(): void
    {
        $city = $this->createCity(['slug' => 'seo-override']);
        $this->signInAsAdmin();
        $this->putJson('/api/v1/admin/seo/city/'.$city->id, ['canonical_url' => 'https://example.test/actual'])->assertOk();
        $this->getJson('/api/v1/cities/seo-override')->assertOk()->assertJsonPath('data.seo.canonical_url', 'https://example.test/actual');
    }

    public function test_article_rating_uses_only_approved_reviews(): void
    {
        $article = $this->createArticle($this->createArticleCategory(), ['slug' => 'ratings-article']);
        $this->createArticleReview($article, ['rating' => 4, 'status' => \App\Enums\ReviewStatus::Approved]);
        $this->createArticleReview($article, ['rating' => 1, 'status' => \App\Enums\ReviewStatus::Pending]);
        $this->createArticleReview($article, ['rating' => 2, 'status' => \App\Enums\ReviewStatus::Rejected]);
        $this->getJson('/api/v1/articles/ratings-article')->assertOk()
            ->assertJsonPath('data.structured_data.aggregateRating.reviewCount', 1)
            ->assertJsonPath('data.structured_data.aggregateRating.ratingValue', 4);
    }

    public function test_public_seo_for_remaining_entity_types_and_attraction_breadcrumbs(): void
    {
        config(['seo.frontend_url' => 'https://frontend.example.test']);
        $city = $this->createCity(['slug' => 'seo-city']);
        $landingCategory = \App\Models\LandingCategory::query()->create(['name' => 'Category', 'slug' => 'seo-cat']);
        \App\Models\Landing::query()->create(['landing_category_id' => $landingCategory->id, 'title' => 'Landing title', 'slug' => 'seo-landing', 'content' => '<p>Text</p>', 'is_active' => true, 'published_at' => now()->subMinute()]);
        $category = \App\Models\AttractionCategory::query()->create(['name' => 'Category', 'slug' => 'seo-attractions']);
        \App\Models\Attraction::query()->create(['attraction_category_id' => $category->id, 'city_id' => $city->id, 'name' => 'Real place', 'slug' => 'seo-place', 'content' => '<p>Text</p>', 'is_active' => true, 'published_at' => now()->subMinute()]);
        $this->getJson('/api/v1/provinces/'.$city->province->slug)->assertOk()->assertJsonPath('data.seo.canonical_path', '/provinces/'.$city->province->slug);
        $this->getJson('/api/v1/landings/seo-landing')->assertOk()->assertJsonPath('data.seo.meta_title', 'Landing title');
        $this->getJson('/api/v1/attractions/seo-place')->assertOk()->assertJsonPath('data.structured_data.@type', 'TouristAttraction')->assertJsonPath('data.breadcrumbs.@type', 'BreadcrumbList');
    }

}
