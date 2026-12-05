# api.v1.admin.hotels.rooms.index

**روش:** `GET`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms`
**نام route:** `api.v1.admin.hotels.rooms.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
مدیریت اتاق با نام یکتا در هر هتل. امکانات اختصاصی اتاق در API وجود ندارد؛ ظرفیت نمایشی و `bed_count` اختیاری است.

## ورودی
پارامترهای مسیر `hotel`.

## پاسخ
فهرست صفحه‌بندی‌شده `RoomResource`.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelRoomController`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
