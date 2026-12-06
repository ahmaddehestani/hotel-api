# api.v1.admin.hotel-reviews.update

**روش:** `PATCH`  
**URI:** `/api/v1/admin/hotel-reviews/{review}`  
**نام route:** `api.v1.admin.hotel-reviews.update`  
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

ویرایش و moderation نظر؛ مدیر می‌تواند `pending`, `approved`, `rejected` را مستقیم انتخاب کند. تغییر موبایل و ایمیل مجاز نیست. پاسخ مدیر plain text است؛ ارسال null/خالی پاسخ و زمان پاسخ را پاک می‌کند.

## ورودی

هرکدام از `author_name`, `rating`, `body`, `status`, `manager_reply` اختیاری‌اند. HTML رد می‌شود. پاسخ موفق `200` با Resource مدیریتی.

## خطاها

`401`, `403`, `404`, `422`, `429` طبق قرارداد مرکزی.
