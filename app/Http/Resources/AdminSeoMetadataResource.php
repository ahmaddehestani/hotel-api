<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminSeoMetadataResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $override = $this->resource['override'];
        return [
            'override' => $override ? [
                'meta_title' => $override->meta_title, 'meta_description' => $override->meta_description,
                'canonical_url' => $override->canonical_url, 'is_indexable' => $override->is_indexable,
                'is_followable' => $override->is_followable, 'og_title' => $override->og_title,
                'og_description' => $override->og_description, 'og_image_id' => $override->og_image_id,
            ] : null,
            'resolved' => $this->resource['resolved'],
        ];
    }
}
