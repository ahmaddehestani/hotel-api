<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\FaqScope;
use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\FaqBankItemRequest;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\FaqBankItemResource;
use App\Models\FaqBankItem;
use Illuminate\Http\JsonResponse;

class FaqBankItemController extends ApiBaseController
{
    public function index(PublicIndexRequest $request, string $scope): JsonResponse
    {
        $faqScope = $this->scope($scope);
        $filters = $request->validated();
        $query = FaqBankItem::query()->where('scope', $faqScope->value)->orderBy('sort_order')->orderBy('id');
        if (isset($filters['q'])) {
            $query->where(static fn ($items) => $items->where('question', 'like', '%'.$filters['q'].'%')->orWhere('answer', 'like', '%'.$filters['q'].'%'));
        }

        return $this->paginatedResponse(FaqBankItemResource::collection($query->paginate($filters['per_page'] ?? 20)), 'سؤالات بانک سؤالات متداول با موفقیت دریافت شدند.');
    }

    public function store(FaqBankItemRequest $request, string $scope): JsonResponse
    {
        $item = FaqBankItem::query()->create($request->validated() + [
            'scope' => $this->scope($scope), 'is_active' => true, 'sort_order' => 0,
        ]);

        return $this->successResponse(FaqBankItemResource::make($item), 'سؤال بانک سؤالات متداول با موفقیت ایجاد شد.', 201);
    }

    public function show(string $scope, int $item): JsonResponse
    {
        $faq = FaqBankItem::query()->where('scope', $this->scope($scope)->value)->findOrFail($item);

        return $this->successResponse(FaqBankItemResource::make($faq), 'سؤال بانک سؤالات متداول با موفقیت دریافت شد.');
    }

    public function update(FaqBankItemRequest $request, string $scope, int $item): JsonResponse
    {
        $faq = FaqBankItem::query()->where('scope', $this->scope($scope)->value)->findOrFail($item);
        $faq->update($request->validated());

        return $this->successResponse(FaqBankItemResource::make($faq->refresh()), 'سؤال بانک سؤالات متداول با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(string $scope, int $item): JsonResponse
    {
        FaqBankItem::query()->where('scope', $this->scope($scope)->value)->findOrFail($item)->delete();

        return $this->successResponse([], 'سؤال بانک سؤالات متداول با موفقیت حذف شد.');
    }

    private function scope(string $value): FaqScope
    {
        return FaqScope::tryFrom($value) ?? abort(404);
    }
}
