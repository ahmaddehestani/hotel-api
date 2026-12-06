<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\UpdateContactMessageRequest;
use App\Http\Resources\AdminContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactMessageController extends ApiBaseController
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate(['is_read' => ['sometimes', 'boolean'], 'per_page' => ['sometimes', 'integer', 'between:1,100']]);
        $query = ContactMessage::query()->orderByDesc('id');
        if (array_key_exists('is_read', $filters)) {
            $filters['is_read'] ? $query->whereNotNull('read_at') : $query->whereNull('read_at');
        }
        return $this->paginatedResponse(AdminContactMessageResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Messages retrieved.');
    }

    public function show(ContactMessage $contactMessage): JsonResponse
    {
        return $this->successResponse(AdminContactMessageResource::make($contactMessage), 'Message retrieved.');
    }

    public function update(UpdateContactMessageRequest $request, ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->read_at = $request->boolean('is_read') ? ($contactMessage->read_at ?? now()) : null;
        $contactMessage->save();
        return $this->successResponse(AdminContactMessageResource::make($contactMessage), 'Message updated.');
    }

    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();
        return $this->successResponse([], 'Message deleted.');
    }
}
