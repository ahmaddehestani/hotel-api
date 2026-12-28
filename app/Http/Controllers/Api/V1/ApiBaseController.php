<?php

namespace App\Http\Controllers\Api\V1;

use App\Support\ApiMessages;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ApiBaseController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function successResponse($data = [], $message = "", $statusCode = 200): JsonResponse
    {
        $message = ApiMessages::success($message);
        return response()->json(compact('data', 'message'), $statusCode);
    }

    public function errorResponse($message = "", $statusCode = 404): JsonResponse
    {

        $message = ApiMessages::isPersian($message) ? $message : ApiMessages::error($statusCode);
        return response()->json(compact('message'), $statusCode);
    }

    protected function paginatedResponse(AnonymousResourceCollection $resource, string $message = ""): JsonResponse
    {
        $payload = $resource->response()->getData(true);
        $payload['message'] = ApiMessages::success($message);

        return response()->json($payload);
    }


}
