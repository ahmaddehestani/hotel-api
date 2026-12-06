<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Services\HomepageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DomainApiTestCase;

class HomepageBannerSelectionTest extends DomainApiTestCase
{
    public function test_homepage_banners_require_home_placement_active_window_and_image(): void
    {
        Storage::fake('public');
        $visible = Banner::query()->create(['title' => 'Visible', 'placement' => 'homepage', 'is_active' => true]);
        $hidden = Banner::query()->create(['title' => 'Hidden', 'placement' => 'homepage', 'is_active' => false]);
        $empty = Banner::query()->create(['title' => 'No image', 'placement' => 'homepage', 'is_active' => true]);
        foreach ([$visible, $hidden] as $banner) {
            $banner->addMedia(UploadedFile::fake()->image('banner.jpg'))->toMediaCollection('banner_image', 'public');
        }
        $result = app(HomepageService::class)->banners()->collection;
        $this->assertSame([$visible->id], $result->pluck('id')->all());
    }
}
