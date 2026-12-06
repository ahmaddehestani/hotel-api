# Task A — اصلاحات انجام‌شده

**شاخه:** `phase/19-final-audit`  
**SHA مبنای ممیزی:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**Baseline تست (قبل):** 247 شناسایی‌شده؛ 232 اجرا → 231 Error، 1 Pass؛ 15 Parse (Landing) — در `reports/phase19/02-TEST-RESULTS.md` **بدون تغییر**

## فایل‌های اصلاح‌شده

| فایل | نقص | اصلاح |
|---|---|---|
| `config/cors.php` | BUG-001 | حذف `app()->environment()`؛ استفاده از `env('APP_ENV') === 'production'` همراه `CorsOriginPolicy::allowedOrigins()` |
| `app/Models/Hotel.php` | BUG-002 | حذف متد تکراری دوم؛ نگه‌داشتن رابطه Phase 13: `distance_meters`, `sort_order`, `orderByPivot` |
| `tests/Feature/LandingApiTest.php` | BUG-003 | خط ۱۹۹: رشته SQL با quote معمولی (بدون `\"`) |
| `app/OpenApi/ArticleOpenApiSchemas.php` | DOC-002 | اصلاح پرانتز/bucket در schemaهای `allOf` دارای `items` |
| `app/OpenApi/AttractionOpenApiSchemas.php` | DOC-002 | همان |
| `app/OpenApi/Phase08PricingSchemas.php` | DOC-002 | همان (`ApiPaginatedHotelChildAgeRangeResource`) |

## رفتار عمداً حفظ‌شده

- **CORS:** Production بدون `CORS_ALLOWED_ORIGINS` → فهرست خالی (fail-closed)؛ غیر Production بدون لیست → `*` طبق `CorsOriginPolicy`.
- **Hotel–Attraction:** بدون `drive_minutes` / `walk_minutes` / `withTimestamps()` در مدل (قرارداد Migration Phase 13).
- **LandingApiTest:** منطق trigger و assertionها بدون تغییر.

## اصلاح نشده در این Task (طبق محدوده)

- Revert PR #18
- اعمال Patch Sitemap
- نصب `stevebauman/purify` (در `vendor` موجود نیست — ر.ک. `06-REMAINING-DEFECTS.md`)
- رفع `PromoOpenApiOperations` / Failureهای تجاری suite

## خطاهای رفع‌شده (خلاصه)

| ID | وضعیت پس از Task A |
|---|---|
| BUG-001 | **رفع شد** — `php artisan` کار می‌کند |
| BUG-002 | **رفع شد** — `php -l` / autoload مدل Hotel |
| BUG-003 | **رفع شد** — کل 247 تست بارگذاری می‌شوند |
| DOC-002 (۳ فایل) | **رفع شد** — `php -l` روی آن فایل‌ها |