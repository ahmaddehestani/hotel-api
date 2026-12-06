# api.v1.admin.hotel-reviews.destroy

**روش:** `DELETE`  
**URI:** `/api/v1/admin/hotel-reviews/{review}`  
**نام route:** `api.v1.admin.hotel-reviews.destroy`  
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

حذف دائمی نظر. Claim ضدتکرار ۲۴ساعته حذف نمی‌شود؛ حذف نظر محدودیت ثبت مجدد همان موبایل برای همان هتل را دور نمی‌زند.

## پاسخ و خطا

پاسخ موفق `200` با `data` خالی و `message`; خطاهای `401`, `403`, `404`, `429` طبق قرارداد مرکزی.
