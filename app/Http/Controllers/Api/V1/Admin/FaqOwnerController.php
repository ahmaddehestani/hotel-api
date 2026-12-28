<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\FaqScope;
use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\CustomFaqRequest;
use App\Http\Requests\ReplaceFaqBankItemsRequest;
use App\Http\Resources\CustomFaqResource;
use App\Http\Resources\FaqBankItemResource;
use App\Services\FaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FaqOwnerController extends ApiBaseController
{
    public function show(string $scope, int $owner, FaqService $faqs, Request $request): JsonResponse
    {
        $faqScope = $this->scope($scope);
        $faqs->assertOwner($faqScope, $owner);
        $sets = $faqs->administrativeItems($faqScope, $owner);

        return $this->successResponse([
            'bank_items' => FaqBankItemResource::collection($sets['bank_items'])->resolve($request),
            'custom_items' => CustomFaqResource::collection($sets['custom_items'])->resolve($request),
        ], 'سؤالات متداول مرتبط با موفقیت دریافت شدند.');
    }

    public function replaceBankItems(ReplaceFaqBankItemsRequest $request, string $scope, int $owner, FaqService $faqs): JsonResponse
    {
        $faqScope = $this->scope($scope);
        $faqs->assertOwner($faqScope, $owner);
        $faqs->replaceBankItems($faqScope, $owner, $request->validated('faq_bank_item_ids'));

        return $this->show($scope, $owner, $faqs, $request);
    }

    public function storeCustom(CustomFaqRequest $request, string $scope, int $owner, FaqService $faqs): JsonResponse
    {
        $faqScope = $this->scope($scope);
        $faqs->assertOwner($faqScope, $owner);
        $item = $faqs->createCustom($faqScope, $owner, $request->validated() + ['is_active' => true, 'sort_order' => 0]);

        return $this->successResponse(CustomFaqResource::make($item), 'سؤال متداول اختصاصی با موفقیت ایجاد شد.', 201);
    }

    public function updateCustom(CustomFaqRequest $request, string $scope, int $owner, int $faq, FaqService $faqs): JsonResponse
    {
        $faqScope = $this->scope($scope);
        $faqs->assertOwner($faqScope, $owner);
        $item = $faqs->updateCustom($faqScope, $owner, $faq, $request->validated());

        return $this->successResponse(CustomFaqResource::make($item->refresh()), 'سؤال متداول اختصاصی با موفقیت به‌روزرسانی شد.');
    }

    public function destroyCustom(string $scope, int $owner, int $faq, FaqService $faqs): JsonResponse
    {
        $faqScope = $this->scope($scope);
        $faqs->assertOwner($faqScope, $owner);
        $faqs->deleteCustom($faqScope, $owner, $faq);

        return $this->successResponse([], 'سؤال متداول اختصاصی با موفقیت حذف شد.');
    }

    public function showSite(FaqService $faqs, Request $request): JsonResponse
    {
        $sets = $faqs->administrativeItems(FaqScope::Site, FaqService::SITE_OWNER_ID);

        return $this->successResponse([
            'bank_items' => FaqBankItemResource::collection($sets['bank_items'])->resolve($request),
            'custom_items' => CustomFaqResource::collection($sets['custom_items'])->resolve($request),
        ], 'سؤالات متداول سایت با موفقیت دریافت شدند.');
    }

    public function replaceSiteBankItems(ReplaceFaqBankItemsRequest $request, FaqService $faqs): JsonResponse
    {
        $faqs->replaceBankItems(FaqScope::Site, FaqService::SITE_OWNER_ID, $request->validated('faq_bank_item_ids'));

        return $this->showSite($faqs, $request);
    }

    public function storeSiteCustom(CustomFaqRequest $request, FaqService $faqs): JsonResponse
    {
        $item = $faqs->createCustom(FaqScope::Site, FaqService::SITE_OWNER_ID, $request->validated() + ['is_active' => true, 'sort_order' => 0]);

        return $this->successResponse(CustomFaqResource::make($item), 'سؤال متداول سایت با موفقیت ایجاد شد.', 201);
    }

    public function updateSiteCustom(CustomFaqRequest $request, int $faq, FaqService $faqs): JsonResponse
    {
        $item = $faqs->findCustom(FaqScope::Site, FaqService::SITE_OWNER_ID, $faq);
        $item->update($request->validated());

        return $this->successResponse(CustomFaqResource::make($item->refresh()), 'سؤال متداول سایت با موفقیت به‌روزرسانی شد.');
    }

    public function destroySiteCustom(int $faq, FaqService $faqs): JsonResponse
    {
        $faqs->findCustom(FaqScope::Site, FaqService::SITE_OWNER_ID, $faq)->delete();

        return $this->successResponse([], 'سؤال متداول سایت با موفقیت حذف شد.');
    }

    private function scope(string $value): FaqScope
    {
        $scope = FaqScope::tryFrom($value);
        abort_if($scope === null || $scope === FaqScope::Site, 404);

        return $scope;
    }
}
