# گزارش Phase 14 — SEO و Redirect

## وضعیت و مبنا

Phase 14 از شاخه `phase/14-seo-redirects` و مبنای `909c4328b89a8240f8b3502ca302155494f6111f` با PR #13 در SHA `9aad91898f8badd80a64512e3ca353270dc34618` در master ادغام شد. وضعیت ادغام و اجرای تست مستقل‌اند.

## پیاده‌سازی در سورس

- Metadata مدیریتی برای شش موجودیت و صفحات ثابت با فیلدهای SEO، validation URL، نقش admin و Sanctum و بررسی مالکیت رسانه.
- Fallback از داده واقعی، canonical path و URL اختیاری از override یا FRONTEND_URL، خروجی عمومی SEO جزئیات و API صفحات ثابت.
- داده JSON-ready برای Hotel، Article و TouristAttraction و Breadcrumb مستقل برای هتل و جاذبه در صورت وجود دامنه و داده جغرافیایی. rating از نظرات approved و نویسنده و تاریخ مقاله از داده واقعی است.
- تاریخچه slug، رزرو و قفل هر محدوده و API حل مسیر. Backend فقط مقصد و کد پیشنهادی را می‌دهد؛ Frontend پاسخ HTTP 301 را صادر می‌کند. جزئیات و مرزهای تضمین در `PHASE-14-SLUG-RESERVATIONS.md` هستند.
- Migration افزایشی metadata، صفحات ثابت، تاریخچه‌ها و رزروها تعریف شده است؛ هیچ Migration روی Production اجرا نشده است.

## بازبینی و آزمون

تست‌های Feature برای SEO، access، image و redirect تعریف شده‌اند. `git diff --check` و بازبینی ایستای هدفمند انجام شد؛ هیچ نتیجه‌ای برای اجرای PHPUnit، Migration MySQL، هم‌زمانی واقعی یا تولید Swagger وجود ندارد: **NOT_RUN**. دیتابیس واقعی و سازگاری runtime تأیید نشده‌اند.

## محدودیت‌ها

- Trigger حذف در MySQL برای عملیات آبشاری foreign key روی فرزند اجرا نمی‌شود و پاک‌سازی metadata در آن مسیر تضمین‌شده نیست.
- شکست پاک‌سازی Media Library یا filesystem می‌تواند فایل یتیم باقی بگذارد؛ نتیجه خطا گزارش می‌شود و عملیات فایل‌سیستم rollback دیتابیس ندارد.
- رزرو slug فقط برای مسیرهای عبوری از سرویس برنامه قفل مشترک دارد؛ SQL مستقیم می‌تواند آن را دور بزند. هنگام انتقال داده، نوشتن slug باید متوقف باشد و برخورد داده باید بدون حذف خودکار بررسی شود.
- Phase 19 نیازمند تست واقعی MySQL، بررسی قفل هم‌زمان، rollback، media و اجرای تست‌ها و Swagger در محیط ایزوله است.
- دامنه Frontend مشخص نشده است؛ بدون FRONTEND_URL معتبر، canonical URL تولیدشده null باقی می‌ماند. Sitemap و robots به Phase 18 تعلق دارند.
