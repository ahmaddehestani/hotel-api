# ویرایش هتل

- روش: PUT / PATCH
- مسیر: /api/v1/admin/hotels/{hotel}
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
همان فیلدهای Hotel store؛ PATCH جزئی است. year_renovated نسبت به year_built نهایی (مقدار قبلی در صورت حذف) سنجیده می‌شود.

## رفتار
is_hunt/is_active/is_published فقط در این API مدیریت تغییر می‌کنند. نوع غیرفعال برای انتساب جدید رد می‌شود؛ نوع قبلی حفظ می‌شود. در تغییر شهر، خیابان ناسازگار باید حذف یا جایگزین شود.

## پاسخ
HTTP 200 با AdminHotelResource (شامل `amenities` پس از sync)؛ ورودی نامعتبر 422.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.

## مختصات جغرافیایی — Phase 21

`latitude` (از ‎-90 تا 90) و `longitude` (از ‎-180 تا 180) اختیاری و nullable هستند. هر دو باید عدد معتبر یا هر دو null باشند. دقت ذخیره حداکثر هشت رقم اعشار است. صفر معتبر است. در ویرایش، فیلد ارسال‌نشده حفظ می‌شود و جفت نهایی اعتبارسنجی می‌شود؛ برای حذف مختصات هر دو را null ارسال کنید. پاسخ نامعتبر 422 است.

در `data` پاسخ، هر دو کلید همیشه ارائه می‌شوند: `{"latitude":36.2972,"longitude":59.6067}` یا `{"latitude":null,"longitude":null}`. نوع JSON عدد یا null است؛ نه رشته.

## پوستر ویدیوی معرفی — Phase 22

فیلد `intro_video_poster` در پاسخ هتل از نوع MediaResource (`id`, `name`, `mime_type`, `size`, `url`) یا `null` است. آدرس `url` برای Poster ویدیو در فرانت‌اند استفاده می‌شود. `intro_video` و `featured_image` مستقل هستند.
