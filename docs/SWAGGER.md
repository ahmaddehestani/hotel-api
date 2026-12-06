# راهنمای Swagger و OpenAPI

Attribute مسیر حذف صریح رسانهٔ مستقل در `app/OpenApi/SharedMediaDeletionDocumentation.php` قرار دارد؛ مستندات تمام مسیرهای تغییرکردهٔ گالری هنوز تکمیل نشده‌اند و تولید JSON اجرا نشده است.

تغییر قرارداد رسانهٔ مشترک هنوز تکمیل نشده و مسیر جدیدی برای آن در Swagger معرفی نشده است. مستندات فعلی گالری رفتار فعلی را توضیح می‌دهند.

## ارتباط هتل و جاذبه

Attributes این بخش در `app/OpenApi/HotelAttractionDocumentation.php` هستند؛ schema جزئیات عمومی هتل نیز شامل `attractions` شده است. تولید JSON و اجرای تست در این مرحله انجام نشده است.

## مدیریت جاذبه‌ها

Attributes نوع جاذبه و جاذبه در `app/OpenApi/AttractionDocumentation.php` قرار دارند و شامل ۱۶ عملیات، schema ورودی/خروجی، فیلترها و Bearer مبتنی بر Sanctum هستند. حذف نوع دارای جاذبه، پاسخ ۴۰۹ دارد. Resourceها و Requestهای واقعی مرجع قرارداد هستند. تولید JSON و اجرای آزمون پوشش پس از این تغییر هنوز انجام نشده است.

## وضعیت

L5-Swagger نسخهٔ `12.0.1` و swagger-php نسخهٔ `7.11.0` در `composer.lock` ثبت شده‌اند. OpenAPI با PHP Attributes نسخهٔ Spec در swagger-php و OpenAPI `3.1.0` توصیف می‌شود. مستندات مستقل Markdown هر endpoint در `docs/routes/` همچنان مرجع جزئیات قرارداد و نمونه‌هاست.

## تطبیق قراردادها

- `ApiDocumentation.php` در Snapshot مبنا ۱۴۵ عملیات داشت. Phase 07 operationهای اتاق و وعده را در `Phase07RoomOperations.php` ثبت کرد. Phase 08 نیز عملیات نرخ/تقویم/بازه سنی را در `Phase08PricingOperations.php` و schemaها را در `Phase08PricingSchemas.php` ثبت می‌کند. پس از Phase 10 انتظار ایستای فعلی ۱۳۴ route نام‌گذاری‌شده و ۱۹۷ method/path شامل HEAD است؛ شمارش و خروجی JSON تازه باید با PHP بازتولید شود. سند مبنا methodهای `GET`, `HEAD`, `POST`, `PUT`, `PATCH` و `DELETE` را دارد که از ۹۸ نام route نسخهٔ v1 در مستندات مستقل آمده‌اند.
- خروجی‌های موفق به envelope و Laravel Resource متناظر متصل‌اند؛ خروجی‌های صفحه‌بندی‌شده، collectionهای معمولی، پاسخ خالی، سلامت و ورود مدیر schemaهای جدا دارند.
- `HEAD` پاسخ بدنه‌دار اعلام نمی‌کند. `ApiPaginatedEnvelope` از `PaginationLinks` و `PaginationMeta` با فیلدهای Laravel paginator استفاده می‌کند.
- برای Requestهای دارای JSON، schemaهای ایجاد و ویرایش جدا هستند؛ فیلدهای اجباری ایجاد به‌عنوان required در schema و فیلدهای ویرایش اختیاری‌اند. مقدارهای nullable با نوع `null` در OpenAPI 3.1 مشخص شده‌اند. شناسه‌هایی که از route تزریق می‌شوند در body قرار نگرفته‌اند.
- Form Request ثبت عمومی نظر و schemaهای moderation در `Phase09ReviewOperations.php` ثبت شده‌اند. API ثبت نظر JSON است؛ routeهای آپلود رسانه مطابق Form Requestها multipart هستند.
- مستندهای مستقل Markdown حفظ شده‌اند. در شمارش ایستا ۲۶ صفحه از ۹۸ صفحهٔ route نمونهٔ JSON داشتند؛ برای routeهای بی‌نمونه، نمونهٔ ساختگی اضافه نشده است.
- Route Collection زنده و تولید نهایی JSON باید در محیط PHP پروژه با Feature Test بررسی شوند؛ تا اجرای آن‌ها، صحت runtime و فایل فعلی `storage/api-docs/api-docs.json` تأییدشده نیست.

## نشانی‌ها

- Swagger UI: `/api/documentation`
- OpenAPI JSON: `/docs`
- فایل تولیدشده: `storage/api-docs/api-docs.json`
- Routeهای نسخهٔ API: `/api/v1`

در محیط Local، تولید خودکار سند با `L5_SWAGGER_GENERATE_ALWAYS=true` فعال است. می‌توان سند را دستی تولید کرد:

```sh
php artisan l5-swagger:generate
```

## احراز هویت

Security Scheme با نوع HTTP و `Bearer` برای توکن Personal Access Token سنکتوم تعریف شده است؛ این توکن JWT نیست. در UI دکمهٔ **Authorize** برای واردکردن توکن وجود دارد. Routeهای عمومی در سند Security requirement ندارند؛ عملیات مدیریتی با middleware `auth:sanctum` و `role:admin` مشخص شده‌اند. Login عمومی است و rate limit واقعی آن در صفحهٔ Markdown route توضیح داده شده است.

## محیط Production

Swagger در `local` و `testing` در دسترس است. در سایر محیط‌ها به‌طور پیش‌فرض UI، JSON و assetهای مستندات با پاسخ 404 بسته‌اند. دسترسی در Production فقط با تنظیم صریح زیر فعال می‌شود:

```dotenv
L5_SWAGGER_PRODUCTION_ENABLED=true
```

با فعال‌کردن این گزینه، خود مستندات عمومی می‌شوند؛ پیش از فعال‌سازی، دسترسی را در Reverse Proxy یا Firewall محیط محدود کنید. این تنظیم هیچ محدودیت API را تغییر نمی‌دهد.

## افزودن endpoint و schema

1. Route را در `routes/api/v1.php` بررسی و صفحهٔ Markdown مستقل آن را در `docs/routes/` ایجاد/به‌روز کنید.
2. برای OpenAPI، Attribute `OpenApi\Spec\Operation` متناظر را در فایلی زیر `app/OpenApi/` ثبت کنید؛ این پوشه در پیکربندی اسکن می‌شود. Path، method، tag، پارامترها و مجوز باید از route واقعی گرفته شوند.
3. Request را با Form Request و پاسخ را با Laravel API Resource موجود تطبیق دهید؛ از schema مربوط به عملیات ایجاد یا ویرایش استفاده کنید.
4. Schemaهای Resource و envelopeهای پاسخ در `ApiResourceSchemas.php`, `ApiRequestSchemas.php`, `ApiResponseSchemas.php` و `ApiPaginationSchemas.php` نگهداری می‌شوند؛ قرارداد باید با `ApiBaseController` هم‌خوان بماند.
5. اگر upload است، `multipart/form-data` و فیلدهای Form Request واقعی را بنویسید.
6. تست‌های `SwaggerDocumentationTest` باید پوشش route، Security و schema را بررسی کنند.

## اعتبارسنجی

پس از تغییر Attributes، در ترمینال پروژه اجرا کنید:

```sh
php artisan l5-swagger:generate
php artisan test --filter=SwaggerDocumentationTest
```

در Phase 10 نیز PHP، Composer و `vendor/` در محیط موجود نبود؛ generation و Feature Test اجرا نشدند و `storage/api-docs/api-docs.json` به‌روزرسانی نشده است. شمارش ایستای عملیات جایگزین تولید و آزمون runtime نیست. تا تولید مجدد و اجرای تست، صحت JSON و Feature Testها تأییدشده محسوب نمی‌شود.


## تنظیمات احراز هویت و CORS

توکن Bearer جدید مدیر دارای `expires_at` برابر ۳۰ روز پس از صدور است (قابل تنظیم با `SANCTUM_EXPIRATION` برحسب دقیقه). Sanctum سقف عمر سراسری را برای توکن‌های موجود نیز اعمال می‌کند و انقضای صریح کوتاه‌تر را رعایت می‌کند. در Production، Originهای مجاز از `CORS_ALLOWED_ORIGINS` خوانده می‌شوند؛ مقدار خالی در Production به فهرست خالی و رد همهٔ Originها منجر می‌شود. JSON Swagger در این فاز بازتولید یا اجرای زنده نشده است.

## قیمت‌گذاری Phase 08

عملیات تقویم عمومی، quote، CRUD قیمت روزانه و CRUD بازه سنی با قرارداد واقعی در `Phase08PricingOperations.php` توصیف شده‌اند؛ schemaها در `Phase08PricingSchemas.php` هستند. عملیات و schemaهای نظرات عمومی/مدیریتی در `Phase09ReviewOperations.php` قرار دارند و `HotelReviewResource` اطلاعات تماس را افشا نمی‌کند. برای تأیید artifact، در محیط PHP پروژه `php artisan l5-swagger:generate` و `php artisan test --filter=SwaggerDocumentationTest` لازم است؛ در این فاز اجرا نشدند.

## عملیات FAQ در Phase 10 و گسترش Landing در Phase 11

Attributes حوزه FAQ در `app/OpenApi/FaqOpenApiOperations.php` هستند و schemaهای منبع/پاسخ در `ApiResourceSchemas.php` و `ApiResponseSchemas.php` تعریف شده‌اند. بانک مادر scopeهای شش‌گانه را می‌پذیرد؛ مالک‌های قابل مدیریت Hotel، City، Province، Landing، Article و سایت ثابت‌اند. PATCHها از schema اختیاری جداگانه استفاده می‌کنند؛ ورودی‌ها HTML را رد می‌کنند. دو مسیر عمومی `GET /api/v1/faqs` و `GET /api/v1/provinces/{province}` به‌ترتیب FAQ سایت و جزئیات استان را ارائه می‌کنند.

Schemaهای جدید و تطبیق مسیرها به `SwaggerDocumentationTest` افزوده شدند؛ تولید سند و تست همچنان `NOT_RUN` هستند چون PHP/Composer در محیط موجود نیستند. فایل JSON تولیدشده عمداً بازنویسی نشده است.


## Landing Pages — Phase 11

Attributes و schemaهای Landing در `app/OpenApi/LandingOpenApiOperations.php` قرار دارند و FAQ owner scope در `FaqOpenApiOperations.php` مقدار `landing` را می‌پذیرد. شمار ایستای مورد انتظار پس از این فاز ۱۵۰ route نام‌گذاری‌شده و ۲۲۲ عملیات HTTP شامل HEAD و PUT/PATCHهای هم‌نشین است؛ Route Collection، Swagger generation و تست تطبیق در این محیط اجرا نشده‌اند. فایل JSON تولیدشده عمداً به‌صورت دستی تغییر نکرده و تا اجرای `php artisan l5-swagger:generate` stale محسوب می‌شود.


## Articles و Article Reviews — Phase 12

تعریف schemaها و عملیات Phase 12 در `app/OpenApi/ArticleOpenApiSchemas.php` و `app/OpenApi/ArticleOpenApiOperations.php` است. Routeهای FAQ همان endpointهای قبلی‌اند؛ `scope=article` اکنون در Route، owner whitelist و schema OpenAPI پذیرفته می‌شود. انتظار ایستای جدید Swagger برابر ۱۷۷ route نام‌گذاری‌شده و ۲۶۲ عملیات شامل HEAD و PUT/PATCH است. هیچ‌یک با Route Collection یا تولید runtime در این محیط تأیید نشدند؛ `storage/api-docs/api-docs.json` به‌صورت دستی بازنویسی نشده و ممکن است قدیمی باشد.


## جاذبه‌های گردشگری — Phase 13

عملیات و schemaهای جاذبه در `AttractionOpenApiOperations.php` و `AttractionOpenApiSchemas.php` ثبت شده‌اند؛ tagهای `Public / Attractions` و `Admin / Attractions` افزوده شدند. قرارداد مسیرها در `docs/routes/README.md` فهرست شده است. انتظار ایستای افزوده‌شده ۱۹ route نام‌گذاری‌شده و ۲۸ روش OpenAPI (شامل HEAD و PUT/PATCH) است؛ تولید Swagger و تست مطابقت در محیط PHP این فاز اجرا نشده‌اند (`NOT_RUN`) و فایل JSON تولیدی دستی تغییر نکرده است.
