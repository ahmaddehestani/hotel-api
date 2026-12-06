<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'site_name' => $this->site_name, 'phone' => $this->phone, 'email' => $this->email,
            'address' => $this->address, 'working_hours' => $this->working_hours,
            'social_links' => $this->social_links, 'footer_text' => $this->footer_text,
            'copyright' => $this->copyright, 'frontend_url' => $this->frontend_url,
            'logo' => $this->exists ? ($this->getFirstMedia('logo')?->getUrl()) : null,
            'favicon' => $this->exists ? ($this->getFirstMedia('favicon')?->getUrl()) : null,
        ];
    }
}
