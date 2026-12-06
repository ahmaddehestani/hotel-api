<?php

namespace Tests\Feature;

use App\Enums\ReviewStatus;
use App\Models\ArticleReview;
use Illuminate\Support\Facades\DB;
use Tests\Support\DomainApiTestCase;

class ArticleReviewApiTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(str_repeat('t', 32))]);
    }

    public function test_guest_review_is_pending_and_public_response_never_contains_contact_data(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', [
            'author_name' => 'Guest Person', 'mobile' => '+31612345678', 'email' => 'guest@example.test', 'rating' => 5, 'body' => 'Helpful article',
        ])->assertCreated()->assertJsonMissingPath('data.mobile')->assertJsonMissingPath('data.email');
        $this->assertDatabaseHas('article_reviews', ['article_id' => $article->id, 'status' => 'pending']);
        $this->getJson('/api/v1/articles/'.$article->slug.'/reviews')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_review_input_requires_e164_mobile_integer_rating_and_plain_text_body(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        foreach ([
            ['author_name' => 'Guest Person', 'mobile' => '061234', 'rating' => 5, 'body' => 'Helpful article'],
            ['author_name' => 'Guest Person', 'mobile' => '+31612345678', 'rating' => 6, 'body' => 'Helpful article'],
            ['author_name' => 'Guest Person', 'mobile' => '+31612345678', 'rating' => 5, 'body' => '<b>HTML</b>'],
        ] as $payload) {
            $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', $payload)->assertUnprocessable();
        }
    }

    public function test_review_submission_guard_blocks_same_mobile_for_same_article_for_24_hours_even_after_delete(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        $payload = ['author_name' => 'Guest Person', 'mobile' => '+31612345678', 'rating' => 4, 'body' => 'Helpful article'];
        $response = $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', $payload)->assertCreated();
        $id = $response->json('data.id');
        $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', $payload)->assertUnprocessable();
        ArticleReview::query()->whereKey($id)->delete();
        $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', $payload)->assertUnprocessable();
        $this->assertDatabaseHas('review_submission_claims', ['reviewable_type' => 'article', 'reviewable_id' => $article->id]);
    }

    public function test_article_and_hotel_deduplication_scopes_are_independent(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $payload = ['author_name' => 'Guest Person', 'mobile' => '+31612345678', 'rating' => 5, 'body' => 'Helpful review'];
        $this->postJson('/api/v1/hotels/'.$hotel->slug.'/reviews', $payload)->assertCreated();
        $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', $payload)->assertCreated();
        $this->assertDatabaseHas('review_submission_claims', ['reviewable_type' => 'hotel', 'reviewable_id' => $hotel->id]);
        $this->assertDatabaseHas('review_submission_claims', ['reviewable_type' => 'article', 'reviewable_id' => $article->id]);
    }

    public function test_hourly_ip_limit_is_shared_and_does_not_store_raw_ip(): void
    {
        $category = $this->createArticleCategory();
        $payload = ['author_name' => 'Guest Person', 'rating' => 3, 'body' => 'Helpful article'];
        for ($i = 1; $i <= 3; $i++) {
            $article = $this->createArticle($category, ['slug' => 'ip-limit-'.$i]);
            $this->postJson('/api/v1/articles/'.$article->slug.'/reviews', $payload + ['mobile' => '+3161234567'.$i])->assertCreated();
        }
        $fourth = $this->createArticle($category, ['slug' => 'ip-limit-fourth']);
        $this->postJson('/api/v1/articles/'.$fourth->slug.'/reviews', $payload + ['mobile' => '+31612345674'])->assertStatus(429);
        $this->assertDatabaseMissing('review_submission_rate_limits', ['key_hash' => '127.0.0.1']);
    }

    public function test_public_reviews_and_rating_statistics_use_approved_only(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        $approved = $this->createArticleReview($article, ['rating' => 4, 'status' => ReviewStatus::Approved, 'manager_reply' => 'Thanks']);
        $this->createArticleReview($article, ['rating' => 1, 'status' => ReviewStatus::Pending]);
        $this->getJson('/api/v1/articles/'.$article->slug.'/reviews?rating=4')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $approved->id)->assertJsonMissingPath('data.0.mobile');
        $this->getJson('/api/v1/articles/'.$article->slug)->assertJsonPath('data.average_rating', 4)->assertJsonPath('data.review_count', 1);
    }

    public function test_admin_can_filter_moderate_reply_and_delete_review_without_editing_contact_fields(): void
    {
        $this->getJson('/api/v1/admin/article-reviews')->assertUnauthorized();
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $review = $this->createArticleReview($article, ['author_name' => 'Old Name', 'mobile' => '+31612345678', 'email' => 'private@example.test', 'status' => 'pending']);
        $this->getJson('/api/v1/admin/article-reviews?mobile=%2B31612345678')->assertOk()->assertJsonPath('data.0.mobile', '+31612345678');
        $this->patchJson('/api/v1/admin/article-reviews/'.$review->id, [
            'author_name' => 'Updated Name', 'rating' => 2, 'body' => 'Updated body', 'status' => 'approved',
            'manager_reply' => 'Manager response', 'mobile' => '+31600000000', 'email' => 'changed@example.test',
        ])->assertOk()->assertJsonPath('data.status', 'approved')->assertJsonPath('data.manager_reply', 'Manager response')
            ->assertJsonPath('data.mobile', '+31612345678')->assertJsonPath('data.email', 'private@example.test');
        $this->patchJson('/api/v1/admin/article-reviews/'.$review->id, ['manager_reply' => null])->assertOk()->assertJsonPath('data.manager_reply', null);
        $this->deleteJson('/api/v1/admin/article-reviews/'.$review->id)->assertOk();
    }

    public function test_nested_review_management_checks_parent_ownership(): void
    {
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $other = $this->createArticle($this->createArticleCategory());
        $review = $this->createArticleReview($article);
        $this->getJson('/api/v1/admin/articles/'.$other->id.'/reviews')->assertOk()->assertJsonCount(0, 'data');
        $this->patchJson('/api/v1/admin/articles/'.$other->id.'/reviews/'.$review->id, ['status' => 'rejected'])->assertNotFound();
    }

    public function test_public_reviews_hide_non_public_articles_and_admin_review_updates_are_authorized(): void
    {
        $article = $this->createArticle($this->createArticleCategory(), ['published_at' => null]);
        $this->getJson('/api/v1/articles/'.$article->slug.'/reviews')->assertNotFound();
        $this->patchJson('/api/v1/admin/article-reviews/1', ['status' => 'approved'])->assertUnauthorized();
    }
}
