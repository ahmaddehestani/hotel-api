# api.v1.admin.hotels.rooms.show

**روش:** `GET`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}`
**نام route:** `api.v1.admin.hotels.rooms.show`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
مدیریت اتاق با نام یکتا در هر هتل. امکانات اختصاصی اتاق در API وجود ندارد؛ ظرفیت نمایشی و `bed_count` اختیاری است.

## ورودی
پارامترهای مسیر `hotel`, `room`.

## پاسخ
HTTP 200 با RoomResource.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelRoomController`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
