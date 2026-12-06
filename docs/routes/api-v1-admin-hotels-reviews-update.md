# api.v1.admin.hotels.reviews.update

**روش:** `PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}/reviews/{review}`
**نام route:** `api.v1.admin.hotels.reviews.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

ویرایش و moderation نظر scoped به همان هتل. سه وضعیت `pending`, `approved`, `rejected` مستقیم قابل تنظیم‌اند؛ نام، امتیاز، متن و پاسخ مدیر قابل ویرایش‌اند. موبایل و ایمیل قابل تغییر نیستند.

## ورودی

هرکدام از `author_name`, `rating`, `body`, `status`, `manager_reply` اختیاری‌اند. مقدار null/خالی برای حذف پاسخ مدیر پذیرفته می‌شود و زمان پاسخ پاک می‌شود. HTML پذیرفته نمی‌شود.

## پاسخ و خطا

موفق `200` با Resource مدیریتی؛ خطاهای `401`, `403`, `404`, `422`, `429` طبق قرارداد مرکزی.
