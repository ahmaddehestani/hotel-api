# گزارش Phase 11 — صفحات لندینگ

## خلاصه

ماژول مستقل Landing Pages و دسته‌بندی آن، APIهای عمومی و مدیریتی، محتوای HTML پاک‌سازی‌شده، تصویر شاخص، انتخاب دستی هتل و اتصال به FAQ Phase 10 در شاخه `phase/11-landing-pages` پیاده‌سازی شد. این گزارش وضعیت کد Phase 11 را ثبت می‌کند؛ PR شماره ۷ بعداً با squash در master ادغام شد (merge commit `20e7db99cb2398aa36e4a5b5542038d3c5994acd`). Runtime از این محیط قابل اجرا نبود.

## مبنا و محدوده

- مخزن: `ahmaddehestani/hotel-api`
- شاخه: `phase/11-landing-pages`
- مبنای توسعه: master `7decafab59c51a4d16a7752ae15141ef14582a92` (Phase 10 / PR #6)
- هیچ Production database یا migration واقعی اجرا نشده است.
- Phase 12، SEO/redirect مشترک Phase 14 و Homepage API Phase 17 در محدوده این فاز نیستند.

## Schema و مدل‌ها

Migration `2026_12_06_000003_create_landing_tables.php` چهار جدول ایجاد می‌کند: `landing_categories` (slug یکتا، فعال‌بودن و ترتیب)، `landings` (دسته، title/slug/excerpt/content، فعال‌بودن، زمان انتشار، انتخاب ویژه صفحه اصلی و ترتیب)، `landing_hotel` (انتخاب دستی و ترتیب؛ کلید مرکب و FKهای cascade) و `landing_slug_histories` (ثبت slugهای قبلی با یکتایی). FK دسته‌بندی restrict است تا حذف دستهٔ دارای Landing رد شود. حذف Landing رابطه‌های وابسته و FAQ مالک را پاک می‌کند؛ هتل و بانک مادر FAQ حفظ می‌شوند. Migration نوشته شده، اما با MySQL اجرا یا بررسی runtime نشده است.

مدل‌های `Landing`, `LandingCategory`, `LandingSlugHistory` روابط، casts و scope انتشار عمومی/منتخب را ارائه می‌کنند. Landing برای انتشار به داشتن هتل وابسته نیست. تغییر slug در تراکنش، مقدار قبلی را حفظ می‌کند؛ ریدایرکت 301 در Phase 14 خواهد بود.

## API

عمومی: `GET /api/v1/landing-categories`, `GET /api/v1/landings` و `GET /api/v1/landings/{slug}`. فهرست از `q`, `category_id`, `per_page` و pagination استفاده می‌کند و بر اساس انتشار نزولی و id پایدار مرتب است. عمومی بودن مستلزم Landing فعال، زمان انتشار رسیده و دستهٔ فعال است؛ رکورد نامعتبر 404 می‌شود. خروجی جزئیات شامل تصویر، دسته، هتل‌های مرتب و عمومی و FAQ است.

مدیریتی زیر Sanctum و role admin: CRUD دسته و Landing، `PUT /api/v1/admin/landings/{landing}/hotels` برای جایگزینی اتمیک و مرتب هتل‌ها، و POST/DELETE `featured-image` برای رسانه. انتخاب‌های غیرعمومی در مدیریت باقی می‌مانند و فقط در پاسخ عمومی فیلتر می‌شوند. هر مسیر جدید صفحهٔ مستقل در `docs/routes/` دارد؛ OpenAPI Attributes در `app/OpenApi/LandingOpenApiOperations.php` هستند.

## HTML، رسانه، FAQ و توسعه آینده

محتوا در زمان ذخیره با `stevebauman/purify` و allowlist محدود پاک‌سازی می‌شود: تگ‌های متن/ساختار، لینک و تصویر مجازند؛ script، handler، iframe، CSS و schemeهای غیرمجاز حذف یا رد می‌شوند. این وابستگی افزوده شد چون sanitizer موجودی در پروژه پیدا نشد. تطبیق dependency و عملکرد sanitizer با اجرای runtime تأیید نشده است.

تصویر از Spatie Media Library، collection تک‌فایلی `featured_image` و Rule موجود `ValidMediaUpload` استفاده می‌کند؛ routeها upload، replace و delete را پوشش می‌دهند. FAQ از scope/owner `landing` مشترک Phase 10 استفاده می‌کند؛ بانک مادر فعال پیش از سؤال اختصاصی فعال می‌آید و حذف Landing فقط داده‌های وابستهٔ همان مالک را پاک می‌کند. Landing و Resource آن برای اتصال مقاله در Phase 12 و انتخاب ویژه در Homepage Phase 17 آماده‌اند؛ pivot مقاله و API homepage ساخته نشده‌اند.

## تست و اعتبارسنجی

`LandingApiTest` شامل ۱۵ تست تعریف‌شده برای انتشار، فهرست و جستجو، CRUD/slug history، پاک‌سازی، تصویر، رابطه هتل/ترتیب/rollback، FAQ، مجوز و محدوده است. `SwaggerDocumentationTest` با شمار و schemaهای Landing به‌روزرسانی شد. به‌صورت ایستا ۱۵۰ route نام‌گذاری‌شده و ۲۲۲ OpenAPI operation attribute شمرده شد. این شمارش‌ها از Route Collection runtime استخراج نشده‌اند.

- PHPUnit: **NOT_RUN** — PHP، Composer و `vendor/` در محیط موجود نیستند.
- Artisan / Swagger generation: **NOT_RUN**؛ artifact `storage/api-docs/api-docs.json` عمداً دست‌کاری نشده و تا generation مجدد stale است.
- MySQL migration: **NOT_RUN**؛ schema واقعی بررسی نشده است.
- `git diff --check`: نتیجه در پایان بازبینی ثبت می‌شود.

## ریسک‌ها و موارد باز

- صحت migration روی نسخه واقعی MySQL و constraintها runtime تأیید نشده است.
- composer.lock به صورت ایستا به‌روزرسانی شده؛ `composer install/update` برای اعتبارسنجی حل وابستگی اجرا نشده است.
- HTMLPurifier و upload تصویر در runtime، و Storage واقعی آزمایش نشده‌اند.
- slugهای قدیمی ذخیره می‌شوند، اما پاسخ redirect تا Phase 14 وجود ندارد.
- Article relationship و homepage aggregation به Phase 12 و 17 موکول‌اند.
- تست SQLite Trigger تعریف شده اما به‌دلیل نبود PHPUnit اجرا نشده است.

## فایل‌های تغییرکرده

شامل Migration، سه Model، چهار Controller، شش Form Request، پنج Resource، Sanitizer و LandingService، FaqScope و OpenAPI، routeها، composer.json/lock، schema و تست SQLite، تست‌های Feature و Swagger، config Purify، DECISIONS، IMPLEMENTATION-STATUS، ROADMAP، docs/API.md، docs/SWAGGER.md، فهرست routeها، مستندات پنج مسیر FAQ و ۱۶ صفحهٔ مستقل Landing.

این گزارش وضعیت Phase 11 را ثبت می‌کند. PR شماره ۷ در master ادغام شد؛ هیچ Migration روی Production اجرا نشده است.
