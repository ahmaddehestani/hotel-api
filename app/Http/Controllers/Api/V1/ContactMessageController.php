<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends ApiBaseController
{
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        ContactMessage::query()->create($request->validated());

        return $this->successResponse([], 'پیام با موفقیت دریافت شد.', 201);
    }
}
