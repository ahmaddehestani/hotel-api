# api.v1.admin.hotels.rooms.meal-plans.index

**روش:** `GET`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans`
**نام route:** `api.v1.admin.hotels.rooms.meal-plans.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
CRUD پلن وعده در محدوده اتاق/هتل؛ نوع Enum در هر اتاق یکتا است. اتاق حداقل یک پلن و اتاق فعال حداقل یک پلن فعال نگه می‌دارد.

## ورودی
پارامترهای مسیر `hotel`, `room`.

## پاسخ
فهرست صفحه‌بندی‌شده `AdminRoomMealPlanResource`.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\RoomMealPlanController`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
