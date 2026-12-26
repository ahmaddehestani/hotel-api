<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Filesystem;
use Tests\Support\DomainApiTestCase;

class HotelVideoPosterTest extends DomainApiTestCase
{
    private function posterUrl(Hotel $hotel): string
    {
        return '/api/v1/admin/hotels/'.$hotel->getKey().'/intro-video-poster';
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
    }

    public function test_invalid_oversized_and_storage_failed_uploads_preserve_the_old_poster(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $hotel = $this->createHotel($this->createCity());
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

    public function test_poster_and_video_and_featured_image_are_independent_and_owner_scoped(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $other = $this->createHotel($city);
        $poster = $this->upload($hotel, UploadedFile::fake()->image('poster.jpg'))->assertCreated()->json('data.id');
        $otherPoster = $this->upload($other, UploadedFile::fake()->image('other.jpg'))->assertCreated()->json('data.id');
        $featured = $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/featured-image', [
            'file' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertCreated()->json('data.id');

        // Seed the media collection through Spatie, without relying on a video encoder.
        // This exercises the same singleFile collection used by the video upload endpoint.
        $video = $hotel->addMedia(UploadedFile::fake()->createWithContent('first.mp4', 'video fixture'))
            ->toMediaCollection('intro_video', 'public');
        $replacement = $hotel->fresh()->addMedia(UploadedFile::fake()->createWithContent('second.mp4', 'replacement fixture'))
            ->toMediaCollection('intro_video', 'public');
        $this->assertDatabaseMissing('media', ['id' => $video->id]);
        $this->assertDatabaseHas('media', ['id' => $poster]);
        $videoUrl = '/api/v1/admin/hotels/'.$hotel->getKey().'/intro-video';
        $this->deleteJson($videoUrl)->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $replacement->id]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()->assertJsonPath('data.intro_video_poster.id', $poster);

        $remainingVideo = $hotel->fresh()->addMedia(UploadedFile::fake()->createWithContent('third.mp4', 'video fixture'))
            ->toMediaCollection('intro_video', 'public');
        $this->deleteJson($this->posterUrl($hotel))->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $poster]);
        $this->assertDatabaseHas('media', ['id' => $remainingVideo->id, 'collection_name' => 'intro_video']);
        $this->assertDatabaseHas('media', ['id' => $featured, 'collection_name' => 'featured_image']);
        $this->assertDatabaseHas('media', ['id' => $otherPoster, 'model_id' => $other->getKey()]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonPath('data.intro_video.id', $remainingVideo->id)
            ->assertJsonPath('data.featured_image.id', $featured)
            ->assertJsonPath('data.intro_video_poster', null);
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
