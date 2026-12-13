<?php

namespace Tests\Feature;

use App\Models\Amenity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DomainApiTestCase;

class AmenityImageTest extends DomainApiTestCase
{
    public function test_admin_can_replace_and_delete_image_visible_on_public_amenity(): void
    {
        Storage::fake('public');
        $amenity = $this->createAmenity($this->createAmenityCategory());
        $url = '/api/v1/admin/amenities/'.$amenity->id.'/image';
        $this->postJson($url, [])->assertUnauthorized();
        $this->signInAsAdmin();
        $this->getJson('/api/v1/amenities')->assertOk()->assertJsonPath('data.0.image_url', null);
        $old = $this->postJson($url, ['file' => UploadedFile::fake()->image('first.jpg')])->assertCreated()->json('data.id');
        $this->postJson($url, ['file' => UploadedFile::fake()->createWithContent('fake.png', 'invalid')])->assertUnprocessable();
        $this->assertDatabaseHas('media', ['id' => $old]);
        $new = $this->postJson($url, ['file' => UploadedFile::fake()->image('second.png')])->assertCreated()->json('data.id');
        $this->assertDatabaseMissing('media', ['id' => $old]);
        $this->assertDatabaseHas('media', ['id' => $new]);
        $this->getJson('/api/v1/amenities')->assertOk()->assertJsonPath('data.0.id', $amenity->id)->assertJsonMissingPath('data.0.image_url.invalid');
        $this->deleteJson($url)->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $new]);
    }
}
