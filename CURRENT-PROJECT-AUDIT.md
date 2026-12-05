# CURRENT-PROJECT-AUDIT.md

## ۱. Executive Summary

**مبنای ممیزی** مخزن عمومی `ahmaddehestani/hotel-api`، شاخهٔ `master`، در کامیت `a7fbbdbda63c6be90f2cd3ac3499f50713173c66` است. درخت GitHub در این کامیت ۴۰۸ فایل ثبت‌شده دارد و نتیجهٔ دریافت درخت کامل بود. این گزارش وضعیت همین نسخه را توصیف می‌کند. [درخت نسخهٔ ممیزی‌شده](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66)

- **هستهٔ فعلی** API معرفی هتل و داده‌های وابسته است. ورود مدیر و مدیریت نشست، استان، شهر، خیابان، نوع هتل، هتل، امکانات، اتاق، وعده، قوانین، خواندن و مدیریت نظرات، و رسانه در سورس وجود دارند.
- **قیمت‌گذاری هنوز در سورس پیاده نشده است.** برای قیمت پایه، نرخ روزانه، تقویم، قیمت کودک و نفر اضافه جدول یا API پیدا نشد. ظرفیت اضافهٔ اتاق یک فیلد مستقل از قیمت است. ماژول‌های محتوایی مانند مقاله، لندینگ و جاذبه نیز در حد مستندات‌اند.
- **قرارداد API** شامل ۹۸ نام route در `/api/v1` است. مقایسهٔ ایستای سورس route با JSON ثبت‌شدهٔ OpenAPI برای ۱۴۵ جفت method/path، با احتساب `HEAD`، اختلافی نشان نداد. همین مقایسه الزام Bearer برای عملیات مدیریتی را هم تأیید کرد.
- **مهم‌ترین یافتهٔ امنیتی** وجود گذرواژهٔ ثابت در Seeder مدیرِ مخزن عمومی است. مقدار آن در گزارش درج نشده است. اثر روی محیط عملیاتی به اجرای آن Seeder و وضعیت حساب ایجادشده بستگی دارد و `UNKNOWN` است. توکن‌های صادرشده در مسیر عادی ورود نیز در سورس فعلی انقضای تعیین‌شده ندارند.
- **مهم‌ترین محدودیت راستی‌آزمایی** نبود checkout محلی، PHP و Composer در محیط ممیزی است. ۷۵ متد تست تعریف شده‌اند. نتیجهٔ اجرای تست‌ها، وضعیت migrationهای اعمال‌شده و schema دیتابیس زنده `UNKNOWN` است.

## ۲. Git Status

| مورد | نتیجه |
|---|---|
| مخزن | `ahmaddehestani/hotel-api` |
| Remote مشاهده‌شده | `https://github.com/ahmaddehestani/hotel-api.git` |
| شاخهٔ مبنا در GitHub | `master` |
| آخرین کامیت شاخه | `a7fbbdbda63c6be90f2cd3ac3499f50713173c66`، پیام `swagger`، ۳ دسامبر ۲۰۲۶ ساعت ۰۰:۴۰ تهران |
| شاخهٔ جاری روی سیستم مالک | `UNKNOWN` |
| فایل‌های staged، modified و untracked | `UNKNOWN` |
| تغییرات commit‌نشده | `UNKNOWN` |
| اختلاف ahead/behind و tracking remote محلی | `UNKNOWN` |
| دلیل محدودیت محلی | `git rev-parse --show-toplevel` در فضای کاری خطای `not a git repository` داد. |

در درخواست تاریخچه با سقف ۲۰، GitHub هشت کامیت برگرداند. شرح جدول از پیام کامیت‌هاست. [شاخهٔ master](https://github.com/ahmaddehestani/hotel-api/tree/master)

| Hash کوتاه | پیام کامیت | خلاصه |
|---|---|---|
| `a7fbbdbd` | `swagger` | آخرین تغییر با عنوان Swagger |
| `dfb9e8e1` | `swagger` | تغییر قبلی با عنوان Swagger |
| `14d0f709` | `auth fix` | اصلاح مرتبط با احراز هویت |
| `9204c744` | `initial commit` | کامیت با عنوان مقداردهی اولیه |
| `256b43ac` | `everything is ready to run` | آماده‌سازی اعلام‌شده برای اجرا |
| `9775294e` | `uuid add` | افزودن UUID طبق پیام کامیت |
| `10b36c3b` | `ready to use` | آماده‌سازی اعلام‌شده برای استفاده |
| `f569b20f` | `initial bisic structure for repository project` | ساختار پایهٔ اولیه |

[تاریخچهٔ کامیت‌ها](https://github.com/ahmaddehestani/hotel-api/commits/master/)

## ۳. Environment and Dependencies

| مؤلفه | نیازمندی یا تنظیم ثبت‌شده | نسخهٔ قفل‌شده یا نتیجهٔ بررسی |
|---|---|---|
| PHP | `^8.3`، مقدار `config.platform.php` برابر `8.3.0` | PHP در PATH محیط ممیزی نبود. نسخهٔ میزبان پروژه `UNKNOWN` |
| Laravel | `^13.0` | `13.45.0` در lock. نسخهٔ نصب‌شده `UNKNOWN` |
| Composer | ابزار مدیریت وابستگی | دستور `composer` در محیط ممیزی در دسترس نبود |
| PHPUnit | `^12.0` | `12.5.45` در lock. اجرای باینری و نسخهٔ نصب‌شده `UNKNOWN` |
| Artisan | ورودی CLI برنامه، وابسته به PHP و `vendor` | اجرا نشد. وضعیت محیط واقعی `UNKNOWN` |
| MySQL | اتصال پیش‌فرض در `config/database.php` | کلاینت `mysql` در PATH نبود. نسخهٔ سرور، اتصال و سلامت DB `UNKNOWN` |
| FFmpeg و FFprobe | ابزار تحلیل رسانه | هر دو در محیط ممیزی با `7.1.5-0+deb13u1` در دسترس‌اند. دسترسی در میزبان پروژه `UNKNOWN` |

`composer.json` پروژه را با نام `laravel/laravel`، نوع `project`، مجوز MIT، PSR-4 برای `App`، Factories و Seeders، و PSR-4 توسعه برای `Tests` تعریف می‌کند. `minimum-stability` برابر `stable` است و `prefer-stable` فعال است. اسکریپت‌های Composer شامل کشف پکیج، انتشار asset و در ساخت اولیه ایجاد فایل تنظیمات و تولید کلید هستند. هیچ‌یک اجرا نشدند. قفل شامل **۹۵ بستهٔ اجرایی و ۳۶ بستهٔ توسعه** است.

| وابستگی مستقیم | Constraint | نسخهٔ قفل‌شده | کاربرد |
|---|---|---|---|
| Laravel Framework | `^13.0` | `13.45.0` | فریم‌ورک |
| Sanctum | `^4.0` | `4.5.0` | توکن API |
| Spatie Permission | `^8.0` | `8.5.2` | نقش و مجوز |
| Spatie Media Library | `^11.0` | `11.23.15` | پیوست و مجموعه‌های رسانه |
| Spatie Query Builder | `^7.0` | `7.3.5` | ابزار query. فیلترهای مسیرهای بررسی‌شده در Eloquent نوشته شده‌اند |
| L5-Swagger | `^12.0` | `12.0.1` | تولید و ارائهٔ مستندات |
| Guzzle | `^7.2` | `7.17.2` | کلاینت HTTP |
| Tinker | `^3.0` | `3.2.0` | کنسول تعاملی |
| Faker / Pint / Sail | `^1.9.1` / `^1.0` / `^1.18` | `1.24.1` / `1.32.3` / `1.71.0` | دادهٔ تست، قالب‌بندی، محیط توسعه |
| Mockery / Collision / Ignition | `^1.4.4` / `^8.0` / `^2.0` | `1.6.15` / `8.9.6` / `2.12.1` | mock، خروجی CLI و خطای توسعه |
| PHPUnit | `^12.0` | `12.5.45` | تست |
| swagger-php | غیرمستقیم | `7.11.0` | استخراج OpenAPI از Attributes |

Constraintهای PHP بسته‌های قفل‌شده در بررسی ایستا با PHP 8.3 سازگارند. اعلام موفقیت نصب، بررسی platform requirements و اجرای برنامه روی PHP 8.3 در این ممیزی ممکن نبود. `ext-gd` نیازمندی مستقیم است. وابستگی‌های قفل‌شده در مجموع به `json`، `ctype`، `filter`، `hash`، `mbstring`، `openssl`، `session`، `tokenizer`، `fileinfo`، `zlib`، `exif`، `iconv`، `dom`، `libxml`، `pcre`، `xml`، `phar`، `xmlwriter` و `curl` نیاز اعلام کرده‌اند. برای اتصال MySQL و تست SQLite حافظه‌ای، درایورهای PDO متناظر هم در محیط اجرای مربوط لازم‌اند. وضعیت نصب Extensionها `UNKNOWN` است. [composer.json](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/composer.json) · [composer.lock](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/composer.lock)

| تنظیم | پیش‌فرض در سورس |
|---|---|
| Cache | `file` |
| Queue | `sync`. اتصال `database` تعریف شده است |
| Storage | دیسک پیش‌فرض Laravel برابر `local` و دیسک Media Library برابر `public` |
| Timezone | `UTC`. اعتبارسنجی سال شمسی هتل از `Asia/Tehran` استفاده می‌کند |
| Authentication | guard پیش‌فرض `web` با Session و User provider. API مدیر از `auth:sanctum` و `role:admin` استفاده می‌کند |
| Swagger | دسترسی پیش‌فرض در `local` و `testing`. در Production نیازمند فعال‌سازی صریح |
| دلایل عدم قطعیت | تنظیمات مؤثر `.env`، config cache، PHP و وب‌سرور مقصد `UNKNOWN` |

[تنظیمات نسخهٔ ممیزی‌شده](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/config)

## ۴. Documentation Status

| فایل یا گروه | وضعیت و تصمیم ثبت‌شده | تطبیق با سورس |
|---|---|---|
| `AGENTS.md` | در درخت GitHub یافت نشد | دستور این گفتگو جداگانه اعمال شد |
| `README.md` | موجود، README عمومی Laravel | راهنمای اختصاصی `hotel-api` یا فهرست endpointها ارائه نمی‌کند |
| `DECISIONS.md` | موجود، شامل محدودهٔ API، تصمیم‌های هتل، قیمت نمایشی، محتوای گردشگری، کاربر و نشست | بخش نهایی Phase 06 ایجاد استان و نوع هتل را منعکس می‌کند. فهرست راه قدیمی‌تر همان فایل هنوز هر دو را در موارد آینده می‌آورد |
| `IMPLEMENTATION-STATUS.md` | موجود، گزارش چندمرحله‌ای با ماتریس پیاده‌سازی | بخش‌های جدید جغرافیا و Swagger با سورس هم‌سو هستند. برخی ردیف‌های قدیمی، مانند نبود تست اتاق/امکانات، با تست‌های واقعی این کامیت منطبق نیستند |
| `REFERENCE-STYLE.md` | موجود، راهنمای Route، Controller، Form Request، Resource و سبک توسعه | الگوی اصلی در سورس دیده می‌شود. در عمل CRUD غالباً مستقیم با Eloquent و منطق گردش نشست در Service است |
| `HOTEL-API-MASTER-SPEC.md` | در این کامیت یافت نشد | تطبیق این نسخه با فایل بیرون مخزن `UNKNOWN` |
| `PHASE-01-MEDIA-SECURITY.md` | موجود، اعتبارسنجی نوع/حجم از محتوای فایل | `ValidMediaUpload` و تست‌های متناظر موجودند. نتایج گزارش به اجرای تاریخی مربوط‌اند |
| `PHASE-02-PHP-COMPATIBILITY.md` و `PHASE-02B-PHP-COMPATIBILITY-RESULT.md` | موجود، تحلیل تعارض وابستگی و گزارش تغییر lock | نسخه‌های جاری از lock همین کامیت استخراج شدند. گزارش این مراحل جایگزین بررسی runtime نیست |
| `PHASE-03-TESTING-ENVIRONMENT.md` | موجود، جداسازی SQLite، storage و بررسی MySQL | ساختار تست و تنظیمات ایزوله در سورس دیده می‌شوند. اجرای MySQL در این ممیزی تأیید نشد |
| `PHASE-04A-VALIDATION-FIX.md` | موجود، تفاوت اعتبارسنجی create و update | `ApiFormRequest::requiredForCreate()` و تست رگرسیون موجودند |
| `PHASE-04B-API-STANDARDIZATION.md` | موجود، envelope و خطای JSON | `ApiBaseController` و `Exceptions/Handler` قرارداد اصلی را پیاده کرده‌اند |
| `PHASE-05-USERS-AUTH-SESSIONS.md` | موجود، مدیریت محدود حساب و توکن‌های متعلق به مدیر | Controller، Service و تست‌ها موجودند. شمار route/test این گزارش تاریخی است |
| `PHASE-06-GEOGRAPHY-HOTEL-PLAN.md` | موجود، طرح توسعهٔ داده‌های پایه و نگاشت رکوردهای قدیمی | برای تشخیص وضعیت فعلی باید با گزارش تحویل و سورس خوانده شود |
| `PHASE-06-GEOGRAPHY-HOTEL-IMPLEMENTATION.md` | موجود، گزارش استان، شهر، نوع هتل و رسانه | Route و migrationهای متناظر در سورس موجودند. backfill محیط واقعی `UNKNOWN` |
| `PHASE-06.1-SWAGGER-IMPLEMENTATION.md` | موجود، گزارش Attributes، Swagger UI و تست قرارداد | Attributes، تنظیمات، JSON تولیدشده و فایل تست در کامیت موجودند |
| `docs/API-CONVENTIONS.md` | موجود، قرارداد نسخه، header، پاسخ، pagination و خطا | با پیاده‌سازی پایه هم‌سو است |
| `docs/API.md` | موجود، راه‌اندازی، API عمومی/مدیر و فیلترها | مرجع خواندن API است. برای method/path و رفتار دقیق، سورس و ماتریس بخش ۷ مبنا هستند |
| `docs/SWAGGER.md` | موجود، نشانی‌ها، نسخهٔ OpenAPI، Bearer و رفتار محیطی | شمار عملیات و وضعیت Security در JSON ثبت‌شده تأیید شدند. تولید دوبارهٔ سند و تطبیق تمام schemaها در زمان اجرا `UNKNOWN` |
| `docs/data-mapping/` | README و دو قالب CSV برای نگاشت شهر به استان و هتل به نوع | قالب‌ها تصمیم و روند backfill را ثبت می‌کنند. اجرای نگاشت و مقادیر رکوردهای واقعی `UNKNOWN` |
| `docs/routes/` | یک README و ۹۸ صفحهٔ عملیات نام‌دار | برای مطالعهٔ فیلدها و نمونه‌ها مفید است. آزمون ایستای method/path روی JSON ثبت‌شده انجام شد. هم‌خوانی تک‌تک مثال‌های Markdown با پاسخ زمان اجرا `UNKNOWN` |
| OpenAPI | شش فایل PHP در `app/OpenApi` و JSON ثبت‌شده در `storage/api-docs` | `3.1.0`، ۵۳ path و ۱۴۵ عملیات. UI و تولید مجدد اجرا نشدند |

[درخت مستندات](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/docs) · [تعریف‌های OpenAPI](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/OpenApi) · [JSON ثبت‌شده](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/storage/api-docs/api-docs.json)

## ۵. Current Architecture

مسیر درخواست API از `RouteServiceProvider` عبور می‌کند که پیشوند `/api` و گروه `api` را ثبت می‌کند. `routes/api.php` گروه `/v1` را اضافه می‌کند. گروه `api` محدودکنندهٔ نرخ و route model binding دارد. گروه `/admin` پس از login، Sanctum و نقش `admin` را اعمال می‌کند. کنترلرها از Form Request برای ورودی، Eloquent برای query و persistence، و Resource برای serialize کردن خروجی استفاده می‌کنند. تعدادی از مسیرهای وابسته، مانند اتاق و نظر، مالکیت نسبت به هتل را در کنترلر بررسی می‌کنند.

| بخش | وضعیت فعلی |
|---|---|
| Models | ۱۴ مدل Eloquent. روابط متعلق‌بودن، یک‌به‌چند، چندبه‌چند و polymorphic رسانه |
| Controllers | `app/Http/Controllers/Api/V1` و زیردایرکتوری `Admin`، به‌همراه `ApiBaseController` |
| Services | `UserSessionService` برای فهرست و ابطال توکن‌های کاربر جاری |
| Form Requests | ۲۹ فایل، شامل اعتبارسنجی فهرست‌ها، مدیریت کاربر، احراز هویت، آپلود و CRUD. `StoreHotelReviewRequest` مسیر ثبت عمومی ندارد |
| API Resources | ۲۷ فایل. Resourceهای مدیریت و عمومی در چند دامنه از هم جدا شده‌اند |
| Enums، Helpers، Jobs، Events و Listeners دامنه | تعریف مستقل این دسته‌ها در درخت `app` یافت نشد. تنظیم و Provider زیرساختی رویداد/پخش وجود دارد |
| Middlewares | `Http/Kernel` و middlewareهای احراز هویت، Swagger، proxy، CORS، binding، throttle و web/CSRF |
| Policies | نگاشت `AuthServiceProvider` خالی است. stub تولید Policy وجود دارد |
| Providers | `App`، `Auth`، `Broadcast`، `Event`، `Repository` و `Route`. Provider مخزن binding اجرایی ندارد |
| Traits و Repository | `HasUuid` و `BaseRepository`/Interface موجودند. جریان CRUD مسیرهای اصلی مستقیماً از Eloquent استفاده می‌کند |
| Exceptions | `Exceptions/Handler` استثناهای API را به JSON تبدیل می‌کند و headerهای HTTP را حفظ می‌کند |
| Commands | `admin:create` و ابزارهای ساخت scaffold، از جمله `BotCommand` و `DeleteBotCommand` |
| Routes | API نسخه‌دار، web ریشهٔ `/` با view خوشامدگویی، console/channels و مسیرهای پکیج Swagger |
| OpenAPI | تعریف اصلی، عملیات، Request، Resource، پاسخ و Pagination با PHP Attributes |
| Tests | `Feature` و `Unit`، به‌همراه harness دیتابیس و سرویس‌های fake |

**پاسخ API.** موفقیت معمولی `data` و `message` دارد. ایجاد معمولاً `201` است. حذف‌های دامنه معمولاً پاسخ `200` با `data: []` دارند. صفحه‌بندی `data`، `links`، `meta` و `message` دارد. خطاها `message` دارند، خطای validation در `422` دارای `errors` نیز هست و خطای داخلی API با متن عمومی پاسخ داده می‌شود. Handler برای `/api/*` حتی بدون `Accept: application/json` پاسخ JSON در نظر می‌گیرد.

**Validation و فهرست‌ها.** فیلد لازم در ایجاد برای به‌روزرسانی با `sometimes|required` بررسی می‌شود. nullable بودن باید در قاعدهٔ همان فیلد صریح باشد. `page` از ۱ و `per_page` در Request عمومی از ۱ تا ۱۰۰ پذیرفته می‌شود. صفحه‌بندی پیش‌فرض غالباً ۲۰ است و چند endpoint اندازهٔ ثابت دارند. فیلترها عمدتاً `where`، `whereHas` و جست‌وجوی `LIKE` با مقادیر bindشده‌اند. ترتیب در کنترلر تعیین می‌شود. قرارداد sort دلخواه سراسری وجود ندارد. [سورس برنامه](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app) · [Handler](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Exceptions/Handler.php#L31)

## ۶. Database Schema

این جدول‌ها از **۱۸ migration نسخهٔ ممیزی‌شده** استخراج شده‌اند. `?` یعنی nullable، `U` یعنی unique، `I` یعنی index صریح و `TS` یعنی `created_at` و `updated_at` از نوع timestamp nullable. `id` در جدول‌های دارای `$table->id()` یک unsigned BIGINT افزایشی و PK است. `FK`های `foreignId` نیز unsigned BIGINT هستند. ستون‌هایی که `?` یا default ندارند، در migration با nullable/default صریح تعریف نشده‌اند. ایندکس ضمنی هر FK به رفتار DB وابسته است.

| جدول و هدف | ستون‌ها، کلیدها و رفتار حذف |
|---|---|
| `users`، حساب‌ها | `id`، `name` و `email` و `password` string، `email` U، `email_verified_at` timestamp?، `remember_token` string(100)?، TS |
| `password_reset_tokens`، زیرساخت بازیابی | `email` string PK، `token` string، `created_at` timestamp?؛ بدون FK |
| `failed_jobs`، خطای صف | `id`، `uuid` string U، `connection` و `queue` text، `payload` و `exception` longText، `failed_at` timestamp با default زمان جاری |
| `personal_access_tokens`، توکن Sanctum | `id`، `tokenable_type` string و `tokenable_id` unsigned BIGINT با I مرکب، `name` string، `token` string(64) U، `abilities` text?، `last_used_at` و `expires_at` timestamp?، TS؛ رابطهٔ polymorphic بدون FK فیزیکی |
| `permissions`، تعریف مجوز | `id`، `name` و `guard_name` string، U مرکب روی این دو، TS |
| `roles`، تعریف نقش | `id`، `name` و `guard_name` string، U مرکب روی این دو، TS؛ `teams=false` در تنظیم سورس |
| `model_has_permissions`، مجوز مدل | `permission_id` FK با cascade، `model_id` unsigned BIGINT، `model_type` string؛ PK مرکب هر سه و I روی `(model_id, model_type)` |
| `model_has_roles`، نقش مدل | `role_id` FK با cascade، `model_id` unsigned BIGINT، `model_type` string؛ PK مرکب هر سه و I روی `(model_id, model_type)` |
| `role_has_permissions`، مجوز نقش | `permission_id` و `role_id` FK با cascade، PK مرکب |
| `provinces`، استان | `id`، `name` string(150)، `slug` string(180) U، `description` text?، `sort_order` unsigned INT پیش‌فرض ۰، TS و I `(sort_order,name)` |
| `cities`، شهر | `id`، `name` و `slug` string، `slug` U، `province_id` FK? با restrict، `description` و `short_description` text?، `is_featured_homepage` و `is_featured_blog` boolean پیش‌فرض false، `homepage_sort_order` و `blog_sort_order` unsigned INT پیش‌فرض ۰، TS؛ I روی `(province_id,name)` و هر جفت پرچم/ترتیب |
| `streets`، خیابان | `id`، `city_id` FK با cascade، `name` string، TS؛ U روی `(city_id,name)` و `(city_id,id)` برای FK مرکب هتل |
| `hotel_types`، نوع هتل | `id`، `name` string(150)، `slug` string(180) U، `is_active` boolean پیش‌فرض true، `sort_order` unsigned INT پیش‌فرض ۰، TS و I `(is_active,sort_order,name)` |
| `hotels`، رکورد هتل | `id`، `city_id` FK با restrict، `hotel_type_id` FK? با restrict، `street_id` unsigned BIGINT? با FK مرکب `(city_id,street_id)` به `streets(city_id,id)` و restrict؛ `name` و `slug` string، `slug` U، `description` mediumText?، `full_name` string(255)?، `short_description` string(500)?، `address` text?، `star_rating` unsigned TINYINT?، `year_built`/`year_renovated`/`floor_count` unsigned SMALLINT?، `total_rooms` unsigned INT?، `check_in_time`/`check_out_time` TIME?، `sort_order` unsigned INT پیش‌فرض ۰، `is_hunt`/`is_active`/`is_published` boolean پیش‌فرض false و TS؛ I روی `(city_id,street_id)`، `is_hunt`، `(is_active,is_published)`، `star_rating` و `(is_active,is_published,is_hunt,sort_order,name)` |
| `amenity_categories`، دستهٔ امکانات | `id`، `name` و `slug` string، `slug` U، `sort_order` unsigned SMALLINT پیش‌فرض ۰، TS |
| `amenities`، امکان | `id`، `amenity_category_id` FK با restrict، `name` و `slug` string، `slug` U، TS و I `(amenity_category_id,name)` |
| `rooms`، اتاق | `id`، `hotel_id` FK با cascade، `name` string، `description` text?، `base_capacity` unsigned SMALLINT، `extra_capacity` unsigned SMALLINT پیش‌فرض ۰، TS و I `(hotel_id,name)` |
| `room_meal_plans`، وعدهٔ اتاق | `id`، `room_id` FK با cascade، `name` string، `description` text?، TS و U `(room_id,name)` |
| `amenity_hotel`، اتصال امکانات هتل | `hotel_id` و `amenity_id` FK با cascade، PK مرکب |
| `amenity_room`، اتصال امکانات اتاق | `amenity_id` و `room_id` FK با cascade، PK مرکب |
| `gallery_categories`، دستهٔ گالری | `id`، `name` و `slug` string، `slug` U، `sort_order` unsigned SMALLINT پیش‌فرض ۰، TS |
| `media`، رسانه | `id`، `model_type` string و `model_id` unsigned BIGINT با I مرکب polymorphic، `uuid` UUID? و U، `collection_name`/`name`/`file_name`/`disk` string، `mime_type` و `conversions_disk` string?، `size` unsigned BIGINT، `manipulations`/`custom_properties`/`generated_conversions`/`responsive_images` JSON، `order_column` unsigned INT? با I، `gallery_category_id` FK? با `SET NULL`، TS |
| `hotel_policies`، قوانین هتل | `id`، `hotel_id` FK با cascade، `title` string، `body` text، `sort_order` unsigned SMALLINT پیش‌فرض ۰، TS و I `(hotel_id,sort_order)` |
| `hotel_reviews`، نظرات هتل | `id`، `hotel_id` FK با cascade، `author_name` string، `rating` unsigned TINYINT، `body` text، `is_approved` boolean پیش‌فرض false، `manager_reply` text?، `manager_replied_at` timestamp?، TS و I `(hotel_id,is_approved)` |

**مدل‌ها و روابط.** `Province → City → Street/Hotel` مسیر اصلی جغرافیاست. `HotelType → Hotel` مستقل است. `Hotel → Room → RoomMealPlan` رابطهٔ یک‌به‌چند است. `AmenityCategory → Amenity` و دو pivot امکانات، هتل و اتاق را پوشش می‌دهند. `Hotel` به قوانین، نظرات و رسانهٔ گالری وصل است. `approvedReviews()` رابطهٔ فیلترشده است و accessor میانگین امتیاز از آن استفاده می‌کند. `GalleryMedia` به دستهٔ گالری وصل است. هتل، شهر و استان روابط polymorphic برای تصویر شاخص دارند و هتل برای ویدیوی معرفی هم collection مستقل دارد.

**Castها و دادهٔ اولیه.** castهای اصلی شامل boolean پرچم‌های انتشار و Featured، integer ظرفیت/سال/ترتیب/امتیاز، `datetime` زمان پاسخ نظر و تأیید ایمیل، و `hashed` گذرواژه هستند. تنها factory ثبت‌شده `UserFactory` است. `DatabaseSeeder` و `AdminUserSeeder` وجود دارند. دستور تعاملی `admin:create` مسیر دیگری برای ساخت مدیر اول دارد. Seeder مدیر گذرواژهٔ ثابت دارد و اجرای تاریخی آن `UNKNOWN` است.

**تفاوت طراحی و دیتابیس واقعی.** `cities.province_id` در DB nullable است، ولی `CityRequest` استان را برای ساخت شهر جدید لازم می‌داند. این با امکان نگه‌داری شهرهای قدیمی بدون backfill هم‌سو است. جدول `password_reset_tokens` و تنظیم broker به‌تنهایی مسیر بازیابی رمز ایجاد نمی‌کنند. جدول‌های `jobs` و `job_batches` در migrationها دیده نشدند. وضعیت `migrations`، نسخهٔ MySQL، schema واقعی، رکوردهای نگاشت‌نشده و constraintهای اعمال‌شده همگی `UNKNOWN` هستند. [Migrationها](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/database/migrations) · [Modelها](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Models)

## ۷. Complete API Inventory

تمام URIهای این بخش زیر `/api/v1` هستند. Laravel برای هر `GET`، `HEAD` هم ثبت می‌کند. نتیجهٔ شمارش **۱۲ نام عمومی و ۸۶ نام زیر `/admin`** است. از ۸۶ نام مدیریتی، login عمومی است و ۸۵ نام دیگر `auth:sanctum` و `role:admin` دارند. گروه `api` محدودیت ۶۰ درخواست در دقیقه دارد و login محدودیت مجزای ۵ درخواست در دقیقه. مطابقت Swagger در این بخش به **method/path و الزام Bearer در JSON ثبت‌شده** اشاره دارد. آزمون اجراشدهٔ قرارداد runtime در دسترس نیست.

### عمومی

نام‌ها با پیشوند `api.v1.` خوانده شوند. `P` پاسخ صفحه‌بندی‌شده و `D` پاسخ معمولی `data/message` است. `q` جست‌وجوی متنی است. URIهای دارای `{x:slug}` از slug برای binding استفاده می‌کنند.

| Method و URI | نام | Controller@Method | Request و ورودی اصلی | Resource و پاسخ | تست تعریف‌شدهٔ مرتبط |
|---|---|---|---|---|---|
| `GET /health` | `health` | Closure | — | D، `status: ok` | `ApiExceptionResponseTest` |
| `GET /cities` | `cities.index` | `CityController@index` | `PublicCityIndexRequest`، `q`، pagination و دو پرچم Featured | P `CityResource`، نام یا ترتیب Featured متناظر و بعد نام | `GeographyApiTest`، `GeographyHotelMasterDataApiTest` |
| `GET /cities/{city:slug}` | `cities.show` | `CityController@show` | slug | D `CityDetailResource` | `GeographyHotelMasterDataApiTest` |
| `GET /cities/{city:slug}/streets` | `cities.streets` | `CityController@streets` | `PublicIndexRequest`، `q` و pagination | P `StreetResource`، نام | `GeographyApiTest` |
| `GET /provinces` | `provinces.index` | `ProvinceController@index` | `PublicIndexRequest`، `q` و pagination | P `ProvinceResource`، ترتیب و نام | `GeographyHotelMasterDataApiTest` |
| `GET /provinces/{province:slug}/cities` | `provinces.cities.index` | `ProvinceController@cities` | `PublicIndexRequest`، `q` و pagination | P `CityResource`، محدود به استان | `GeographyHotelMasterDataApiTest` در سطح دامنه |
| `GET /hotel-types` | `hotel-types.index` | `HotelTypeController@index` | `PublicIndexRequest`، `q` و pagination | P `HotelTypeResource`، نوع فعال، ترتیب و نام | `GeographyHotelMasterDataApiTest` |
| `GET /amenity-categories` | `amenity-categories.index` | `AmenityCategoryController@index` | `PublicIndexRequest`، `q` و pagination | P `AmenityCategoryResource` | `AmenityApiTest` |
| `GET /amenities` | `amenities.index` | `AmenityController@index` | `PublicAmenityIndexRequest`، `category_id`، `q` و pagination | P `AmenityResource` | `AmenityApiTest` |
| `GET /hotels` | `hotels.index` | `HotelController@index` | `PublicHotelIndexRequest`، `q`، `city_id`، `hotel_type_id` فعال، `is_hunt`، نام دقیق `meal_plan` و pagination | P `HotelListResource`، هتل فعال و منتشر، `is_hunt DESC` سپس `sort_order,name` | `HotelApiTest`، `GeographyHotelMasterDataApiTest` |
| `GET /hotels/{hotel:slug}` | `hotels.show` | `HotelController@show` | slug | D `HotelResource`، جزئیات هتل فعال و منتشر، روابط و میانگین نظر تأییدشده | `HotelApiTest`، `GeographyHotelMasterDataApiTest` |
| `GET /hotels/{hotel:slug}/reviews` | `hotels.reviews.index` | `HotelReviewController@index` | `PublicPaginationRequest` و slug | P `HotelReviewResource`، نظرات تأییدشدهٔ هتل قابل نمایش | `HotelReviewApiTest` |

### مدیریت

پیشوند URI این جدول‌ها `/api/v1/admin` و پیشوند نام‌ها `api.v1.admin.` است. همهٔ کنترلرهای این قسمت در namespace `Api\V1\Admin` هستند. به‌جز login، مجوز مشترک نقش `admin` است. برای مسیرهای فرزند، شناسهٔ والد/فرزند و محدودیت مالکیت بیان‌شده در ردیف هم اعمال می‌شود.

| Method و URI | نام | Controller@Method | Request و ورودی اصلی | Resource و پاسخ | تست مرتبط |
|---|---|---|---|---|---|
| `POST /auth/login` | `auth.login` | `AuthController@login` | `AdminLoginRequest`، ایمیل، رمز، نام اختیاری دستگاه | D، Bearer خام، نوع توکن، `AdminUserResource` | `AdminAuthenticationTest` |
| `POST /auth/logout` | `auth.logout` | `AuthController@logout` | توکن جاری | D خالی، حذف توکن جاری | `AdminAuthenticationTest` |
| `GET /auth/me` | `auth.me` | `AuthController@me` | توکن جاری | D `AdminUserResource` | `AdminAuthenticationTest` |
| `GET /auth/sessions` | `auth.sessions.index` | `AuthController@sessions` | `page`، اندازهٔ ثابت ۲۰ | P `SessionResource`، متعلق به مدیر جاری، شناسه نزولی | `AdminUserSessionManagementTest` |
| `DELETE /auth/sessions/{session}` | `auth.sessions.destroy` | `AuthController@revokeSession` | شناسهٔ توکن متعلق به کاربر جاری | D خالی، ۴۰۴ برای نشست خارج از scope | `AdminUserSessionManagementTest` |
| `POST /auth/logout-all` | `auth.logout-all` | `AuthController@logoutAll` | توکن جاری | D خالی، حذف همهٔ توکن‌های همان کاربر | `AdminUserSessionManagementTest` |
| `GET /users` | `users.index` | `UserController@index` | `AdminUserIndexRequest`، `q` روی نام/ایمیل و pagination | P `AdminUserResource`، نام و شناسه | `AdminUserSessionManagementTest` |
| `POST /users` | `users.store` | `UserController@store` | `AdminUserRequest`، نام، ایمیل یکتا، رمز حداقل ۱۲ و تأیید | D/201 `AdminUserResource`، حساب عادی | `AdminUserSessionManagementTest` |
| `GET /users/{user}` | `users.show` | `UserController@show` | شناسهٔ کاربر | D `AdminUserResource` | `AdminUserSessionManagementTest` |
| `PATCH /users/{user}` | `users.update` | `UserController@update` | `AdminUserRequest`، نام و ایمیل | D `AdminUserResource` | `AdminUserSessionManagementTest` |

**مسیرهای Resource.** برای هر ردیف، الگوی کامل چنین است. `GET /collection → .index`، `POST /collection → .store`، `GET /collection/{id} → .show`، `PUT|PATCH /collection/{id} → .update` و `DELETE /collection/{id} → .destroy`. پیشوند نام همان نام collection در جدول است. method کنترلر برابر پسوند نام است. `PUT` و `PATCH` در این گروه یک نام مشترک دارند. برای `hotels` مسیر `destroy` ثبت نشده است. show/store/update از Resource همان ردیف و پاسخ D استفاده می‌کنند، store برابر ۲۰۱ است و destroy خروجی خالی دارد.

| Collection و پارامتر | Controller | Request، فیلتر و ورودی | Resource | تست مرتبط |
|---|---|---|---|---|
| `cities/{city}` | `CityController` | index `PublicIndexRequest`، `q` و صفحه؛ نوشتن `CityRequest` با استان، نام، slug، توضیح و دو تنظیم Featured | `AdminCityResource` | `GeographyApiTest`، `GeographyHotelMasterDataApiTest`، `FormRequestUpdateValidationTest` |
| `provinces/{province}` | `ProvinceController` | index `PublicIndexRequest`؛ نوشتن `ProvinceRequest` با نام، slug، توضیح و ترتیب | `AdminProvinceResource` | `GeographyHotelMasterDataApiTest` |
| `hotel-types/{hotel_type}` | `HotelTypeController` | index `PublicIndexRequest`؛ نوشتن `HotelTypeRequest` با نام، slug، فعال و ترتیب | `AdminHotelTypeResource` | `GeographyHotelMasterDataApiTest` |
| `streets/{street}` | `StreetController` | index `AdminStreetIndexRequest` با `city_id` و `q`؛ نوشتن `StreetRequest` با شهر و نام | `AdminStreetResource` | `GeographyApiTest`، `FormRequestUpdateValidationTest` |
| `amenity-categories/{amenity_category}` | `AmenityCategoryController` | index `PublicIndexRequest`؛ نوشتن `AmenityCategoryRequest` با نام، slug، ترتیب | `AmenityCategoryResource` | `AmenityApiTest`، `FormRequestUpdateValidationTest` |
| `amenities/{amenity}` | `AmenityController` | index `PublicAmenityIndexRequest` با `category_id` و `q`؛ نوشتن `AmenityRequest` با دسته، نام، slug | `AmenityResource` | `AmenityApiTest`، `FormRequestUpdateValidationTest` |
| `hotels/{hotel}` | `HotelController` | index `AdminHotelIndexRequest` با `q`، `city_id` و پرچم‌های hunt/active/published، به‌ترتیب نام؛ نوشتن `HotelRequest` با شهر/خیابان/نوع، مشخصات، وضعیت، ساعت ورود و خروج و `amenity_ids` | `AdminHotelResource` | `HotelApiTest`، `GeographyHotelMasterDataApiTest`، `FormRequestUpdateValidationTest` |

**مسیرهای وابسته.** در ردیف‌های CRUD شش‌عملیاتی، همان ترتیب index/store/show/update/destroy بالا برقرار است و `PATCH` نام مستقل `.patch` دارد. «تست مرتبط» یعنی تست دامنه یا مسیر در سورس موجود است. این عبارت پوشش تک‌تک branchها یا عملیات گروهی را اثبات نمی‌کند.

| URI زیر `/admin` و عملیات | نام یا پیشوند نام | Controller و method | Request، ورودی و پاسخ | تست مرتبط |
|---|---|---|---|---|
| `POST/DELETE /provinces/{province}/featured-image` | `provinces.featured-image.store/destroy` | `PresentationMediaController@provinceImage/deleteProvinceImage` | `AdminPresentationMediaRequest`، multipart `file` تصویر؛ `MediaResource`/201 یا D خالی | پوشش رفتاری مستقل در suiteهای فهرست‌شده `UNKNOWN` |
| `POST/DELETE /cities/{city}/featured-image` | `cities.featured-image.store/destroy` | `PresentationMediaController@cityImage/deleteCityImage` | همان الگوی تصویر | upload در `GeographyHotelMasterDataApiTest` |
| `POST/DELETE /hotels/{hotel}/featured-image` | `hotels.featured-image.store/destroy` | `PresentationMediaController@hotelImage/deleteHotelImage` | همان الگوی تصویر | Rule مشترک با تست گالری؛ تست مستقل مسیر `UNKNOWN` |
| `POST/DELETE /hotels/{hotel}/intro-video` | `hotels.intro-video.store/destroy` | `PresentationMediaController@hotelVideo/deleteHotelVideo` | همان الگو با نوع ویدیو | Rule مشترک؛ تست مستقل مسیر `UNKNOWN` |
| شش عملیات `/hotels/{hotel}/rooms[/{room}]` | `hotels.rooms.*` | `HotelRoomController@index/store/show/update/destroy` | `RoomRequest` با نام، توضیح، ظرفیت پایه/اضافه و امکانات در نوشتن. `RoomResource`، per-page ثابت ۲۰ و ترتیب شناسه در index | `HotelRoomApiTest` |
| شش عملیات `/hotels/{hotel}/rooms/{room}/meal-plans[/{mealPlan}]` | `hotels.rooms.meal-plans.*` | `RoomMealPlanController@index/store/show/update/destroy` | `RoomMealPlanRequest` با نام و توضیح. `AdminRoomMealPlanResource`، اندازهٔ ثابت ۲۰ و ترتیب شناسه | `HotelRoomApiTest` |
| `POST/DELETE /hotels/{hotel}/amenities/{amenity}` | `hotels.amenities.attach/detach` | `HotelAmenityController@attachHotel/detachHotel` | شناسهٔ هتل و امکان؛ D `AmenityResource` یا D خالی | `AmenityApiTest` |
| `POST/DELETE /hotels/{hotel}/rooms/{room}/amenities/{amenity}` | `hotels.rooms.amenities.attach/detach` | `HotelAmenityController@attachRoom/detachRoom` | شناسه‌ها و تعلق اتاق به هتل؛ D `AmenityResource` یا D خالی | `AmenityApiTest` |
| شش عملیات `/hotels/{hotel}/policies[/{policy}]` | `hotels.policies.*` | `HotelPolicyController@index/store/show/update/destroy` | `HotelPolicyRequest` با عنوان، متن و ترتیب. `AdminHotelPolicyResource`، اندازهٔ ثابت ۵۰ و ترتیب `sort_order,id` | `HotelPolicyApiTest` |
| شش عملیات `/hotels/{hotel}/gallery/categories[/{category}]` | `hotels.gallery.categories.*` | `HotelGalleryController@categories/storeCategory/showCategory/updateCategory/destroyCategory` | `GalleryCategoryRequest` با نام، slug، ترتیب. `AdminGalleryCategoryResource`، collection بدون pagination، ترتیب/نام. دسته‌ها سراسری‌اند | پوشش قرارداد Swagger؛ پوشش رفتاری مستقل CRUD دسته `UNKNOWN` |
| `GET /hotels/{hotel}/gallery/media` | `hotels.gallery.media.index` | `HotelGalleryController@index` | `page`، اندازهٔ ثابت ۳۰ و ترتیب `order_column,id` | `GalleryMediaResource` در P؛ پوشش رفتاری مستقل `UNKNOWN` |
| `POST /hotels/{hotel}/gallery/media` | `hotels.gallery.media.store` | `HotelGalleryController@store` | `AdminGalleryUploadRequest`، multipart `file` و `gallery_category_id`؛ D/201 `GalleryMediaResource` | `HotelGalleryUploadSecurityTest` |
| `PUT /hotels/{hotel}/gallery/media/order` | `hotels.gallery.media.reorder` | `HotelGalleryController@reorder` | `AdminGalleryReorderRequest` با `media[].id` و `media[].sort_order`، کنترل تعلق به هتل؛ D collection `GalleryMediaResource` | پوشش قرارداد Swagger؛ اجرای مستقل `UNKNOWN` |
| `DELETE /hotels/{hotel}/gallery/media/{media}` | `hotels.gallery.media.destroy` | `HotelGalleryController@destroy` | شناسهٔ رسانه و تعلق به گالری هتل؛ D خالی | پوشش قرارداد Swagger؛ اجرای مستقل `UNKNOWN` |
| `GET /hotels/{hotel}/reviews` | `hotels.reviews.index` | `HotelReviewController@index` | `AdminHotelReviewIndexRequest`، `is_approved` و صفحه؛ P `AdminHotelReviewResource` | `HotelReviewApiTest` |
| `PATCH /hotels/{hotel}/reviews/{review}` | `hotels.reviews.update` | `HotelReviewController@update` | `UpdateHotelReviewRequest`، `is_approved` و `manager_reply` nullable؛ D `AdminHotelReviewResource` | `HotelReviewApiTest` |

Swagger UI در `/api/documentation` و JSON در `/docs` تعریف شده‌اند و بخشی از شمار مسیرهای دامنهٔ `/api/v1` نیستند. مسیر وب `/`، view پیش‌فرض خوشامدگویی را برمی‌گرداند. فهرست نهایی routeهای ثبت‌شده توسط پکیج‌ها در runtime `UNKNOWN` است. [routes/api/v1.php](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/routes/api/v1.php) · [صفحهٔ مستقل هر route](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/docs/routes)

## ۸. Module Implementation Status

`IMPLEMENTED` یعنی جریان عملیاتی متناظر در سورس موجود است. `PARTIAL` یعنی بخشی از دامنه قابل مشاهده است. `DOCUMENTED_ONLY` یعنی مسیر، ذخیره‌سازی یا منطق اجرایی برای قابلیت پیدا نشد و نیاز در مستندات مخزن آمده است. وضعیت اجرا و انطباق با نیاز نهایی برای همهٔ ماژول‌ها جداگانه ارزیابی می‌شود.

| # | ماژول | وضعیت | شواهد، رفتار و بخش باقی‌مانده |
|---:|---|---|---|
| ۱ | Authentication و مدیریت مدیر | `PARTIAL` | `User`، `AuthController`، `UserController`، `UserSessionService`، جداول User/Role/Token. ورود، خروج، `me`، ابطال نشست و مدیریت محدود حساب موجود. تغییر رمز، reset، مدیریت نقش از API و انقضای مشخص ورود موجود نیستند. `AdminAuthenticationTest` و `AdminUserSessionManagementTest` |
| ۲ | استان‌ها | `IMPLEMENTED` | `Province`/`provinces`، CRUD مدیر، لیست عمومی و شهرهای استان؛ تصویر شاخص. نگاشت رکورد قدیمی در DB `UNKNOWN`. `GeographyHotelMasterDataApiTest` |
| ۳ | شهرها | `IMPLEMENTED` | `City`/`Street`، CRUD مدیر، فهرست/جزئیات عمومی، خیابان‌ها، تصویر و دو ترتیب Featured. `GeographyApiTest` و MasterData |
| ۴ | انواع هتل | `IMPLEMENTED` | `HotelType`/`hotel_types`، CRUD مدیر و لیست عمومی نوع فعال. انتساب داده‌های قدیمی `UNKNOWN`. MasterData |
| ۵ | هتل‌ها | `IMPLEMENTED` | `Hotel`/`hotels`، ایجاد/ویرایش/نمایش مدیریت و معرفی عمومی. active و published شرط نمایش است. حذف مدیریتی و API قیمت وجود ندارند. `HotelApiTest` و MasterData |
| ۶ | امکانات هتل | `IMPLEMENTED` | `Amenity`/`AmenityCategory` و `amenity_hotel`. CRUD، فهرست عمومی و attach/detach. `AmenityApiTest` |
| ۷ | اتاق‌ها | `IMPLEMENTED` | `Room`/`rooms`، CRUD مدیر با ظرفیت و scope هتل، نمایش در جزئیات هتل. `HotelRoomApiTest` |
| ۸ | امکانات اتاق | `IMPLEMENTED` | `amenity_room`، `HotelAmenityController` و `RoomRequest`. اتصال، قطع اتصال و sync ورودی اتاق. `AmenityApiTest` |
| ۹ | وعده‌های غذایی | `IMPLEMENTED` | `RoomMealPlan` و `room_meal_plans`، CRUD زیر اتاق، نام یکتا در اتاق و فیلتر هتل بر اساس نام وعده. `HotelRoomApiTest` |
| ۱۰ | قیمت پایه | `DOCUMENTED_ONLY` | `DECISIONS.md` قیمت پایه را نمایشی می‌داند. جدول، API و تست پیدا نشد |
| ۱۱ | قیمت‌گذاری روزانه | `DOCUMENTED_ONLY` | سند آن را منبع قیمت اقامت می‌داند. جدول، API و تست پیدا نشد |
| ۱۲ | تقویم قیمت | `DOCUMENTED_ONLY` | واحد، تقویم و رفتار تاریخ بدون نرخ تصمیم بازند. جدول، API و تست پیدا نشد |
| ۱۳ | قیمت نفر اضافه | `DOCUMENTED_ONLY` | `extra_capacity` ظرفیت است. ستون/منطق/جدول قیمت و تست وجود ندارد |
| ۱۴ | قیمت کودکان و بازه‌های سنی | `DOCUMENTED_ONLY` | نیاز در roadmap آمده است. جدول، API و تست یافت نشد |
| ۱۵ | قوانین هتل | `IMPLEMENTED` | `HotelPolicy`/`hotel_policies`، CRUD مرتب زیر هتل و نمایش در جزئیات عمومی. `HotelPolicyApiTest` |
| ۱۶ | نظرات و امتیازدهی | `PARTIAL` | `HotelReview`/`hotel_reviews`، خواندن نظر تأییدشده، میانگین عمومی، moderation و پاسخ مدیر. Request ثبت عمومی موجود است. مسیر ثبت عمومی وجود ندارد. `HotelReviewApiTest` |
| ۱۷ | FAQ | `DOCUMENTED_ONLY` | سؤال مادر ثابت و سؤال اختصاصی هتل مستندند. مدل، جدول، route و تست پیدا نشد |
| ۱۸ | مقالات و دسته‌بندی‌ها | `DOCUMENTED_ONLY` | الزام مقاله و ارتباط چندگانه با هتل و لندینگ ثبت شده است. مدل، جدول، route و تست پیدا نشد |
| ۱۹ | نظرات مقالات | `NOT_IMPLEMENTED` | مدل، جدول، route و تست اختصاصی پیدا نشد. قرارداد مستقل قابل راستی‌آزمایی در مستندات این کامیت `UNKNOWN` |
| ۲۰ | لندینگ‌ها و دسته‌بندی‌ها | `DOCUMENTED_ONLY` | نیاز محتوایی و ارتباط با مقاله ثبت شده است. مدل، جدول، route و تست پیدا نشد |
| ۲۱ | جاذبه‌های گردشگری | `DOCUMENTED_ONLY` | در roadmap آمده است. مدل، جدول، route و تست پیدا نشد |
| ۲۲ | SEO | `DOCUMENTED_ONLY` | SEO در تصمیم‌های محتوا و roadmap آمده است. دادهٔ مستقل SEO، API یا تست پیدا نشد |
| ۲۳ | Slug و Redirect | `PARTIAL` | slug یکتا و route binding عمومی برای هتل/شهر/استان و slug داده‌های پایه موجود است. redirect پس از تغییر slug، تاریخچه و جدول نگاشت پیدا نشد. تست‌های Geography/Hotel |
| ۲۴ | بنرها | `DOCUMENTED_ONLY` | در roadmap محتوا ثبت شده است. جدول، route و تست پیدا نشد |
| ۲۵ | استوری‌ها | `DOCUMENTED_ONLY` | استوری تصویری/ویدیویی صفحهٔ اصلی در تصمیم‌ها ثبت شده است. ویدیوی معرفی هتل قابلیت جداگانه‌ای است. جدول، route و تست استوری پیدا نشد |
| ۲۶ | تنظیمات سایت | `NOT_IMPLEMENTED` | `.php`های `config` تنظیمات زیرساخت‌اند. مدل/جدول/پنل API و تست تنظیمات محتوایی سایت پیدا نشد |
| ۲۷ | تماس با ما | `DOCUMENTED_ONLY` | ماژول پیام مستقل در تصمیم‌ها آمده است. ذخیره، ارسال، مدیریت و تست پیدا نشد |
| ۲۸ | آمار بازدید | `DOCUMENTED_ONLY` | تعریف بازدید و retention تصمیم بازند. جدول ثبت، Job، API و تست پیدا نشد |
| ۲۹ | صفحهٔ اصلی | `PARTIAL` | Featured شهر و hunt هتل در APIهای موجود قابل استفاده‌اند. endpoint تجمیعی، بنر و استوری وجود ندارند. MasterData و `HotelApiTest` بخش‌های موجود را بررسی می‌کنند |
| ۳۰ | جست‌وجو و Autocomplete | `PARTIAL` | `q` در فهرست‌های دامنه اعمال می‌شود. مسیر autocomplete یا جست‌وجوی سراسری وجود ندارد. `HotelApiTest`، `GeographyApiTest` و `AdminUserSessionManagementTest` |
| ۳۱ | Sitemap و robots.txt | `PARTIAL` | `public/robots.txt` ایستا با `Disallow` خالی وجود دارد. sitemap، generator، route و تست مرتبط پیدا نشد |
| ۳۲ | فایل‌ها و رسانه‌ها | `IMPLEMENTED` | `media`، `gallery_categories`، Spatie Media Library، upload/delete، ترتیب گالری و رسانهٔ شاخص. `HotelGalleryUploadSecurityTest` و MasterData. جداسازی دستهٔ گالری در سطح هتل و تحلیل کامل codec ویدیو در سورس موجود نیست |
| ۳۳ | امنیت و زیرساخت | `PARTIAL` | Auth، role، throttle، handler، Swagger و validation رسانه وجود دارند. انقضای توکن، Seeder ثابت، DB Queue و تأیید محیط Production بازند. تست‌های Auth، Exception، Upload و Swagger موجودند |

[تصمیم‌های پروژه](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/DECISIONS.md) · [فهرست تست‌ها](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/tests)

## ۹. Testing Status

از روی تعریف متدها **۷۴ تست Feature در ۱۴ فایل و یک تست Unit نمونه** شمارش شد.

| فایل Feature | تعداد | سناریوهای موجود |
|---|---:|---|
| `AdminAuthenticationTest` | ۵ | ورود با Bearer واقعی، رمز نادرست، کاربر عادی، throttle، خروج و مجوز |
| `AdminUserSessionManagementTest` | ۸ | CRUD محدود حساب، hash و عدم افشا، منع تغییر نقش و رمز، scope نشست، خروج همه و توکن منقضی |
| `AmenityApiTest` | ۴ | ساخت و فهرست، دستهٔ درحال استفاده، اتصال و scope |
| `ApiExceptionResponseTest` | ۷ | envelope، خطای API، header، احراز، preflight و خطای عام |
| `ExampleTest` | ۱ | نمونهٔ پاسخ وب |
| `FormRequestUpdateValidationTest` | ۳ | POST لازم، PATCH جزئی، null/unique/FK |
| `GeographyApiTest` | ۴ | شهر، خیابان، search/page و محدودیت حذف |
| `GeographyHotelMasterDataApiTest` | ۴ | استان و نوع هتل، Featured شهر، دادهٔ هتل، آپلود تصویر شهر |
| `HotelApiTest` | ۴ | وضعیت انتشار، خیابان متعلق به شهر، فیلترها، امتیاز و sort نامجاز |
| `HotelGalleryUploadSecurityTest` | ۱۸ | نوع و حجم، فایل واقعی و نامعتبر، مجوز، عدم ذخیرهٔ فایل ردشده |
| `HotelPolicyApiTest` | ۲ | CRUD/ترتیب و scope هتل |
| `HotelReviewApiTest` | ۳ | نظرات تأییدشده، moderation، پاسخ مدیر و scope |
| `HotelRoomApiTest` | ۳ | ظرفیت، اتاق و وعدهٔ غذایی و scope |
| `SwaggerDocumentationTest` | ۸ | دسترسی UI، Production، OpenAPI 3.1، route/method/security، schema و عدم وجود secrets محیطی در JSON |

`phpunit.xml` محیط `testing`، SQLite `:memory:` با FK فعال، URL دیتابیس خالی، Cache و Session آرایه‌ای، Queue همگام و Mail آرایه‌ای را force می‌کند. `Tests\TestCase` شرایط SQLite را assert می‌کند، Storage محلی و عمومی را به مسیر موقت یکتا می‌برد و سرویس‌های خارجی را fake می‌کند. تست‌های دامنه از `CreatesProjectTestSchema` برای ساخت schema آزمایشی استفاده می‌کنند. این جداسازی در سورس مشخص است و رفتار migrationهای واقعی روی MySQL با این harness پوشش داده نمی‌شود.

نمونه‌های بدون اثبات پوشش مستقیم شامل backfill دیتابیس، چرخهٔ نصب روی PHP 8.3، اعمال migration روی MySQL و عملیات مستقل برخی رسانه‌های شاخص هستند. تست گالری برای برخی نمونه‌های واقعی ویدیو شروط skip دارد. تست‌ها در این مرحله اجرا نشدند. PHP در محیط موجود نبود و اجرای suite نیز عملیات روی storage موقت دارد. **Passed، Failed، Skipped و Assertions این مرحله همگی `UNKNOWN` هستند.** شمار تاریخی Phase 05 نتیجهٔ این ممیزی محسوب نمی‌شود. [phpunit.xml](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/phpunit.xml) · [ساختار تست](https://github.com/ahmaddehestani/hotel-api/tree/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/tests)

## ۱۰. Security Status

| محور | یافتهٔ ممیزی |
|---|---|
| Sanctum | login درخواست معتبر را می‌گیرد، `User` را با ایمیل پیدا می‌کند و `Hash::check` و نقش `admin` را بررسی می‌کند. سپس `createToken(...)->plainTextToken` توکن Bearer را در پاسخ صادر می‌کند. Sanctum رکورد توکن را با hash در جدول PAT نگه می‌دارد. نشست‌ها از رابطهٔ توکن‌های User خوانده می‌شوند |
| Role & Permission | `HasRoles` و Spatie Role Middleware فعال‌اند. API مدیریت کاربر فیلدهای نقش و مجوز را منع می‌کند. Policy شیءمحور ثبت نشده است |
| Token Expiration | `config/sanctum.php:49` مقدار `expiration=null` دارد. login در خط ۲۷ expiry اختصاصی نمی‌فرستد. migration ستون `expires_at` دارد و تست رد توکنِ دارای expiry گذشته تعریف شده است. پاک‌سازی زمان‌بندی‌شدهٔ توکن در سورس مشاهده نشد |
| Login Rate Limiting | `throttle:5,1` در route ورود و limit عمومی ۶۰ در `RouteServiceProvider`. پیکربندی reverse proxy و دقت IP در Production `UNKNOWN` |
| Password Management | مدل `User` دارای cast `hashed` است. ورودی ایجاد کاربر حداقل ۱۲ کاراکتر و confirmation می‌خواهد. update تغییر رمز را منع می‌کند. مسیر تغییر رمز و reset ثبت نشده‌اند. Seeder مدیر دارای credential ثابت است |
| CORS | `api/*` و `sanctum/csrf-cookie`، همهٔ origin/method/header، `supports_credentials=false`. سیاست مؤثر Production `UNKNOWN` |
| Authorization | role gate مشترک برای Admin و scope رابطه در عملیات فرزند و نشست. تفکیک وظایف با permission مستقل در routeهای فعلی مشاهده نشد |
| Mass Assignment | مدل‌ها `fillable` دارند و ورودی‌های mutation عمدتاً از `validated()` یا `safe()->only()` عبور می‌کنند. `forceFill` در گالری برای شناسهٔ دسته‌ای است که در سرور تعیین شده است |
| SQL Injection | در فیلترهای بررسی‌شده، ORM مقادیر query را bind می‌کند و ستون‌ها از نام‌های ثابت کنترلر انتخاب می‌شوند. در این مسیرها تزریق قطعی مشاهده نشد. این نتیجه محدود به بررسی ایستاست |
| XSS | API چند فیلد متنی از جمله description، body و manager reply را serialize می‌کند. sanitization عمومی HTML در جریان بررسی‌شده مشاهده نشد. اثر به شیوهٔ render مصرف‌کننده وابسته است و `UNKNOWN` است |
| File Upload Validation | `finfo`، سازگاری پسوند، سقف ۴ MiB تصویر و ۲۰ MiB ویدیو، decode تصویر با GD و بررسی ساختاری ویدیو. فایل‌ها با نام تولیدشده ذخیره می‌شوند. محدودیت‌های PHP/وب‌سرور و امنیت میزبان storage `UNKNOWN` |
| Public Exposure | `AdminUserResource` فقط شناسه، نام و ایمیل می‌دهد. session resource توکن را برنمی‌گرداند. پاسخ login حاوی توکن خام لازم برای کلاینت است. `.env` در درخت نسخه دیده نشد. Seeder مدیر در مخزن عمومی ثبت شده است |
| Error Handling | مسیر API خطاهای validation را با `errors` و ۵۰۰ را با پیام عمومی برمی‌گرداند. authorization و throttle کد و header مربوط را حفظ می‌کنند. رفتار لاگ Production `UNKNOWN` |
| Swagger Access | middleware محیط‌های `local/testing` را می‌پذیرد. Production با opt-in صریح باز می‌شود. در صورت opt-in، middleware خودش الزام ورود مدیر روی مستندات اعمال نمی‌کند |
| Production Configuration | پیش‌فرض سورس `APP_ENV=production` و debug خاموش است. تنظیمات مؤثر TLS، session، cache، firewall، proxy و app environment `UNKNOWN` هستند |

[کد ورود و خروج](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Http/Controllers/Api/V1/Admin/AuthController.php#L18) · [تنظیم انقضا](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/config/sanctum.php#L49) · [اعتبارسنجی رسانه](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Rules/ValidMediaUpload.php)

## ۱۱. Documentation and Code Conflicts

| نوع | اختلاف | شواهد و ارزیابی |
|---|---|---|
| قطعی، مستند داخلی | در `DECISIONS.md` فهرست راه قدیمی هنوز استان و نوع هتل را آینده می‌داند | همان فایل در بخش Phase 06 تصمیم نهایی ثبت کرده است. Routeهای عمومی/مدیریتی، مدل و migration هر دو در کامیت موجودند |
| قطعی، پوشش تست | ردیف‌های قدیمی `IMPLEMENTATION-STATUS.md` برای اتاق و امکانات از نبود تست اختصاصی می‌گویند | `tests/Feature/HotelRoomApiTest.php` و `AmenityApiTest.php` سناریوهای اختصاصی دارند |
| تاریخی، شمارش | Phase 05 از ۷۶ route و ۶۳ تست در زمان خود گزارش می‌دهد | کامیت جاری ۹۸ نام route و ۷۵ متد تست دارد. این تفاوت حاصل مقایسهٔ دو مقطع است |
| قطعی، Route در برابر زیرساخت | `StoreHotelReviewRequest` موجود است و مسیر ثبت نظر عمومی وجود ندارد | `routes/api/v1.php` فقط خواندن عمومی و moderation مدیر را ثبت می‌کند. Swagger هم ثبت عمومی را اعلام نکرده است |
| تفاوت عمدی Schema و Validation | `cities.province_id` nullable است ولی API ایجاد شهر استان می‌خواهد | `2026_12_02_000002_add_province_and_presentation_fields_to_cities.php` و `CityRequest::rules()` با تصمیم حفظ رکوردهای قدیمی سازگارند |
| Route و Swagger | اختلاف ثابت‌شده‌ای در method/path یا Security مشاهده نشد | مقایسهٔ ۱۴۵ جفت، با احتساب `HEAD`، موفق بود. تطبیق همهٔ مثال‌ها و schemaهای runtime `UNKNOWN` |
| تنظیم Queue و طرح توسعه | در مستندات از Database Queue به‌عنوان هدف نام برده شده است | `config/queue.php` پیش‌فرض `sync` دارد و جدول `jobs` در migrationها حاضر نیست |
| PHP و محیط راستی‌آزمایی | مستندات تاریخی نتیجهٔ تست با PHP 8.4 و SQLite دارند | `composer.json` هدف `^8.3` دارد. این ممیزی فقط constraints و lock را بررسی کرد. اجرای PHP 8.3/MySQL `UNKNOWN` |

[ماتریس وضعیت ثبت‌شده در مخزن](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/IMPLEMENTATION-STATUS.md) · [تصمیم‌ها](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/DECISIONS.md)

## ۱۲. Technical Debt and Risks

| دسته | مورد | شواهد و اثر |
|---|---|---|
| قطعی، اولویت بالا | گذرواژهٔ ثابت در Seeder مدیر عمومی | `database/seeders/AdminUserSeeder.php:24`. اثر عملی در صورت استفاده از Seed روی محیط قابل دسترسی مطرح است. اجرای Seeder، حساب‌های موجود و تغییر بعدی رمز `UNKNOWN` هستند |
| قطعی | توکن ورود عادی موعد انقضای مشخص ندارد | `config/sanctum.php:49` و `Admin/AuthController.php:27`. پایان دسترسی در جریان معمول به ابطال یا اقدام بیرون از این مسیر وابسته است |
| قطعی | دسته‌بندی گالری زیر هتل مسیریابی می‌شود و عملیات دسته سراسری است | `Admin/HotelGalleryController::categories()` روی `GalleryCategory::query()` اجرا می‌شود و جدول `gallery_categories` ستون `hotel_id` ندارد. حذف دسته روی ارجاع رسانه‌های مرتبط با `SET NULL` اثر دارد. مالک باید سراسری‌بودن را تأیید کند |
| قطعی، نقص اعتبارسنجی | `HotelRequest` حالت `street_id:null` را در یک شرط تغییر شهر مثل حذف ورودی بررسی می‌کند | در `HotelRequest::withValidator()`، وقتی هتل خیابان قبلی دارد و شهر عوض می‌شود، شرط بر اساس `input('street_id') === null` بررسی می‌شود. این شرط می‌تواند payload با پاک‌کردن صریح خیابان را رد کند، در حالی که متن خطا حذف خیابان را یک راه معتبر معرفی می‌کند |
| احتمالی، ثبات داده | ساخت/ویرایش هتل و sync امکانات چند عملیات جدا هستند | `Admin/HotelController::store/update`. در صورت شکست sync پس از ذخیرهٔ هتل، تغییر بخشی از عملیات می‌تواند باقی بماند. تکرار هم‌زمان یا شکست DB در این ممیزی اجرا نشد |
| احتمالی، ظرفیت منابع | در آپلود، فایل کامل خوانده می‌شود و تصویر کامل decode می‌شود | `ValidMediaUpload::inspect()` و `isValidImage()`. سقف بایتی وجود دارد. حد ابعاد و فشار حافظه در محیط واقعی اندازه‌گیری نشدند |
| احتمالی، صحت رسانه | بررسی ساختاری ویدیو از نشانه‌های فرمت استفاده می‌کند | `ValidMediaUpload::isValidMp4/isValidWebm/isValidOggVideo`. decode کامل یا کنترل codec با FFprobe در این مسیر وجود ندارد |
| احتمالی، کارایی | جست‌وجوی `%q%`، aggregate نظرات و بارگیری روابط کامل جزئیات | `HotelController::index/show` و `HotelResource`. هزینهٔ query، حجم پاسخ و اثربخشی index به دادهٔ واقعی وابسته‌اند. `EXPLAIN` در دسترس نبود |
| قطعی، بدهی معماری | تکرار الگوی CRUD، query و کنترل scope در Controllerها | Controllerهای جغرافیا و موجودیت‌های فرزند، در کنار `BaseRepository` و scaffoldهایی که مسیر اصلی API به آن‌ها متکی نیست. `RepositoryServiceProvider` binding اجرایی ندارد |
| قطعی، کد بدون مسیر API | `StoreHotelReviewRequest` و زیرساخت reset | Request و جدول reset وجود دارند. route اجرایی متناظر در فایل‌های API و web بررسی‌شده تعریف نشده است |
| احتمالی، پوشش schema | schema دستی تست ممکن است از migration واقعی فاصله بگیرد | `tests/Concerns/CreatesProjectTestSchema.php` در برابر `database/migrations/`. تست SQLite اعتبار FKهای مرکب و DDL واقعی MySQL در محیط هدف را اثبات نمی‌کند |
| `UNKNOWN`، وابستگی | وضعیت advisoryهای امنیتی و نسخه‌های نصب‌شده | lock بررسی شد. ممیزی زندهٔ advisory و platform-check در محیط PHP انجام نشد |
| پیشنهاد بهبود | نگه‌داری یک شمارش معتبر برای route، تست و OpenAPI | `IMPLEMENTATION-STATUS.md` و گزارش‌های Phase شمارش‌های تاریخی دارند. خروجی استخراج‌شده از route و آزمون Swagger می‌تواند معیار به‌روزرسانی باشد |

[Seeder مدیر، محل یافته](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/database/seeders/AdminUserSeeder.php#L24) · [HotelRequest](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Http/Requests/HotelRequest.php#L59) · [Controller گالری](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Http/Controllers/Api/V1/Admin/HotelGalleryController.php) · [Controller مدیریت هتل](https://github.com/ahmaddehestani/hotel-api/blob/a7fbbdbda63c6be90f2cd3ac3499f50713173c66/app/Http/Controllers/Api/V1/Admin/HotelController.php)

## ۱۳. Verification Limitations

- **Git محلی** وضعیت working tree، stage، untracked، branch و ahead/behind روی دستگاه مالک `UNKNOWN` است. مخزن در این ممیزی از GitHub خوانده شد.
- **محیط و دیتابیس** نسخه‌های نصب‌شده، خروجی واقعی Artisan، تنظیم مؤثر Production، schema زنده، migrationهای اعمال‌شده و دادهٔ backfill `UNKNOWN` هستند. هیچ دستور اتصال یا تغییر دیتابیس انجام نشد.
- **HTTP و PHPUnit** سرور اجرا نشد و هیچ Endpoint با درخواست HTTP فراخوانی نشد. تطبیق method/path و Security ایستا بود. تولید مجدد OpenAPI، هم‌خوانی تک‌تک مثال‌ها و همهٔ رفتارهای مسیر در runtime `UNKNOWN` است.
- **امنیت عملیاتی** اجرای قبلی Seeder، وضعیت حساب مدیر واقعی، expiry توکن‌های موجود، تنظیم proxy و وب‌سرور، و وضعیت advisory بسته‌ها `UNKNOWN` است.
- **مستندات بیرون GitHub** هر نسخهٔ بیرونی Master Spec یا تغییر منتشرنشده خارج از مبنای این گزارش است.

## ۱۴. Recommended Starting Point

1. **ابتدا وضعیت حساب مدیر ساخته‌شده با Seeder را در محیط‌های فعال مشخص کنید.** این یافته به احراز هویت فعلی مربوط است و برای تعیین دامنهٔ اثر، دانستن محیط‌های اجرای Seeder و وضعیت همان حساب لازم است. سیاست انقضای توکن، تغییر رمز و ابطال نشست نیز در همین مرحله تصمیم‌گیری شود.
2. **همین SHA را به‌عنوان مبنای تست و DB ثبت کنید.** بررسی وابستگی‌ها و اجرای تست در محیط ایزولهٔ PHP 8.3، سپس راستی‌آزمایی migrationها و وضعیت داده در MySQL آزمایشی، مهم‌ترین موارد `UNKNOWN` این گزارش را برطرف می‌کنند. برای backfill، ابتدا شمار شهرهای بدون استان و هتل‌های بدون نوع باید مشخص شود.
3. **قبل از طراحی قیمت، قرارداد نرخ روزانه را قطعی کنید.** جدول‌های موجود هتل، اتاق و وعده نقطهٔ اتصال‌اند. واحد پول، تقویم و timezone، واحد نرخ، ارتباط با وعده، تاریخ بدون نرخ و نمایش قیمت پایه نیاز به تصمیم مالک دارند. تصمیم‌های باز دیگر شامل سراسری بودن دستهٔ گالری و سیاست ثبت عمومی نظر هستند.

## ۱۵. Final Read-Only Confirmation

این مرحله فقط خواندن فایل‌ها و metadata ثبت‌شده در GitHub، بررسی ایستای قرارداد و مشاهدهٔ ابزارهای موجود در محیط ممیزی را شامل شد. **هیچ فایل یا کدی ایجاد، ویرایش یا حذف نشد. هیچ پکیجی نصب، حذف یا به‌روزرسانی نشد. هیچ Migration، Seeder یا تستی اجرا نشد. دیتابیس و وضعیت Git پروژه تغییر نکردند.** هیچ Commit، Push، Pull، Reset یا Checkout انجام نشد. گزارش در همین پاسخ تحویل داده شد و فایلی برای آن ایجاد نشد.