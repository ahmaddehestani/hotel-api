# Phase 06.2 — امنیت و زیرساخت پایه

## 1. Executive Summary

در این فاز، سقف اعتبار توکن‌های Sanctum، سیاست CORS محیط Production، اعتبارسنجی `street_id` هنگام تغییر شهر و اتمیک‌بودن عملیات ذخیره و ویرایش هتل همراه با همگام‌سازی امکانات پیاده‌سازی شد. تست‌های خودکار مرتبط تعریف شدند، اما در این نشست اجرا نشدند چون PHP، Composer و PHPUnit در محیط در دسترس نبودند.

Queue پیش‌فرض همچنان `sync` است. اجرای Database Queue به Migration جدول `jobs` نیاز دارد؛ طبق محدودیت مالک، schema یا Migration ساخته/تغییر داده نشد. credential ثابت Seeder مدیر و روش bootstrap موجود نیز طبق دستور مالک دست‌نخورده ماندند. این گزارش وضعیت Branch را منعکس می‌کند و تأیید runtime یا پذیرش نهایی نیست.

## 2. Baseline Commit

- Repository: `ahmaddehestani/hotel-api`
- Base branch: `master`
- Master قبل از کار این فاز: `32b178337dd5ff9cf2c341191083c9b0d7980e5f` (ادغام Phase 00.2)
- Working branch: `phase/06.2-security-infrastructure`
- آخرین Commit پیش از تغییرات کد: `fc2f94ea879bc152e7704068451b297ea3369af7`
- نسخه Laravel قفل‌شده در composer.lock: 13.45.0؛ PHP هدف: 8.3.
- Checkout محلی پروژه در این محیط وجود ندارد؛ بررسی و تغییر از GitHub انجام شد.

## 3. Owner Scope Changes

- `AdminUserSeeder.php`، `DatabaseSeeder.php` و فرمان `admin:create` تغییر نکردند. credential موجود بازگو یا جابه‌جا نشد و ریسک ثبت‌شدهٔ آن رفع‌شده تلقی نمی‌شود.
- API تغییر رمز، Password Reset/Forgot Password، OTP، Refresh Token و ابطال نشست بر اثر تغییر رمز پیاده‌سازی نشدند.
- تصمیمات `AUTH-003` و `AUTH-004` در Commit مستنداتی پیشین `SUPERSEDED` و تصمیم مالک در `AUTH-015` ثبت شده‌اند.
- جدول یا Migration جدیدی ایجاد نشد. Database Queue فعال نشد.
- هیچ تغییری روی `master` انجام نشد و Merge انجام نشده است.

## 4. Environment Verification

| مورد | نتیجه |
|---|---|
| PHP / PHP 8.3 | PHP در محیط حاضر نصب/قابل اجرا نبود؛ نسخهٔ runtime نامعلوم |
| Composer / Artisan | Composer و Artisan اجرا نشدند |
| PHPUnit | PHPUnit اجرا نشد |
| MySQL | ابزار MySQL در محیط حاضر نبود؛ اتصال/schema زنده بررسی نشد |
| SQLite CLI | در PATH موجود نبود؛ آزمون‌ها اجرا نشدند |
| FFmpeg / FFprobe | هر دو موجود، نسخهٔ 7.1.5 |
| composer.json / composer.lock | از GitHub خوانده شدند؛ Laravel 13.45.0، Sanctum 4.5.0، Spatie Permission 8.5.2، Media Library 11.23.15 |
| PHP extensions | runtime PHP در دسترس نبود؛ بررسی واقعی extensionها ممکن نشد |

هیچ دستور نصب یا به‌روزرسانی اجرا نشد. سازگاری constraintهای قفل‌شده با PHP 8.3 در بررسی فایل‌ها ممکن بود، اما اجرای `check-platform-reqs` یا نصب وابستگی‌ها انجام نشد.

## 5. Token Expiration

- `SANCTUM_EXPIRATION` برحسب دقیقه با مقدار پیش‌فرض 43200 تعریف شد.
- مقادیر خالی، نامعتبر، صفر، منفی یا بیش از ظرفیت integer به پیش‌فرض ۳۰ روز برمی‌گردند.
- ورود مدیر هنگام ساخت Token، `expires_at` را صریحاً روی ۳۰ روز پس از صدور (یا مقدار تنظیم‌شده) می‌گذارد.
- تنظیم سراسری Sanctum نیز سقف عمر را برای Tokenهای قبلی اعمال می‌کند؛ انقضای صریح کوتاه‌تر همچنان معتبر است.
- قرارداد پاسخ Login و مدیریت Session تغییر نکرد. Token خودکار تمدید نمی‌شود؛ Refresh Token یا پاک‌سازی زمان‌بندی‌شده اضافه نشد.
- تست‌های صدور Token، عمر Token قدیمی و انقضای صریح کوتاه‌تر تعریف شده‌اند؛ اجرا نشده‌اند.

## 6. Queue Status

- اتصال database در `config/queue.php` موجود بود و `after_commit` به `true` تغییر کرد تا Jobهای صف‌شده پس از Transaction ثبت شوند.
- پیش‌فرض `QUEUE_CONNECTION=sync` در `.env.example` حفظ شد.
- Migrationهای مبنا شامل جدول `jobs` یا `job_batches` نیستند؛ Migration مربوط به `failed_jobs` وجود دارد.
- نیاز قطعی فعلی به `job_batches` از سورس اثبات نشد. timeout/retry_after تنظیم database connection موجود است؛ worker و failed jobs در Production اجرا/راستی‌آزمایی نشدند.
- ساخت schema لازم و فعال‌سازی `QUEUE_CONNECTION=database` نیازمند مجوز جداگانهٔ مالک است. راهنمای عملی worker باید پس از تعیین محیط استقرار نهایی شود.

## 7. CORS Configuration

- `CORS_ALLOWED_ORIGINS` به‌صورت فهرست Originهای دقیق و جداشده با کاما اضافه شد.
- در Production، فقط Originهای معتبر HTTP/HTTPS فهرست‌شده مجاز هستند؛ wildcard و ورودی‌های نامعتبر رد می‌شوند. فهرست خالی به عدم اجازهٔ هر Origin منجر می‌شود.
- در محیط‌های غیر Production، نبود فهرست مجاز به wildcard توسعه برمی‌گردد.
- credentials غیرفعال باقی مانده است. دامنهٔ واقعی Frontend و رفتار reverse proxy در Production از این محیط قابل تأیید نبود.
- تست واحد سیاست Origin و تست preflight برای Origin مجاز/غیرمجاز تعریف شدند؛ اجرا نشده‌اند.

## 8. Hotel Validation Fixes

در `HotelRequest`، فیلد حذف‌شدهٔ `street_id` از مقدار صریح `null` جدا شد. اگر شهر تغییر کند و خیابان فعلی به شهر جدید تعلق نداشته باشد، حذف فیلد همچنان خطای اعتبارسنجی می‌دهد؛ ارسال صریح `street_id: null` برای پاک‌کردن خیابان مجاز است. پوشش تعریف‌شده برای PATCH شامل حفظ خیابان در همان شهر با حذف فیلد، خطای تغییر شهر با خیابان قبلی ناسازگار، پاک‌کردن صریح با null، پذیرش خیابان معتبر شهر مقصد، رد شناسهٔ خیابان شهر دیگر و تغییر شهر هتل بدون خیابان است. تست‌ها اجرا نشدند.

## 9. Transaction Changes

ایجاد هتل و sync امکانات، و نیز به‌روزرسانی هتل و sync امکانات، در `DB::transaction` قرار گرفتند. خطای پایگاه داده باید تغییرات همان عملیات را rollback کند. بارگذاری Resource بعد از Transaction انجام می‌شود. در Controller بررسی‌شده، آپلود رسانه بخشی از عملیات نیست؛ این تغییر rollback فایل‌های خارج از Transaction دیتابیس را تضمین نمی‌کند.

دو تست Feature با trigger موقت SQLite برای شکست pivot و بررسی rollback create/update تعریف شدند. تست‌ها اجرا نشدند؛ هیچ trigger یا تغییری روی دیتابیس واقعی ایجاد نشده است.

## 10. Changed Files

فایل‌های تغییرکرده/ایجادشده نسبت به آخرین Commit شاخه:

- `.env.example`
- `app/Http/Controllers/Api/V1/Admin/AuthController.php`
- `app/Http/Controllers/Api/V1/Admin/HotelController.php`
- `app/Http/Requests/HotelRequest.php`
- `app/OpenApi/ApiDocumentation.php`
- `app/Support/CorsOriginPolicy.php` (جدید)
- `app/Support/SanctumTokenExpiration.php` (جدید)
- `config/cors.php`
- `config/queue.php`
- `config/sanctum.php`
- `docs/API.md`
- `docs/SWAGGER.md`
- `docs/routes/api-v1-admin-auth-login.md`
- `docs/routes/api-v1-admin-auth-sessions-index.md`
- `IMPLEMENTATION-STATUS.md`
- `ROADMAP.md`
- `tests/Feature/AdminAuthenticationTest.php`
- `tests/Feature/AdminUserSessionManagementTest.php`
- `tests/Feature/CorsConfigurationTest.php` (جدید)
- `tests/Feature/HotelApiTest.php`
- `tests/Unit/SecurityConfigurationTest.php` (جدید)
- `PHASE-06.2-SECURITY-INFRASTRUCTURE.md` (این گزارش)

هیچ Migration، Model، Seeder، DatabaseSeeder، فرمان Admin، فایل Composer، Secret یا Route تغییری نکرد.

## 11. API Changes

Route یا schema ورودی/خروجی API تغییر نکرد. عملیات Login اکنون Token دارای `expires_at` صادر می‌کند، اما فیلدهای پاسخ موجود `token`، `token_type` و `user` حفظ شده‌اند. رفتار اعتبارسنجی PATCH هتل برای `street_id` اصلاح شد. مستند Markdown مسیر Login و Session و توضیحات OpenAPI هماهنگ شدند؛ JSON تولیدشده یا Swagger UI اجرا/بازسازی نشد.

## 12. Database Changes

هیچ schema یا Migration تغییر نکرد و هیچ دیتابیس واقعی یا تستی از این نشست دست‌کاری نشد. تعداد Migrationهای سورس ۱۸ باقی مانده است. جدول `jobs` همچنان در Migrationهای موجود نیست؛ استفاده از database queue تا مجوز schema و ایجاد Migration لازم مسدود می‌ماند.

## 13. Test Results

- تست‌های تعریف‌شده در Snapshot: 75 متد.
- تست‌های جدید تعریف‌شده در این شاخه: 13 متد.
- مجموع برآورد شمار متدهای تعریف‌شده پس از تغییر: 88.
- اجراشده: 0؛ Passed: 0؛ Failed: 0؛ Skipped: 0؛ Assertions: 0.
- علت اجرا نشدن: PHP/Composer/PHPUnit در محیط حاضر نبودند. اعداد Passed/Failed/Skipped بیانگر اجرای موفق نیستند، بلکه تستی در این نشست اجرا نشده است.
- تست‌ها مطابق پیکربندی موجود SQLite حافظه‌ای طراحی شده‌اند؛ این به‌تنهایی سازگاری MySQL را اثبات نمی‌کند.

## 14. Swagger Verification

توضیحات Attributeهای OpenAPI و مستندات Markdown مربوط به Token expiration/CORS به‌روز شدند. شمار عملیات OpenAPI تغییری نکرده است. به‌علت نبود PHP/Composer، تولید مجدد spec، اعتبارسنجی swagger-php، اجرای `SwaggerDocumentationTest` و مشاهدهٔ زندهٔ UI انجام نشد. بنابراین تطبیق ایستا به‌روزرسانی شده ولی خروجی تولیدشده راستی‌آزمایی نشده است.

## 15. Remaining Risks

- ریسک تاریخی credential ثابت مدیر عمداً باقی مانده و در این فاز خارج از محدوده است.
- نسخه/extensionهای runtime PHP 8.3 و MySQL واقعی تأیید نشده‌اند.
- تست‌ها اجرا نشده‌اند؛ به‌خصوص تست‌های Trigger SQLite، middleware CORS و رفتار Sanctum نیازمند اجرای محلی ایزوله‌اند.
- Migrationهای MySQL روی سرور واقعی بررسی نشده‌اند.
- نبود جدول `jobs` مانع فعال‌سازی Database Queue است.
- allowlist واقعی CORS محیط Production باید توسط مالک/عملیات استقرار تعیین شود.
- عملیات هتل/امکانات تراکنشی است؛ رفتار عملیات خارج از Controller بررسی‌شده یا همگام‌سازی فایل رسانه‌ای پوشش داده نشده است.

## 16. Pending Approvals

- مجوز جداگانه برای Migration جدول `jobs` و هر تغییر schema لازم جهت Database Queue.
- ارائه/تأیید مبدأهای واقعی Frontend برای `CORS_ALLOWED_ORIGINS`.
- اجرای suite در محیط PHP 8.3 با SQLite ایزوله و بررسی جداگانه روی MySQL آزمایشی.
- مالک باید Draft Pull Request را بررسی کند؛ Merge انجام نشده است.
- credential Seeder و تغییر رمز مدیر طبق دستور مالک در محدوده این فاز نیستند.

## 17. Deployment Requirements

- مقدار `SANCTUM_EXPIRATION=43200` را در محیط اجرا نگه دارید یا با مقدار مثبت دقیقه‌ای موردنیاز تنظیم کنید؛ پس از تغییر config از رویهٔ معمول پاک‌سازی cache پیکربندی محیط استفاده شود.
- در Production، `CORS_ALLOWED_ORIGINS` را با Originهای کامل مجاز تنظیم کنید؛ مقدار خالی همهٔ درخواست‌های cross-origin را رد می‌کند.
- Queue فعلی به‌صورت sync باقی بماند. database driver را تا زمان مجوز و اعمال Migration جدول `jobs` فعال نکنید.
- اجرای تست‌ها و تولید/اعتبارسنجی OpenAPI باید در محیط مناسب پیش از Merge انجام شود.

## 18. Acceptance Criteria Results

| معیار | وضعیت |
|---|---|
| اعتبار پیش‌فرض Token برابر ۳۰ روز و قابل تنظیم | پیاده‌سازی شد؛ runtime/test تأیید نشده |
| ردشدن Token منقضی و حفظ انقضای صریح | کد و تست تعریف شد؛ اجرا نشده |
| مدیریت Session و نقش admin حفظ شود | قرارداد/route تغییر نکرد؛ runtime تأیید نشده |
| Admin Seeder و فرمان bootstrap دست‌نخورده | تأیید از فهرست تغییرات شاخه؛ مقدار credential افشا نشده |
| عدم ایجاد API تغییر رمز یا Refresh | تأیید از فایل‌ها/Routeهای تغییرکرده؛ Route جدیدی افزوده نشد |
| CORS Production محدود و fail-closed | پیاده‌سازی و تست تعریف شد؛ اجرا نشده |
| رفتار street_id اصلاح شود | پیاده‌سازی و تست تعریف شد؛ اجرا نشده |
| عملیات هتل و sync امکانات اتمیک باشد | Transaction و تست rollback تعریف شد؛ اجرا نشده |
| Database Queue تعیین تکلیف شود | پیش‌فرض sync حفظ؛ jobs migration/فعال‌سازی نیازمند مجوز مالک |
| مستندات API/OpenAPI هماهنگ شوند | فایل‌های منبع به‌روز؛ spec/UI تولیدشده اجرا/بررسی نشد |
| هیچ تغییر خارج از محدوده وجود نداشته باشد | در بررسی تغییرات GitHub کنترل می‌شود؛ تأیید نهایی پس از مقایسه شاخه |

## 19. Next Phase

Phase 07 — Rooms and Meal Plans؛ شروع آن مجاز نیست تا مالک این شاخه را بازبینی و Merge کند و محدودیت‌های تست/schema این فاز تعیین تکلیف شوند.


## کنترل کیفیت پیش از Merge — 2026-12-06

### نتیجه‌ها

- **PASSED (بازبینی ایستا):** شاخه و PR، فهرست تغییرات، تنظیمات توکن/CORS، مسیر تراکنشی و مستندات بررسی شدند. هیچ Migration، Route، Seeder، bootstrap مدیر، composer file یا تغییر master در دامنه نیست.
- **PASSED (ایزوله‌بودن تعریف‌شده):** `phpunit.xml` محیط `testing`، SQLite حافظه‌ای، URL دیتابیس خالی، Queue sync و Storage موقت زیر مسیر سیستم را تثبیت می‌کند؛ `Tests\TestCase` این موارد را assert می‌کند، Storage موقت را پاک می‌کند و درخواست HTTP خروجی را مسدود می‌کند.
- **PASSED (سازگاری ساختاری ایستا):** تست rollback از SQLite trigger استفاده می‌کند و `CreatesProjectTestSchema` جدول `amenity_hotel` را با کلیدهای اصلی/خارجی ایجاد می‌کند؛ دستور trigger با SQLite سازگار است. اجرای واقعی آن تأیید نشده است.
- **PASSED (Bearer expiration):** تست‌ها با `createToken` و ارسال `Authorization: Bearer` به endpoint محافظت‌شده، expiry عمومی و صریح را می‌آزمایند؛ در تست expiry عمومی، `created_at` قدیمی است و `expires_at` هنوز آینده، پس شرط global age سنجیده می‌شود.
- **NOT_RUN:** اجرای PHPUnit و هرگونه اجرای PHP انجام نشد.
- **BLOCKED:** محیط حاضر PHP/Composer/PHPUnit ندارد؛ شاخهٔ مخزن `.github/workflows` یا workflow run/status برای Head ندارد. Workflow جدید یا نصب ابزار مجاز نیست.
- **FAILED:** هیچ تستی اجرا نشده است؛ بنابراین نتیجهٔ Failed وجود ندارد و این وضعیت به معنی سبز بودن suite نیست.

### تکمیل پوشش street_id

تست‌های PATCH اکنون این حالت‌ها را پوشش می‌دهند: حذف فیلد در همان شهر و حفظ خیابان؛ حذف فیلد هنگام تغییر شهر با خیابان نامعتبر فعلی و دریافت 422؛ ارسال null صریح و پاک‌شدن خیابان؛ ارسال خیابان متعلق به شهر مقصد و پذیرش؛ ارسال خیابان شهر دیگر و دریافت 422؛ تغییر شهر هتل فاقد خیابان با حفظ null.

تست انقضای صریح Bearer از تست موجود `test_expired_sanctum_token_is_rejected` استفاده می‌کند؛ نسخهٔ تکراری حذف شد و یک تست جامع street_id جای آن را گرفت. شمار تست‌های تعریف‌شده ثابت می‌ماند: 88 (75 مبنا + 13 افزوده در این فاز)، ولی تعداد اجراشده در این کنترل کیفیت صفر است. PR از نظر Runtime تأیید نشده است.
