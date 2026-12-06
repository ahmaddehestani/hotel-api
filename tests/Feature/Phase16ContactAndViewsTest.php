<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Support\DomainApiTestCase;

class Phase16ContactAndViewsTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if ($this->usesMariaDbTestDatabase()) {
            return;
        }

        (require database_path('migrations/2026_12_06_000011_create_contact_messages_and_article_daily_views.php'))->up();
        (require database_path('migrations/2026_12_06_000012_create_site_settings_table.php'))->up();
    }

    public function test_contact_submission_hides_personal_data_and_is_validated(): void
    {
        $this->postJson('/api/v1/contact-messages', [])->assertUnprocessable();
        $response = $this->postJson('/api/v1/contact-messages', [
            'name' => 'Visitor', 'mobile' => '1234567890', 'subject' => 'Question', 'body' => 'Hello',
        ])->assertCreated();
        $response->assertJsonMissing(['mobile' => '1234567890'])->assertJsonPath('data', []);
        $this->assertDatabaseHas('contact_messages', ['subject' => 'Question']);
    }

    public function test_administration_requires_admin_and_controls_read_status(): void
    {
        $this->getJson('/api/v1/admin/contact-messages')->assertUnauthorized();
        $user = User::query()->create(['name' => 'Viewer', 'email' => 'viewer16@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum');
        $this->getJson('/api/v1/admin/contact-messages')->assertForbidden();
        $this->signInAsAdmin();
        $message = \App\Models\ContactMessage::query()->create(['name' => 'Visitor', 'mobile' => '1234567890', 'subject' => 'Hello', 'body' => 'Hello']);
        $this->patchJson('/api/v1/admin/contact-messages/'.$message->id, ['is_read' => true])->assertOk()->assertJsonPath('data.subject', 'Hello');
        $this->assertNotNull($message->fresh()->read_at);
        $this->deleteJson('/api/v1/admin/contact-messages/'.$message->id)->assertOk();
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_views_are_explicit_and_unpublished_articles_are_rejected(): void
    {
        $category = $this->createArticleCategory();
        $article = $this->createArticle($category);
        $draft = $this->createArticle($category, ['slug' => 'draft-views', 'published_at' => null]);
        $this->getJson('/api/v1/articles/'.$article->slug)->assertOk();
        $this->assertDatabaseMissing('article_daily_views', ['article_id' => $article->id]);
        $this->postJson('/api/v1/articles/'.$draft->slug.'/views')->assertNotFound();
        $this->postJson('/api/v1/articles/'.$article->slug.'/views')->assertCreated();
        $this->postJson('/api/v1/articles/'.$article->slug.'/views')->assertCreated();
        $this->assertDatabaseHas('article_daily_views', ['article_id' => $article->id, 'views' => 2]);
        $this->signInAsAdmin();
        $this->getJson('/api/v1/admin/articles/'.$article->id.'/views?group_by=month')->assertOk()->assertJsonPath('data.total_views', 2);
    }
    public function test_settings_are_publicly_readable_and_sensitive_fields_cannot_be_updated(): void
    {
        $this->getJson('/api/v1/site-settings')->assertOk()->assertJsonPath('data.site_name', null);
        $this->getJson('/api/v1/admin/site-settings')->assertUnauthorized();
        $this->signInAsAdmin();
        $this->patchJson('/api/v1/admin/site-settings', ['secret' => 'no'])->assertUnprocessable();
        $this->patchJson('/api/v1/admin/site-settings', ['frontend_url' => 'javascript:alert(1)'])->assertUnprocessable();
        $this->patchJson('/api/v1/admin/site-settings', ['site_name' => 'Hotel', 'frontend_url' => 'https://example.test'])->assertOk();
        $this->getJson('/api/v1/site-settings')->assertOk()->assertJsonPath('data.site_name', 'Hotel');
    }

    public function test_settings_image_is_replaced_and_deleted(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->signInAsAdmin();
        $url = '/api/v1/admin/site-settings/logo';
        $this->postJson($url, ['file' => \Illuminate\Http\UploadedFile::fake()->image('logo.jpg')])->assertCreated();
        $this->getJson('/api/v1/site-settings')->assertOk()->assertJsonPath('data.site_name', null);
        $this->postJson($url, ['file' => \Illuminate\Http\UploadedFile::fake()->createWithContent('fake.png', 'invalid')])->assertUnprocessable();
        $this->deleteJson($url)->assertOk();
        $this->getJson('/api/v1/site-settings')->assertOk()->assertJsonPath('data.logo', null);
    }
    public function test_contact_list_filters_and_admin_cannot_overwrite_message_content(): void
    {
        $this->signInAsAdmin();
        $first = \App\Models\ContactMessage::query()->create(['name' => 'A', 'mobile' => '1234567890', 'subject' => 'Original', 'body' => 'Message']);
        $second = \App\Models\ContactMessage::query()->create(['name' => 'B', 'mobile' => '1234567891', 'subject' => 'Other', 'body' => 'Message']);
        $this->patchJson('/api/v1/admin/contact-messages/'.$first->id, ['is_read' => true, 'subject' => 'Changed'])->assertOk();
        $this->assertSame('Original', $first->fresh()->subject);
        $this->getJson('/api/v1/admin/contact-messages?is_read=1&per_page=1')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $first->id);
        $this->getJson('/api/v1/admin/contact-messages?is_read=0')->assertOk()->assertJsonPath('data.0.id', $second->id);
        $this->getJson('/api/v1/admin/contact-messages/'.$first->id)->assertOk()->assertJsonPath('data.subject', 'Original');
    }

    public function test_view_statistics_separate_total_and_date_filtered_period(): void
    {
        $article = $this->createArticle($this->createArticleCategory());
        \App\Models\ArticleDailyView::query()->insert([
            ['article_id' => $article->id, 'date' => '2025-01-03', 'views' => 2],
            ['article_id' => $article->id, 'date' => '2025-02-04', 'views' => 3],
            ['article_id' => $article->id, 'date' => '2026-01-02', 'views' => 7],
        ]);
        $this->signInAsAdmin();
        $url = '/api/v1/admin/articles/'.$article->id.'/views';
        $this->getJson($url.'?from=2025-02-01&to=2025-12-31&group_by=month')->assertOk()->assertJsonPath('data.total_views', 12)->assertJsonPath('data.period_views', 3)->assertJsonPath('data.aggregated_views.0.date', '2025-02');
        $this->getJson($url.'?group_by=year')->assertOk()->assertJsonPath('data.aggregated_views.0.views', 5);
        $this->getJson($url.'?from=2026-01-02&to=2025-01-01')->assertUnprocessable();
        $this->getJson($url.'?from=2030-01-01')->assertOk()->assertJsonPath('data.period_views', 0)->assertJsonCount(0, 'data.aggregated_views');
    }
}
