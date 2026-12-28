<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\RedirectResolveRequest;
use App\Services\RedirectResolveService;
use Illuminate\Http\JsonResponse;

class RedirectResolveController extends ApiBaseController
{
    public function show(RedirectResolveRequest $request, RedirectResolveService $service): JsonResponse
    {
        $result = $service->resolve($request->validated('path'));
        if ($result === null) return $this->errorResponse('صفحه موردنظر یافت نشد.', 404);
        return $this->successResponse($result, 'صفحه با موفقیت شناسایی شد.');
    }
}
