# بارگذاری تصویر شاخص اتاق

**روش:** `POST`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/featured-image`
**نام route:** `api.v1.admin.hotels.rooms.featured-image.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار
بارگذاری یا جایگزینی collection تک‌تصویری `featured_image`؛ اتاق به هتل مسیر محدود است.

## ورودی
`multipart/form-data` با فیلد اجباری `file`; JPEG/PNG/WebP معتبر تا ۴ MiB.

## پاسخ
HTTP 201 با `MediaResource`; ورودی نامعتبر 422 و عدم مالکیت 404.

## پیاده‌سازی
**Handler:** `App\Http\Controllers\Api\V1\Admin\PresentationMediaController@roomImage`. ساختار پاسخ و خطاها مطابق Resource و قرارداد مرکزی API است.
