<?php

namespace App\Http\Resources;

use App\Enums\ReviewStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminHotelReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'author_name' => $this->author_name,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'rating' => $this->rating,
            'body' => $this->body,
            'status' => $this->status instanceof ReviewStatus ? $this->status->value : $this->status,
            'is_approved' => $this->is_approved,
            'manager_reply' => $this->manager_reply,
            'manager_replied_at' => $this->manager_replied_at,
            'created_at' => $this->created_at,
        ];
    }
}
