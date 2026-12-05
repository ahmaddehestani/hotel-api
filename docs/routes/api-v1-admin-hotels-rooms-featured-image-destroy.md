# حذف تصویر شاخص اتاق

**روش:** `DELETE`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/featured-image`
**نام route:** `api.v1.admin.hotels.rooms.featured-image.destroy`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
حذف تصویر شاخص اتاق در محدوده همان هتل.

## ورودی
Body ندارد.

## پاسخ
HTTP 200 با داده خالی؛ عدم مالکیت 404.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\PresentationMediaController@deleteRoomImage`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
