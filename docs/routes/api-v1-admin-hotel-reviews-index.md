# api.v1.admin.hotel-reviews.index

**روش:** `GET / HEAD`  
**URI:** `/api/v1/admin/hotel-reviews`  
**نام route:** `api.v1.admin.hotel-reviews.index`  
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

فهرست سراسری و صفحه‌بندی‌شدهٔ نظرات با ترتیب `created_at DESC, id DESC`. Resource مدیریتی شامل موبایل و ایمیل است.

## فیلترها

`hotel_id`, `status`, `rating`, `date_from`, `date_to`, `q` (نام/موبایل/متن) و `mobile` دقیق؛ `page`, `per_page` (حداکثر ۱۰۰).

## پاسخ و خطا

پاسخ صفحه‌بندی‌شده با `AdminHotelReviewResource`; خطاهای `401`, `403`, `422`, `429` طبق قرارداد مرکزی.
