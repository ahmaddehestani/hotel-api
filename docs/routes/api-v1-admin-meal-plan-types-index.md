# فهرست انواع پلن وعده

**روش:** `GET`
**URI:** `/api/v1/admin/meal-plan-types`
**نام route:** `api.v1.admin.meal-plan-types.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
فهرست گزینه‌های PHP String Backed Enum؛ انواع ثابت‌اند و CRUD ندارند.

## ورودی
ورودی ندارد.

## پاسخ
HTTP 200 با مقادیر `room_only`, `breakfast`, `half_board`, `full_board`, `all_inclusive` و label فارسی.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\MealPlanTypeController@index`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
