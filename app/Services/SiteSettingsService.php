<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SiteSettingsService
{
    private const CACHE_KEY = 'phase16.site-settings';

    public function read(): SiteSetting
    {
        // Read directly to avoid stale cache repopulation racing with a write.
        return SiteSetting::query()->with('media')->find(1) ?? new SiteSetting();
    }

    public function update(array $values): SiteSetting
    {
        $setting = DB::transaction(function () use ($values): SiteSetting {
            DB::table('site_settings')->insertOrIgnore(['id' => 1]);
            $setting = SiteSetting::query()->lockForUpdate()->findOrFail(1);
            $setting->fill($values)->save();
            return $setting;
        });
        $this->forget();
        return $setting->load('media');
    }

    public function owner(): SiteSetting
    {
        DB::table('site_settings')->insertOrIgnore(['id' => 1]);
        return SiteSetting::query()->findOrFail(1);
    }

    public function forget(): void { Cache::forget(self::CACHE_KEY); }
}
