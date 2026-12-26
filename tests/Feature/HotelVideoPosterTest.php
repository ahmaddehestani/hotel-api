<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\User;
use App\Services\PromoMediaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Filesystem;
use Tests\Support\DomainApiTestCase;

class HotelVideoPosterTest extends DomainApiTestCase
{
    private function posterUrl(Hotel $hotel): string
    {
        return '/api/v1/admin/hotels/'.$hotel->getKey().'/intro-video-poster';
    }

    private function videoFile(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('intro.mp4', base64_decode('AAAAIGZ0eXBpc29tAAACAGlzb21pc28yYXZjMW1wNDEAAAMUbW9vdgAAAGxtdmhkAAAAAAAAAAAAAAAAAAAD6AAAAGQAAQAAAQAAAAAAAAAAAAAAAAEAAAAAAAAAAAAAAAAAAAABAAAAAAAAAAAAAAAAAABAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAgAAAj90cmFrAAAAXHRraGQAAAADAAAAAAAAAAAAAAABAAAAAAAAAGQAAAAAAAAAAAAAAAAAAAAAAAEAAAAAAAAAAAAAAAAAAAABAAAAAAAAAAAAAAAAAABAAAAAABAAAAAQAAAAAAAkZWR0cwAAABxlbHN0AAAAAAAAAAEAAABkAAAAAAABAAAAAAG3bWRpYQAAACBtZGhkAAAAAAAAAAAAAAAAAAAoAAAABABVxAAAAAAALWhkbHIAAAAAAAAAAHZpZGUAAAAAAAAAAAAAAABWaWRlb0hhbmRsZXIAAAABYm1pbmYAAAAUdm1oZAAAAAEAAAAAAAAAAAAAACRkaW5mAAAAHGRyZWYAAAAAAAAAAQAAAAx1cmwgAAAAAQAAASJzdGJsAAAAvnN0c2QAAAAAAAAAAQAAAK5hdmMxAAAAAAAAAAEAAAAAAAAAAAAAAAAAAAAAABAAEABIAAAASAAAAAAAAAABFUxhdmM2MS4xOS4xMDEgbGlieDI2NAAAAAAAAAAAAAAAGP//AAAANGF2Y0MBZAAK/+EAF2dkAAqs2V7ARAAAAwAEAAADAFA8SJZYAQAGaOvjyyLA/fj4AAAAABBwYXNwAAAAAQAAAAEAAAAUYnRydAAAAAAAAN2QAAAAAAAAABhzdHRzAAAAAAAAAAEAAAABAAAEAAAAABxzdHNjAAAAAAAAAAEAAAABAAAAAQAAAAEAAAAUc3RzegAAAAAAAALFAAAAAQAAABRzdGNvAAAAAAAAAAEAAANEAAAAYXVkdGEAAABZbWV0YQAAAAAAAAAhaGRscgAAAAAAAAAAbWRpcmFwcGwAAAAAAAAAAAAAAAAsaWxzdAAAACSpdG9vAAAAHGRhdGEAAAABAAAAAExhdmY2MS43LjEwMwAAAAhmcmVlAAACzW1kYXQAAAKuBgX//6rcRem95tlIt5Ys2CDZI+7veDI2NCAtIGNvcmUgMTY0IHIzMTA4IDMxZTE5ZjkgLSBILjI2NC9NUEVHLTQgQVZDIGNvZGVjIC0gQ29weWxlZnQgMjAwMy0yMDIzIC0gaHR0cDovL3d3dy52aWRlb2xhbi5vcmcveDI2NC5odG1sIC0gb3B0aW9uczogY2FiYWM9MSByZWY9MyBkZWJsb2NrPTE6MDowIGFuYWx5c2U9MHgzOjB4MTEzIG1lPWhleCBzdWJtZT03IHBzeT0xIHBzeV9yZD0xLjAwOjAuMDAgbWl4ZWRfcmVmPTEgbWVfcmFuZ2U9MTYgY2hyb21hX21lPTEgdHJlbGxpcz0xIDh4OGRjdD0xIGNxbT0wIGRlYWR6b25lPTIxLDExIGZhc3RfcHNraXA9MSBjaHJvbWFfcXBfb2Zmc2V0PS0yIHRocmVhZHM9MSBsb29rYWhlYWRfdGhyZWFkcz0xIHNsaWNlZF90aHJlYWRzPTAgbnI9MCBkZWNpbWF0ZT0xIGludGVybGFjZWQ9MCBibHVyYXlfY29tcGF0PTAgY29uc3RyYWluZWRfaW50cmE9MCBiZnJhbWVzPTMgYl9weXJhbWlkPTIgYl9hZGFwdD0xIGJfYmlhcz0wIGRpcmVjdD0xIHdlaWdodGI9MSBvcGVuX2dvcD0wIHdlaWdodHA9MiBrZXlpbnQ9MjUwIGtleWludF9taW49MTAgc2NlbmVjdXQ9NDAgaW50cmFfcmVmcmVzaD0wIHJjX2xvb2thaGVhZD00MCByYz1jcmYgbWJ0cmVlPTEgY3JmPTIzLjAgcWNvbXA9MC42MCBxcG1pbj0wIHFwbWF4PTY5IHFwc3RlcD00IGlwX3JhdGlvPTEuNDAgYXE9MToxLjAwAIAAAAAPZYiEADf//vbw/gU2VgTB'));
    }

    private function videoUrl(Hotel $hotel): string
    {
        return '/api/v1/admin/hotels/'.$hotel->getKey().'/intro-video';
    }

    private function uploadVideo(Hotel $hotel)
    {
        return $this->post($this->videoUrl($hotel), ['file' => $this->videoFile()], ['Accept' => 'application/json']);
    }

    private function upload(Hotel $hotel, UploadedFile $file)
    {
        return $this->post($this->posterUrl($hotel), ['file' => $file], ['Accept' => 'application/json']);
    }

    public function test_admin_can_upload_replace_and_delete_poster_and_details_return_the_media_resource(): void
    {
        Storage::fake('public');
        $hotel = $this->createHotel($this->createCity());

        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonStructure(['data' => ['intro_video_poster', 'intro_video', 'featured_image']])
            ->assertJsonPath('data.intro_video_poster', null);
        $this->signInAsAdmin();
        $adminUrl = '/api/v1/admin/hotels/'.$hotel->getKey();
        $this->getJson($adminUrl)->assertOk()->assertJsonPath('data.intro_video_poster', null);

        $this->upload($hotel, UploadedFile::fake()->image('orphan.jpg'))->assertUnprocessable()->assertJsonValidationErrors('file');
        $video = $this->uploadVideo($hotel)->assertCreated()->json('data.id');
        $videoPath = $hotel->introVideoMedia()->firstOrFail()->getPathRelativeToRoot();

        $first = $this->upload($hotel, UploadedFile::fake()->image('poster.jpg', 32, 32))
            ->assertCreated()->assertJsonPath('data.mime_type', 'image/jpeg')
            ->assertJsonStructure(['data' => ['id', 'name', 'mime_type', 'size', 'url'], 'message'])->json('data');
        $oldPath = $hotel->introVideoPosterMedia()->firstOrFail()->getPathRelativeToRoot();
        Storage::disk('public')->assertExists($oldPath);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()->assertJsonPath('data.intro_video_poster.url', $first['url']);
        $this->getJson($adminUrl)->assertOk()->assertJsonPath('data.intro_video_poster.id', $first['id']);
        $this->getJson('/api/v1/admin/hotels')->assertOk()->assertJsonPath('data.0.intro_video_poster.id', $first['id']);
        $this->patchJson($adminUrl, ['name' => 'Renamed hotel'])->assertOk()
            ->assertJsonPath('data.intro_video_poster.id', $first['id']);

        $second = $this->upload($hotel, UploadedFile::fake()->image('replacement.png', 32, 32))
            ->assertCreated()->assertJsonPath('data.mime_type', 'image/png')->json('data');
        $this->assertNotSame($first['id'], $second['id']);
        $this->assertDatabaseMissing('media', ['id' => $first['id']]);
        $this->assertSame(1, $hotel->media()->where('collection_name', 'intro_video_poster')->count());
        Storage::disk('public')->assertMissing($oldPath);
        $newPath = $hotel->introVideoPosterMedia()->firstOrFail()->getPathRelativeToRoot();
        Storage::disk('public')->assertExists($newPath);

        $this->deleteJson($this->posterUrl($hotel))->assertOk()->assertJsonPath('data', []);
        $this->assertDatabaseMissing('media', ['id' => $second['id']]);
        Storage::disk('public')->assertMissing($newPath);
        $this->getJson($adminUrl)->assertOk()->assertJsonPath('data.intro_video_poster', null);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()->assertJsonPath('data.intro_video_poster', null);
        $this->deleteJson($this->posterUrl($hotel))->assertOk();
        $this->assertDatabaseHas('media', ['id' => $video, 'collection_name' => 'intro_video']);
        Storage::disk('public')->assertExists($videoPath);
    }

    public function test_invalid_oversized_and_storage_failed_uploads_preserve_the_old_poster(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $this->uploadVideo($hotel)->assertCreated();
        $old = $this->upload($hotel, UploadedFile::fake()->image('old.jpg'))->assertCreated()->json('data.id');
        $oldPath = $hotel->introVideoPosterMedia()->firstOrFail()->getPathRelativeToRoot();

        foreach ([
            UploadedFile::fake()->createWithContent('fake.png', 'not an image'),
            UploadedFile::fake()->image('wrong.png')->size(4097),
            UploadedFile::fake()->create('video.mp4', 100, 'video/mp4'),
            UploadedFile::fake()->createWithContent('unsupported.gif', base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7')),
        ] as $invalid) {
            $this->upload($hotel, $invalid)->assertUnprocessable()->assertJsonValidationErrors('file');
        }

        $this->mock(Filesystem::class, function ($mock): void {
            $mock->shouldReceive('add')->andThrow(new \RuntimeException('simulated poster storage failure'));
            $mock->shouldReceive('removeAllFiles')->zeroOrMoreTimes();
        });
        $this->upload($hotel, UploadedFile::fake()->image('new.png'))->assertStatus(500);

        $this->assertDatabaseHas('media', ['id' => $old, 'collection_name' => 'intro_video_poster']);
        $this->assertSame(1, $hotel->media()->where('collection_name', 'intro_video_poster')->count());
        Storage::disk('public')->assertExists($oldPath);
        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey())->assertOk()->assertJsonPath('data.intro_video_poster.id', $old);
    }

    public function test_video_replacement_and_deletion_remove_only_its_poster(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $other = $this->createHotel($city);
        $video = $this->uploadVideo($hotel)->assertCreated()->json('data.id');
        $otherVideo = $this->uploadVideo($other)->assertCreated()->json('data.id');
        $poster = $this->upload($hotel, UploadedFile::fake()->image('poster.jpg'))->assertCreated()->json('data.id');
        $otherPoster = $this->upload($other, UploadedFile::fake()->image('other.jpg'))->assertCreated()->json('data.id');
        $featured = $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/featured-image', [
            'file' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertCreated()->json('data.id');
        $oldVideoPath = $hotel->introVideoMedia()->firstOrFail()->getPathRelativeToRoot();
        $oldPosterPath = $hotel->introVideoPosterMedia()->firstOrFail()->getPathRelativeToRoot();

        $replacement = $this->uploadVideo($hotel)->assertCreated()->json('data.id');
        $this->assertDatabaseMissing('media', ['id' => $video]);
        $this->assertDatabaseMissing('media', ['id' => $poster]);
        Storage::disk('public')->assertMissing($oldVideoPath);
        Storage::disk('public')->assertMissing($oldPosterPath);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonPath('data.intro_video.id', $replacement)
            ->assertJsonPath('data.intro_video_poster', null);

        $newPoster = $this->upload($hotel, UploadedFile::fake()->image('new.jpg'))->assertCreated()->json('data.id');
        $newVideoPath = $hotel->introVideoMedia()->firstOrFail()->getPathRelativeToRoot();
        $newPosterPath = $hotel->introVideoPosterMedia()->firstOrFail()->getPathRelativeToRoot();
        $this->deleteJson($this->videoUrl($hotel))->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $replacement]);
        $this->assertDatabaseMissing('media', ['id' => $newPoster]);
        Storage::disk('public')->assertMissing($newVideoPath);
        Storage::disk('public')->assertMissing($newPosterPath);
        foreach ([$featured, $otherVideo, $otherPoster] as $id) {
            $this->assertDatabaseHas('media', ['id' => $id]);
        }
        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey())->assertOk()
            ->assertJsonPath('data.intro_video', null)
            ->assertJsonPath('data.intro_video_poster', null);
    }

    public function test_failed_video_replacement_preserves_video_and_poster(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $video = $this->uploadVideo($hotel)->assertCreated()->json('data.id');
        $poster = $this->upload($hotel, UploadedFile::fake()->image('poster.jpg'))->assertCreated()->json('data.id');
        $videoPath = $hotel->introVideoMedia()->firstOrFail()->getPathRelativeToRoot();
        $posterPath = $hotel->introVideoPosterMedia()->firstOrFail()->getPathRelativeToRoot();

        $this->post($this->videoUrl($hotel), ['file' => UploadedFile::fake()->createWithContent('bad.mp4', 'not video')], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->mock(Filesystem::class, function ($mock): void {
            $mock->shouldReceive('add')->andThrow(new \RuntimeException('simulated video storage failure'));
            $mock->shouldReceive('removeAllFiles')->zeroOrMoreTimes();
        });
        $this->uploadVideo($hotel)->assertStatus(500);
        $this->assertSame(2, $hotel->introMedia()->count());
        Storage::disk('public')->assertExists($videoPath);
        Storage::disk('public')->assertExists($posterPath);
        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey())->assertOk()
            ->assertJsonPath('data.intro_video.id', $video)
            ->assertJsonPath('data.intro_video_poster.id', $poster);
    }

    public function test_legacy_orphan_is_hidden_and_removed_when_video_is_uploaded(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $orphan = $hotel->addMedia(UploadedFile::fake()->image('orphan.jpg'))->toMediaCollection('intro_video_poster', 'public');
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()->assertJsonPath('data.intro_video_poster', null);
        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey())->assertOk()->assertJsonPath('data.intro_video_poster', null);
        $this->upload($hotel, UploadedFile::fake()->image('rejected.jpg'))->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->uploadVideo($hotel)->assertCreated();
        $this->assertDatabaseMissing('media', ['id' => $orphan->id]);
    }

    public function test_poster_upload_rechecks_video_on_locked_owner_even_if_model_was_loaded_before_delete(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $this->uploadVideo($hotel)->assertCreated();
        $stale = $hotel->fresh()->load('introMedia');
        $this->deleteJson($this->videoUrl($hotel))->assertOk();

        try {
            app(PromoMediaService::class)->replaceHotelIntroPoster($stale, UploadedFile::fake()->image('poster.jpg'));
            $this->fail('A stale model must not allow an orphan poster.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('file', $exception->errors());
        }
        $this->assertSame(0, $hotel->introMedia()->count());
    }

    public function test_intro_media_mutations_share_the_same_mysql_owner_lock(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Requires the isolated MySQL/MariaDB test database and two connections.');
        }

        Storage::fake('public');
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
        $video = $this->uploadVideo($hotel)->assertCreated()->json('data.id');
        $poster = $this->upload($hotel, UploadedFile::fake()->image('poster.jpg'))->assertCreated()->json('data.id');
        $service = app(PromoMediaService::class);
        $default = DB::connection();
        config(['database.connections.intro_lock_test' => $default->getConfig()]);
        $other = DB::connection('intro_lock_test');
        $timeout = (int) $default->selectOne('SELECT @@SESSION.innodb_lock_wait_timeout AS timeout')->timeout;

        try {
            $other->beginTransaction();
            $other->table('hotels')->where('id', $hotel->getKey())->lockForUpdate()->first();
            $default->statement('SET SESSION innodb_lock_wait_timeout = 1');

            foreach ([
                fn () => $service->replaceHotelIntroVideo($hotel, $this->videoFile()),
                fn () => $service->replaceHotelIntroPoster($hotel, UploadedFile::fake()->image('replacement.jpg')),
                fn () => $service->deleteHotelIntroVideo($hotel),
                fn () => $service->delete($hotel, 'intro_video_poster'),
            ] as $mutation) {
                try {
                    $mutation();
                    $this->fail('The second connection must wait for the owner lock.');
                } catch (QueryException $exception) {
                    $this->assertSame(1205, (int) $exception->errorInfo[1]);
                }
            }
        } finally {
            if ($other->transactionLevel() > 0) {
                $other->rollBack();
            }
            DB::purge('intro_lock_test');
            $default->statement('SET SESSION innodb_lock_wait_timeout = '.$timeout);
        }

        $this->assertDatabaseHas('media', ['id' => $video]);
        $this->assertDatabaseHas('media', ['id' => $poster]);
        $this->deleteJson($this->videoUrl($hotel))->assertOk();
        $this->assertSame(0, $hotel->introMedia()->count());
    }

    public function test_poster_management_requires_admin_and_existing_hotel(): void
    {
        Storage::fake('public');
        $hotel = $this->createHotel($this->createCity());
        $url = $this->posterUrl($hotel);
        $this->postJson($url, [])->assertUnauthorized();
        $this->deleteJson($url)->assertUnauthorized();

        $user = User::query()->create(['name' => 'Non-admin', 'email' => 'non-admin@example.test', 'password' => 'test-only-password']);
        $this->actingAs($user, 'sanctum');
        $this->postJson($url, [])->assertForbidden();
        $this->deleteJson($url)->assertForbidden();

        $this->signInAsAdmin();
        $this->postJson('/api/v1/admin/hotels/999999999/intro-video-poster', [
            'file' => UploadedFile::fake()->image('poster.jpg'),
        ])->assertNotFound();
        $this->deleteJson('/api/v1/admin/hotels/999999999/intro-video-poster')->assertNotFound();
    }
}
