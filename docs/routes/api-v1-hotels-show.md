# جزئیات عمومی هتل

## جاذبه‌های مرتبط — Phase 07-E

پاسخ `data.attractions` آرایهٔ جاذبه‌های متصل، فعال و دارای نوع فعال است؛ اگر جاذبه‌ای نباشد آرایه خالی است. هر عضو شامل `id`, `name`, `address`, `description`, `city`, `type`, `distance_meters`, `distance_kilometers`, `drive_minutes`, `walk_minutes`, `sort_order` است. فاصله و زمان‌ها nullable هستند؛ کیلومتر از تقسیم متر بر ۱۰۰۰ به دست می‌آید. مرتب‌سازی بر اساس ترتیب ارتباط و سپس شناسه است. هتل غیرفعال یا منتشرنشده ۴۰۴ می‌دهد. برای جزئیات هتل cache دامنه‌ای در پروژه فعلی شناسایی نشده است.

نمونهٔ عضو: `{"id":1,"name":"Museum","address":null,"description":null,"city":{"id":1,"name":"City","slug":"city","short_description":null},"type":{"id":1,"name":"Museum","slug":"museum"},"distance_meters":1250,"distance_kilometers":1.25,"drive_minutes":4,"walk_minutes":null,"sort_order":1}`.

- روش: GET / HEAD
- مسیر: /api/v1/hotels/{hotel:slug}
- دسترسی: عمومی

## ورودی
پارامتر مسیر hotel برابر slug.

## رفتار
فقط هتل فعال و منتشرشده. description کامل، اطلاعات ساختمان و اقامت، تصویر شاخص، ویدیوی معرفی، گالری دسته‌بندی‌شده، اتاق‌ها و روابط نمایشی دارد. نوع غیرفعال نمایش داده نمی‌شود. جاذبه‌های گردشگری مرتبط فقط در صورت فعال و منتشرشده بودن، به‌صورت `nearby_attractions` با فاصله دستی از هتل برگردانده می‌شوند؛ مختصات یا فاصله خودکار محاسبه نمی‌شود.

## پاسخ
HTTP 200 با HotelResource؛ هتل ناموجود/غیرقابل‌نمایش 404.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.

## مختصات جغرافیایی — Phase 21

`latitude` (از ‎-90 تا 90) و `longitude` (از ‎-180 تا 180) اختیاری و nullable هستند. هر دو باید عدد معتبر یا هر دو null باشند. دقت ذخیره حداکثر هشت رقم اعشار است. صفر معتبر است. در ویرایش، فیلد ارسال‌نشده حفظ می‌شود و جفت نهایی اعتبارسنجی می‌شود؛ برای حذف مختصات هر دو را null ارسال کنید. پاسخ نامعتبر 422 است.

در `data` پاسخ، هر دو کلید همیشه ارائه می‌شوند: `{"latitude":36.2972,"longitude":59.6067}` یا `{"latitude":null,"longitude":null}`. نوع JSON عدد یا null است؛ نه رشته.

## پوستر ویدیوی معرفی — Phase 22

فیلد `intro_video_poster` در پاسخ هتل از نوع MediaResource (`id`, `name`, `mime_type`, `size`, `url`) یا `null` است. آدرس `url` برای Poster ویدیو در فرانت‌اند استفاده می‌شود. `intro_video` و `featured_image` مستقل هستند.
