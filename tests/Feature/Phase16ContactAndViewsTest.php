<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Support\DomainApiTestCase;

class Phase16ContactAndViewsTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        (require database_path('migrations/2026_12_06_000011_create_contact_messages_and_article_daily_views.php'))->up();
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
}
