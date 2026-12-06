# ممیزی Swagger / OpenAPI — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`

## دستور تولید (مستندات پروژه)

```text
php artisan l5-swagger:generate
```

| اجرا | Exit | نتیجه |
|---|---|---|
| Phase 19 | — | **NOT_RUN** — `php artisan` به‌دلیل BUG-001 شکست می‌خورد |

## وابستگی‌ها (lock)

- `darkaonline/l5-swagger` ^12
- OpenAPI 3.1.0 در config نمونه

## شمارش ایستا Operation Attribute

تعداد `#[OA\Operation` در `app/OpenApi/**/*.php`: **حدود ۳۶۰** (جمع فایل‌های operations/schemas جداگانه؛ ممکن است با route واقعی اختلاف داشته باشد).

## خطاهای Syntax در Schema (مانع scan)

| فایل | خط | خطا |
|---|---|---|
| `app/OpenApi/ArticleOpenApiSchemas.php` | 23 | Unclosed '(' does not match ']' |
| `app/OpenApi/AttractionOpenApiSchemas.php` | 22 | همان |
| `app/OpenApi/Phase08PricingSchemas.php` | 27 | همان |

**DOC-002 (P1):** تولید Swagger احتمالاً شکست می‌خورد یا schema ناقص است حتی پس از رفع bootstrap.

## تست

`SwaggerDocumentationTest` — ۸ متد؛ در Phase 19 **NOT_RUN** (bootstrap).

## `storage/api-docs/api-docs.json`

بازتولید و مقایسه با Route در این ممیزی انجام نشد. وجود فایل قدیمی به‌معنی انطباق نیست.

## وضعیت

| معیار | وضعیت |
|---|---|
| تولید موفق JSON | FAIL / NOT_RUN |
| Route parity | NOT_VERIFIED |
| فاز 16–18 پوشش مستندات | PARTIAL (ایستا) |
| Homepage/Autocomplete در OpenApi | فایل‌های `HomepageOperations.php`, `AutocompleteOperations.php` موجود |