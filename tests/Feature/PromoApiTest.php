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

    public function test_link_validation_rejects_encoded_traversal_and_credentials(): void
    {
        $this->signInAsAdmin();
        foreach (['//example.test', '/%2fexample.test', '/%2e%2e/admin', '/%252e%252e/admin', '/safe%5cadmin', 'javascript:alert(1)', 'data:text/html,hi', 'https://user:pass@example.test'] as $link) {
            $this->postJson('/api/v1/admin/banners', ['title' => 'Invalid', 'placement' => 'homepage', 'link_url' => $link])->assertUnprocessable();
        }
        foreach (['/hotels/mashhad?source=home', 'https://example.test/offer'] as $link) {
            $this->postJson('/api/v1/admin/banners', ['title' => 'Valid', 'placement' => 'homepage', 'link_url' => $link])->assertCreated();
        }
    }

    public function test_display_window_is_start_inclusive_and_end_exclusive(): void
    {
        Storage::fake('public'); $this->signInAsAdmin();
        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-03-01T10:00:00Z'));
        $id = $this->postJson('/api/v1/admin/banners', ['title' => 'Window', 'placement' => 'homepage', 'starts_at' => '2026-03-01T10:00:00Z', 'ends_at' => '2026-03-01T11:00:00Z'])->assertCreated()->json('data.id');
        $this->postJson('/api/v1/admin/banners/'.$id.'/image', ['file' => UploadedFile::fake()->image('window.jpg')])->assertCreated();
        $this->getJson('/api/v1/banners')->assertJsonCount(1, 'data');
        $this->travelTo(\Carbon\CarbonImmutable::parse('2026-03-01T11:00:00Z'));
        $this->getJson('/api/v1/banners')->assertJsonCount(0, 'data');
    }

    public function test_real_video_is_accepted_when_tools_are_available(): void
    {
        $probe = new \Symfony\Component\Process\Process(['ffprobe', '-version']);
        $encoder = new \Symfony\Component\Process\Process(['ffmpeg', '-version']);
        try { $probe->run(); $encoder->run(); } catch (\Throwable) { $this->markTestSkipped('ffmpeg and ffprobe are required.'); }
        if (! $probe->isSuccessful() || ! $encoder->isSuccessful()) $this->markTestSkipped('ffmpeg and ffprobe are required.');
        $path = tempnam(sys_get_temp_dir(), 'promo-video-');
        try {
            $process = new \Symfony\Component\Process\Process(['ffmpeg', '-v', 'error', '-f', 'lavfi', '-i', 'color=c=black:s=64x64:r=5', '-t', '1', '-c:v', 'mpeg4', '-f', 'mp4', '-y', $path]);
            $process->run();
            if (! $process->isSuccessful()) $this->markTestSkipped('The test video encoder is unavailable.');
            Storage::fake('public'); $this->signInAsAdmin();
            $group = StoryGroup::query()->create(['title' => 'Video']);
            $id = $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items', ['media_type' => 'video'])->assertCreated()->json('data.id');
            $file = new UploadedFile($path, 'clip.mp4', 'video/mp4', null, true);
            $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items/'.$id.'/media', ['file' => $file])->assertCreated();
        } finally { if (is_file($path)) unlink($path); }
    }

    public function test_story_size_bounds_and_legacy_image_limit_are_enforced(): void
    {
        Storage::fake('public'); $this->signInAsAdmin();
        $banner = $this->postJson('/api/v1/admin/banners', ['title' => 'Banner', 'placement' => 'homepage'])->assertCreated()->json('data.id');
        $tooLargeImage = UploadedFile::fake()->image('big.jpg')->size(4097);
        $this->postJson('/api/v1/admin/banners/'.$banner.'/image', ['file' => $tooLargeImage])->assertUnprocessable();
        $group = StoryGroup::query()->create(['title' => 'Video']);
        $id = $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items', ['media_type' => 'video'])->assertCreated()->json('data.id');
        $url = '/api/v1/admin/story-groups/'.$group->id.'/items/'.$id.'/media';
        $this->postJson($url, ['file' => UploadedFile::fake()->create('oversize.mp4', 51201, 'video/mp4')])->assertUnprocessable();
        $this->postJson($url, ['file' => UploadedFile::fake()->createWithContent('fake.mp4', 'not video')])->assertUnprocessable();
        $this->postJson($url, ['file' => UploadedFile::fake()->image('wrong.jpg')])->assertUnprocessable();
    }

    public function test_story_video_over_ten_mib_is_accepted_but_legacy_video_is_not(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'promo-boundary-');
        try {
            $process = new \Symfony\Component\Process\Process(['ffmpeg', '-v', 'error', '-f', 'lavfi', '-i', 'color=c=black:s=64x64:r=5', '-t', '1', '-c:v', 'mpeg4', '-f', 'mp4', '-y', $path]);
            try { $process->run(); } catch (\Throwable) { $this->markTestSkipped('ffmpeg is required.'); }
            if (! $process->isSuccessful()) $this->markTestSkipped('The test video encoder is unavailable.');
            $handle = fopen($path, 'c+b'); ftruncate($handle, 11 * 1024 * 1024); fclose($handle); clearstatcache(true, $path);
            $file = new UploadedFile($path, 'clip.mp4', 'video/mp4', null, true);
            $this->assertSame(50 * 1024 * 1024, config('media-library.max_file_size'));
            $this->assertNull(\App\Rules\ValidMediaUpload::inspect($file));
            Storage::fake('public'); $this->signInAsAdmin();
            $group = StoryGroup::query()->create(['title' => 'Video']);
            $id = $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items', ['media_type' => 'video'])->assertCreated()->json('data.id');
            $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items/'.$id.'/media', ['file' => $file])->assertCreated();
        } finally { if (is_file($path)) unlink($path); }
    }

    public function test_valid_webm_story_video_is_accepted_when_encoder_exists(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'promo-webm-');
        try {
            $process = new \Symfony\Component\Process\Process(['ffmpeg', '-v', 'error', '-f', 'lavfi', '-i', 'color=c=black:s=64x64:r=5', '-t', '1', '-c:v', 'libvpx', '-f', 'webm', '-y', $path]);
            try { $process->run(); } catch (\Throwable) { $this->markTestSkipped('ffmpeg is required.'); }
            if (! $process->isSuccessful()) $this->markTestSkipped('WebM test encoder is unavailable.');
            Storage::fake('public'); $this->signInAsAdmin();
            $group = StoryGroup::query()->create(['title' => 'Video']);
            $id = $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items', ['media_type' => 'video'])->assertCreated()->json('data.id');
            $file = new UploadedFile($path, 'clip.webm', 'video/webm', null, true);
            $this->postJson('/api/v1/admin/story-groups/'.$group->id.'/items/'.$id.'/media', ['file' => $file])->assertCreated();
        } finally { if (is_file($path)) unlink($path); }
    }

    public function test_unavailable_probe_rejects_video(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'promo-probe-');
        try {
            $process = new \Symfony\Component\Process\Process(['ffmpeg', '-v', 'error', '-f', 'lavfi', '-i', 'color=c=black:s=64x64:r=5', '-t', '1', '-c:v', 'mpeg4', '-f', 'mp4', '-y', $path]);
            try { $process->run(); } catch (\Throwable) { $this->markTestSkipped('ffmpeg is required.'); }
            if (! $process->isSuccessful()) $this->markTestSkipped('The test video encoder is unavailable.');
            config(['promo.ffprobe_binary' => '/nonexistent/ffprobe']);
            $file = new UploadedFile($path, 'clip.mp4', 'video/mp4', null, true);
            $this->assertFalse(\App\Rules\ValidStoryVideo::inspect($file));
        } finally { if (is_file($path)) unlink($path); }
    }

    public function test_storage_failure_does_not_remove_active_banner_media(): void
    {
        Storage::fake('public'); $this->signInAsAdmin();
        $id = $this->postJson('/api/v1/admin/banners', ['title' => 'Banner', 'placement' => 'homepage'])->assertCreated()->json('data.id');
        $url = '/api/v1/admin/banners/'.$id.'/image';
        $old = $this->postJson($url, ['file' => UploadedFile::fake()->image('old.jpg')])->assertCreated()->json('data.id');
        $this->mock(\Spatie\MediaLibrary\MediaCollections\Filesystem::class, function ($mock): void {
            $mock->shouldReceive('add')->andThrow(new \RuntimeException('simulated storage failure'));
            $mock->shouldReceive('removeAllFiles')->zeroOrMoreTimes();
        });
        $this->postJson($url, ['file' => UploadedFile::fake()->image('new.jpg')])->assertStatus(500);
        $this->assertDatabaseHas('media', ['id' => $old]);
        $this->getJson('/api/v1/admin/banners/'.$id)->assertOk()->assertJsonPath('data.image.id', $old);
    }

}
