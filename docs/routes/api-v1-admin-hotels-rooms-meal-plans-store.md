# api.v1.admin.hotels.rooms.meal-plans.store

**روش:** `POST`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans`
**نام route:** `api.v1.admin.hotels.rooms.meal-plans.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
CRUD پلن وعده در محدوده اتاق/هتل؛ نوع Enum در هر اتاق یکتا است. اتاق حداقل یک پلن و اتاق فعال حداقل یک پلن فعال نگه می‌دارد.

## ورودی
پارامترهای مسیر `hotel`, `room`. JSON: `meal_plan_type` از Enum و اختیاری `is_active`, `sort_order`.

## پاسخ
HTTP 201 و Resource پلن.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\RoomMealPlanController`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
