# ممیزی API و Routeها — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`

## محدودیت ممیزی

`php artisan route:list` به‌دلیل شکست bootstrap (**BUG-001**) اجرا نشد. فهرست endpointها از **تحلیل ایستای** `routes/api/v1.php` و `routes/web.php` استخراج شده است.

## آمار Route

| شاخص | مقدار | روش |
|---|---|---|
| تعریف Route در `v1.php` | 156 | شمارش `Route::(get|post|...)` |
| نام‌گذاری (`->name(`) | 157 | grep |
| Public (قبل از `prefix('admin')`) | 39 | شامل `POST /admin/auth/login` و `/health` |
| Admin (داخل گروه `auth:sanctum` + `role:admin`) | 117 | شمارش خطی |
| Web (`routes/web.php`) | 1 | `GET /` scaffold |
| **Endpointهای قرارداد API `/api/v1`** | **156** | prefix در `routes/api.php` |

فایل CSV: [api-endpoints.csv](api-endpoints.csv) (۱۵۷ سطر شامل web؛ ستون `access` برای routeهای گروه admin ممکن است ناقص باشد — شمارش خطی بالا مرجع است).

## Endpointهای ویژه Phase 17–18

| مسیر | در سورس | تست | Runtime |
|---|---|---|---|
| `GET /api/v1/homepage` | بله (`HomepageController`) | `HomepageApiTest` | FAIL bootstrap |
| `GET /api/v1/autocomplete` | بله + throttle 60/min | `AutocompleteApiTest` | FAIL bootstrap |
| `GET /sitemap.xml` | **خیر** | خیر | NOT_IMPLEMENTED |
| `GET /robots.txt` | فقط `public/robots.txt` استاتیک | خیر | PARTIAL |

## Homepage (ساختار مصوب — بررسی ایستا)

`HomepageController` / `HomepageService` بخش‌ها: banners, stories, featured_cities, featured_hotels, latest_articles, featured_articles, featured_landings, faqs, seo.  
کش Homepage در سورس پیاده‌سازی نشده — **بدهی فنی** (طبق مستندات Phase 17).

## Autocomplete (ایستا)

- حد طول و throttle در Form Request / config.
- `AutocompleteService`: نرمال‌سازی ی/ک، LIKE با ESCAPE، TRIM/REPLACE فاصله؛ محدودیت فاصله‌های غیرمعمول در داده ذخیره‌شده — **PARTIAL** (مستند در کد).
- فیلتر هتل: `is_active` + `is_published`.

## حفاظت مدیریتی

گروه `Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin'])` در `v1.php` تعریف شده. Login جدا با rate limit. **رفتار runtime تأیید نشد.**

## XML / Robots و envelope JSON

مسیر Sitemap/Robots در Route وجود ندارد. `public/robots.txt` بدون خط `Sitemap:` و بدون دامنه Frontend.

## OpenAPI مستقل

~246 فایل Markdown در `docs/routes/`؛ تطبیق زنده با `SwaggerDocumentationTest` **NOT_RUN**.

## وضعیت کلی API Audit

| بخش | وضعیت |
|---|---|
| استخراج فهرست Route | PARTIAL (ایستا) |
| تست HTTP واقعی | FAIL |
| Phase 18 endpoints | FAIL |
| تطبیق Swagger | NOT_RUN |