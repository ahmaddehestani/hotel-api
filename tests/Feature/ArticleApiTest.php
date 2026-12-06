<?php

namespace Tests\Feature;

use App\Enums\FaqScope;
use App\Models\CustomFaq;
use App\Models\FaqBankItem;
use App\Models\Article;
use App\Models\Hotel;
use App\Models\Landing;
use App\Models\LandingCategory;
use App\Models\User;
use App\Services\FaqService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DomainApiTestCase;

class ArticleApiTest extends DomainApiTestCase
{
    public function test_public_categories_only_return_active_categories_in_stable_order(): void
    {
        $this->createArticleCategory(['name' => 'Later', 'slug' => 'later-cat', 'sort_order' => 2]);
        $this->createArticleCategory(['name' => 'First', 'slug' => 'first-cat', 'sort_order' => 1]);
        $this->createArticleCategory(['name' => 'Hidden', 'slug' => 'hidden-cat', 'is_active' => false]);

        $this->getJson('/api/v1/article-categories')->assertOk()->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'first-cat')->assertJsonPath('data.1.slug', 'later-cat');
    }

    public function test_public_index_filters_independently_on_title_and_excerpt_and_paginates(): void
    {
        $category = $this->createArticleCategory();
        $first = $this->createArticle($category, ['title' => 'Mountain Guide', 'slug' => 'mountain-guide', 'excerpt' => 'A family trip']);
        $this->createArticle($category, ['title' => 'City Notes', 'slug' => 'city-notes', 'excerpt' => 'Mountain trip']);
        $this->createArticle($category, ['title' => 'Draft Guide', 'slug' => 'draft-guide', 'published_at' => null]);

        $this->getJson('/api/v1/articles?title=Mountain&per_page=1')->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $first->id)->assertJsonPath('meta.per_page', 1);
        $this->getJson('/api/v1/articles?excerpt=Mountain')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'city-notes');
        $this->getJson('/api/v1/articles?per_page=0')->assertUnprocessable();
    }

    public function test_public_article_detail_exposes_safe_author_and_only_approved_review_statistics(): void
    {
        $category = $this->createArticleCategory();
        $article = $this->createArticle($category, ['content' => '<h2>Safe</h2><script>alert(1)</script><p onclick="x()">Text</p>']);
        $this->createArticleReview($article, ['rating' => 4, 'status' => 'approved']);
        $this->createArticleReview($article, ['rating' => 1, 'status' => 'pending']);

        $response = $this->getJson('/api/v1/articles/'.$article->slug)->assertOk()
            ->assertJsonPath('data.author.name', 'Article Author')
            ->assertJsonPath('data.average_rating', 4)
            ->assertJsonPath('data.review_count', 1);
        $this->assertArrayNotHasKey('email', $response->json('data.author'));
        $this->assertStringContainsString('<h2>Safe</h2>', $response->json('data.content'));
        $this->assertStringNotContainsString('<script', $response->json('data.content'));
        $this->assertStringNotContainsString('onclick', $response->json('data.content'));
    }

    public function test_article_without_approved_reviews_has_null_average_and_zero_count(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        $this->getJson('/api/v1/articles/'.$article->slug)->assertOk()
            ->assertJsonPath('data.average_rating', null)->assertJsonPath('data.review_count', 0);
    }

    public function test_inactive_draft_future_and_inactive_category_articles_are_not_public(): void
    {
        $category = $this->createArticleCategory();
        $draft = $this->createArticle($category, ['slug' => 'draft', 'published_at' => null]);
        $inactive = $this->createArticle($category, ['slug' => 'inactive', 'is_active' => false]);
        $future = $this->createArticle($category, ['slug' => 'future', 'published_at' => now()->addDay()]);
        $hiddenCategory = $this->createArticleCategory(['is_active' => false]);
        $hidden = $this->createArticle($hiddenCategory, ['slug' => 'hidden-category']);

        foreach ([$draft, $inactive, $future, $hidden] as $article) {
            $this->getJson('/api/v1/articles/'.$article->slug)->assertNotFound();
        }
    }

    public function test_admin_can_create_update_and_change_slug_without_losing_previous_slug(): void
    {
        $admin = $this->signInAsAdmin();
        $category = $this->createArticleCategory();
        $response = $this->postJson('/api/v1/admin/articles', [
            'article_category_id' => $category->id, 'title' => 'Created', 'slug' => 'created-article', 'content' => '<p>text</p>',
        ])->assertCreated()->assertJsonPath('data.author_id', $admin->id);
        $id = $response->json('data.id');
        $this->patchJson('/api/v1/admin/articles/'.$id, ['slug' => 'renamed-article'])
            ->assertOk()->assertJsonPath('data.previous_slugs.0', 'created-article');
        $this->getJson('/api/v1/articles/created-article')->assertNotFound();
    }

    public function test_slug_history_prevents_reuse_and_category_delete_preserves_article(): void
    {
        $this->signInAsAdmin();
        $category = $this->createArticleCategory();
        $article = $this->createArticle($category, ['slug' => 'original-slug']);
        $this->patchJson('/api/v1/admin/articles/'.$article->id, ['slug' => 'new-slug'])->assertOk();
        $this->postJson('/api/v1/admin/articles', ['article_category_id' => $category->id, 'title' => 'Other', 'slug' => 'original-slug', 'content' => '<p>x</p>'])->assertUnprocessable();
        $this->deleteJson('/api/v1/admin/article-categories/'.$category->id)->assertStatus(409);
        $this->assertDatabaseHas('articles', ['id' => $article->id]);
    }

    public function test_admin_category_crud_requires_admin_and_rejects_duplicate_slug(): void
    {
        $this->getJson('/api/v1/admin/article-categories')->assertUnauthorized();
        $this->signInAsAdmin();
        $category = $this->createArticleCategory(['slug' => 'existing-category']);
        $this->postJson('/api/v1/admin/article-categories', ['name' => 'Duplicate', 'slug' => 'existing-category'])->assertUnprocessable();
        $this->patchJson('/api/v1/admin/article-categories/'.$category->id, ['sort_order' => 3])->assertOk()->assertJsonPath('data.sort_order', 3);
    }

    public function test_selected_hotels_keep_manual_order_and_filter_publicly_without_is_hunt_rules(): void
    {
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $city = $this->createCity();
        $special = $this->createHotel($city, ['is_hunt' => true]);
        $normal = $this->createHotel($city, ['is_hunt' => false]);
        $hidden = $this->createHotel($city, ['is_active' => false]);
        $this->putJson('/api/v1/admin/articles/'.$article->id.'/hotels', ['hotel_ids' => [$special->id, $hidden->id, $normal->id]])
            ->assertOk()->assertJsonPath('data.hotels.0.id', $special->id)->assertJsonPath('data.hotels.1.id', $hidden->id);
        $this->getJson('/api/v1/articles/'.$article->slug)->assertOk()->assertJsonCount(2, 'data.hotels')
            ->assertJsonPath('data.hotels.0.id', $special->id)->assertJsonPath('data.hotels.1.id', $normal->id);
        $this->putJson('/api/v1/admin/articles/'.$article->id.'/hotels', ['hotel_ids' => [$special->id, $special->id]])->assertUnprocessable();
    }

    public function test_selected_landings_are_manual_ordered_and_public_response_filters_unavailable_entries(): void
    {
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $category = LandingCategory::query()->create(['name' => 'Travel', 'slug' => 'travel']);
        $first = Landing::query()->create(['landing_category_id' => $category->id, 'title' => 'First', 'slug' => 'landing-first', 'content' => '<p>x</p>', 'published_at' => now()->subMinute()]);
        $hidden = Landing::query()->create(['landing_category_id' => $category->id, 'title' => 'Hidden', 'slug' => 'landing-hidden', 'content' => '<p>x</p>', 'is_active' => false, 'published_at' => now()->subMinute()]);
        $this->putJson('/api/v1/admin/articles/'.$article->id.'/landings', ['landing_ids' => [$hidden->id, $first->id]])->assertOk()
            ->assertJsonPath('data.landings.0.id', $hidden->id);
        $this->getJson('/api/v1/articles/'.$article->slug)->assertOk()->assertJsonCount(1, 'data.landings')
            ->assertJsonPath('data.landings.0.id', $first->id);
    }

    public function test_article_faq_uses_shared_scope_and_public_order(): void
    {
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $bank = FaqBankItem::query()->create(['scope' => FaqScope::Article, 'question' => 'Parent Q', 'answer' => 'Parent A', 'sort_order' => 1]);
        app(FaqService::class)->replaceBankItems(FaqScope::Article, (int) $article->id, [(int) $bank->id]);
        CustomFaq::query()->create(['owner_type' => 'article', 'owner_id' => $article->id, 'question' => 'Custom Q', 'answer' => 'Custom A']);
        $this->getJson('/api/v1/articles/'.$article->slug)->assertOk()->assertJsonPath('data.faqs.0.question', 'Parent Q')
            ->assertJsonPath('data.faqs.1.question', 'Custom Q');
        $this->getJson('/api/v1/admin/faqs/article/'.$article->id)->assertOk();
    }

    public function test_article_featured_image_validates_real_bytes_and_supports_replace_and_delete(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $url = '/api/v1/admin/articles/'.$article->id.'/featured-image';
        $this->post($url, ['file' => UploadedFile::fake()->createWithContent('wrong.png', 'not-an-image')], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->post($url, ['file' => UploadedFile::fake()->image('first.png')], ['Accept' => 'application/json'])->assertCreated();
        $this->post($url, ['file' => UploadedFile::fake()->image('second.png')], ['Accept' => 'application/json'])->assertCreated();
        $this->assertSame(1, $article->fresh()->getMedia('featured_image')->count());
        $this->deleteJson($url)->assertOk();
        $this->assertSame(0, $article->fresh()->getMedia('featured_image')->count());
    }

    public function test_inline_media_is_owned_by_article_and_gif_upload_is_supported(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $article = $this->createArticle($this->createArticleCategory());
        $other = $this->createArticle($this->createArticleCategory());
        $gif = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        $response = $this->post('/api/v1/admin/articles/'.$article->id.'/content-media', ['file' => UploadedFile::fake()->createWithContent('pixel.gif', $gif)], ['Accept' => 'application/json']);
        $response->assertCreated();
        $mediaId = $response->json('data.id');
        $ownUrl = $article->fresh()->getMedia('content')->firstOrFail()->getUrl();
        $this->post('/api/v1/admin/articles/'.$other->id.'/content-media', ['file' => UploadedFile::fake()->image('other.png')], ['Accept' => 'application/json'])->assertCreated();
        $otherUrl = $other->fresh()->getMedia('content')->firstOrFail()->getUrl();
        $this->patchJson('/api/v1/admin/articles/'.$article->id, [
            'content' => '<p>text</p><img src="'.$ownUrl.'"><img src="'.$otherUrl.'"><img src="https://example.test/external.png">',
        ])->assertOk();
        $publicContent = $this->getJson('/api/v1/articles/'.$article->slug)->assertOk()->json('data.content');
        $this->assertStringContainsString($ownUrl, $publicContent);
        $this->assertStringNotContainsString($otherUrl, $publicContent);
        $this->assertStringNotContainsString('example.test', $publicContent);
        $this->deleteJson('/api/v1/admin/articles/'.$other->id.'/content-media/'.$mediaId)->assertNotFound();
        $this->deleteJson('/api/v1/admin/articles/'.$article->id.'/content-media/'.$mediaId)->assertOk();
    }

    public function test_featured_homepage_scope_only_returns_publishable_articles_in_manual_order(): void
    {
        $category = $this->createArticleCategory();
        $later = $this->createArticle($category, ['is_featured_homepage' => true, 'homepage_sort_order' => 2]);
        $first = $this->createArticle($category, ['is_featured_homepage' => true, 'homepage_sort_order' => 1]);
        $this->createArticle($category, ['slug' => 'hidden-featured', 'is_featured_homepage' => true, 'is_active' => false]);
        $this->assertSame([$first->id, $later->id], Article::query()->featuredForHomepage()->pluck('id')->all());
    }
}
