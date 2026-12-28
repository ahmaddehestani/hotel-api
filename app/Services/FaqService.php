<?php

namespace App\Services;

use App\Enums\FaqScope;
use App\Models\CustomFaq;
use App\Models\FaqBankItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FaqService
{
    public const SITE_OWNER_ID = 1;

    public function assertOwner(FaqScope $scope, int $ownerId): Model
    {
        $model = $scope->ownerModel();
        abort_if($model === null, 404);

        return $model::query()->findOrFail($ownerId);
    }

    public function administrativeItems(FaqScope $scope, int $ownerId): array
    {
        $bankItems = FaqBankItem::query()
            ->where('scope', $scope->value)
            ->whereHas('assignments', fn ($query) => $query->where('owner_type', $scope->value)->where('owner_id', $ownerId))
            ->orderBy('sort_order')->orderBy('id')->get();

        $customItems = CustomFaq::query()
            ->where('owner_type', $scope->value)->where('owner_id', $ownerId)
            ->orderBy('sort_order')->orderBy('id')->get();

        return ['bank_items' => $bankItems, 'custom_items' => $customItems];
    }

    public function publicItems(FaqScope $scope, int $ownerId): Collection
    {
        $bankItems = FaqBankItem::query()
            ->where('scope', $scope->value)->where('is_active', true)
            ->whereHas('assignments', fn ($query) => $query->where('owner_type', $scope->value)->where('owner_id', $ownerId))
            ->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (FaqBankItem $item): array => [
                'id' => $item->getKey(), 'source' => 'bank', 'question' => $item->question, 'answer' => $item->answer,
            ]);

        $customItems = CustomFaq::query()
            ->where('owner_type', $scope->value)->where('owner_id', $ownerId)->where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get()
            ->map(fn (CustomFaq $item): array => [
                'id' => $item->getKey(), 'source' => 'custom', 'question' => $item->question, 'answer' => $item->answer,
            ]);

        return $bankItems->concat($customItems)->values();
    }

    public function publicSiteItems(): Collection
    {
        return $this->publicItems(FaqScope::Site, self::SITE_OWNER_ID);
    }

    public function replaceBankItems(FaqScope $scope, int $ownerId, array $itemIds): void
    {
        DB::transaction(function () use ($scope, $ownerId, $itemIds): void {
            $this->lockOwner($scope, $ownerId);
            $items = FaqBankItem::query()->where('scope', $scope->value)->whereIn('id', $itemIds)->pluck('id')->all();
            if (count($items) !== count($itemIds)) {
                throw ValidationException::withMessages(['faq_bank_item_ids' => ['تمام سؤالات انتخاب‌شده باید در محدوده همین سؤالات متداول باشند.']]);
            }

            DB::table('faq_assignments')->where('owner_type', $scope->value)->where('owner_id', $ownerId)->delete();

            if ($itemIds !== []) {
                $now = now();
                DB::table('faq_assignments')->insert(array_map(fn (int $id): array => [
                    'faq_bank_item_id' => $id,
                    'owner_type' => $scope->value,
                    'owner_id' => $ownerId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $itemIds));
            }
        });
    }

    public function createCustom(FaqScope $scope, int $ownerId, array $data): CustomFaq
    {
        return DB::transaction(function () use ($scope, $ownerId, $data): CustomFaq {
            $this->lockOwner($scope, $ownerId);

            return CustomFaq::query()->create($data + ['owner_type' => $scope->value, 'owner_id' => $ownerId]);
        });
    }

    public function findCustom(FaqScope $scope, int $ownerId, int $faqId): CustomFaq
    {
        return CustomFaq::query()->where('owner_type', $scope->value)->where('owner_id', $ownerId)->findOrFail($faqId);
    }

    public function updateCustom(FaqScope $scope, int $ownerId, int $faqId, array $data): CustomFaq
    {
        return DB::transaction(function () use ($scope, $ownerId, $faqId, $data): CustomFaq {
            $this->lockOwner($scope, $ownerId);
            $faq = $this->findCustom($scope, $ownerId, $faqId);
            $faq->update($data);

            return $faq->refresh();
        });
    }

    public function deleteCustom(FaqScope $scope, int $ownerId, int $faqId): void
    {
        DB::transaction(function () use ($scope, $ownerId, $faqId): void {
            $this->lockOwner($scope, $ownerId);
            $this->findCustom($scope, $ownerId, $faqId)->delete();
        });
    }

    private function lockOwner(FaqScope $scope, int $ownerId): void
    {
        $model = $scope->ownerModel();
        if ($model !== null) {
            $model::query()->lockForUpdate()->findOrFail($ownerId);
        } elseif ($scope !== FaqScope::Site || $ownerId !== self::SITE_OWNER_ID) {
            abort(404);
        }
    }
}
