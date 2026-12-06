# api.v1.admin.hotels.rooms.meal-plans.update

**روش:** `PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}`
**نام route:** `api.v1.admin.hotels.rooms.meal-plans.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
CRUD پلن وعده در محدوده اتاق/هتل؛ نوع Enum در هر اتاق یکتا است. اتاق حداقل یک پلن و اتاق فعال حداقل یک پلن فعال نگه می‌دارد.

## ورودی
پارامترهای مسیر `hotel`, `room`, `mealPlan`. JSON با فیلدهای اختیاری `meal_plan_type`, `base_price` (nullable و صرفاً نمایشی)، `is_active`, `sort_order`. تغییر نوع یا حذف پلن دارای `first_priced_at` مجاز نیست.

## پاسخ
HTTP 200 با Resource پلن.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\RoomMealPlanController`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
