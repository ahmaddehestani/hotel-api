# api.v1.admin.hotels.reviews.index

**روش:** `GET / HEAD`
**URI:** `/api/v1/admin/hotels/{hotel}/reviews`
**نام route:** `api.v1.admin.hotels.reviews.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

فهرست صفحه‌بندی‌شدهٔ همه وضعیت‌های نظر همان هتل؛ مرتب‌سازی پایدار جدیدترین اول.

## ورودی

Path: `hotel`. Query: `page`, `per_page` (حداکثر ۱۰۰) و `status` از `pending`, `approved`, `rejected`.

## پاسخ و خطا

پاسخ صفحه‌بندی‌شده با `AdminHotelReviewResource`؛ خطاهای `401`, `403`, `422`, `429` طبق envelope مرکزی.
