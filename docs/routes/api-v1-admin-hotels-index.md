# فهرست مدیریت هتل‌ها

- روش: GET / HEAD
- مسیر: /api/v1/admin/hotels
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
query: q، city_id، is_hunt، is_active، is_published، page، per_page.

## رفتار
فهرست مدیریتی با فیلدهای داخلی و وضعیت‌ها؛ جست‌وجو در نام/توضیح هتل.

## پاسخ
صفحه‌بندی AdminHotelResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.

## مختصات — Phase 21

هر عضو `data[]` شامل `latitude` و `longitude` از نوع number یا null است.

## پوستر ویدیوی معرفی — Phase 22

فیلد `intro_video_poster` در پاسخ هتل از نوع MediaResource (`id`, `name`, `mime_type`, `size`, `url`) یا `null` است. آدرس `url` برای Poster ویدیو در فرانت‌اند استفاده می‌شود. `intro_video` و `featured_image` مستقل هستند.
