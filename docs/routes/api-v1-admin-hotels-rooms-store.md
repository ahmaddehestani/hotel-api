# api.v1.admin.hotels.rooms.store

**روش:** `POST`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms`
**نام route:** `api.v1.admin.hotels.rooms.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
مدیریت اتاق با نام یکتا در هر هتل. امکانات اختصاصی اتاق در API وجود ندارد؛ ظرفیت نمایشی و `bed_count` اختیاری است.

## ورودی
پارامترهای مسیر `hotel`. JSON شامل `name`, `base_capacity` و حداقل یک `meal_plans[]`; سایر فیلدهای مجاز: `description`, `extra_capacity`, `bed_count`, `is_active`, `sort_order`. هر پلن دارای `meal_plan_type` و اختیاری `is_active`, `sort_order` است.

## پاسخ
HTTP 201 و RoomResource.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelRoomController`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
