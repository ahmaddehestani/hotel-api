# Phase 22 — پوستر ویدیوی معرفی هتل

مبنا: `8771d5157e9f22210e9756d9db3196274c90be42` (Phase 21 موجود است).

## تغییرات

- Hotel Model: مجموعهٔ اختصاصی `intro_video_poster` با MIMEهای JPEG/PNG/WebP و رابطهٔ اختصاصی.
- PresentationMediaController: POST/DELETE تحت Sanctum و role:admin، با Form Request موجود و سقف ۴ MiB.
- PromoMediaService: گزینهٔ opt-in جایگزینی اتمیک برای پوستر؛ با قفل ردیف هتل، ابتدا رسانه جدید ساخته می‌شود، سپس رکوردهای قدیمی همان مجموعه در همان تراکنش حذف می‌شوند. پس از Commit فایل‌های قبلی پاک‌سازی می‌شوند؛ در صورت شکست تراکنش پاک‌سازی فایل جدید به‌صورت best effort است. خطای پاک‌سازی فایل ثبت می‌شود و ممکن است فایل یتیم باقی بماند. سایر استفاده‌کنندگان سرویس مسیر قبلی را حفظ می‌کنند. برای پوستر عمداً singleFile پکیج استفاده نشده تا حذف خودکار زودهنگام رخ ندهد.
- HotelResource و AdminHotelResource و eager loading در کنترلرهای مرتبط: nullable MediaResource، بدون N+1.
- routes، OpenAPI، SwaggerDocumentationTest، مستندات API و مسیرها و HotelVideoPosterTest اضافه/به‌روز شدند.
- بدون Migration/Dependency/Deploy و بدون تغییر اتاق، Meal Plan و قیمت‌گذاری.

## بررسی و محدودیت
PHP، Composer و checkout کامل در محیط موجود نیستند. PHPUnit و Swagger generation: NOT_RUN. فایل‌سیستم rollback تراکنش DB ندارد؛ پاک‌سازی ناموفق گزارش‌شده نیازمند بررسی عملیاتی است. امنیت و هم‌زمانی در MySQL واقعی تأیید runtime نشده‌اند. بررسی ایستا و diff check روی محتوای واقعی دریافت‌شده از GitHub انجام می‌شود.

## اصلاح Phase 22.1

قرارداد چرخه عمر در [گزارش Phase 22.1](PHASE-22.1-VIDEO-POSTER-LIFECYCLE.md) جایگزین رفتار اولیه استقلال ویدیو و پوستر است.
