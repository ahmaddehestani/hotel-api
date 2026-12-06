# api.v1.admin.hotel-reviews.show

**روش:** `GET / HEAD`  
**URI:** `/api/v1/admin/hotel-reviews/{review}`  
**نام route:** `api.v1.admin.hotel-reviews.show`  
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

نمایش جزئیات نظر با Resource مدیریتی شامل موبایل و ایمیل نویسنده.

## پاسخ و خطا

موفق `200`; خطاهای `401`, `403`, `404`, `429` طبق قرارداد مرکزی.
