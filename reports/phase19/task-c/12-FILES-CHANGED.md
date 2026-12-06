# Task C — فایل‌های تغییرکرده

لیست از `git status` روی شاخه `phase/19-final-audit` (شامل staged/unstaged و untracked مرتبط با فاز).

## اپلیکیشن

- `app/Services/HotelPriceQuery.php`, `app/Models/Hotel.php`
- `app/Http/Requests/*` (Gallery, City, Landing, …)
- Sitemap: `app/Http/Controllers/SitemapController.php`, `app/Services/Sitemap*.php`
- `routes/api/v1.php`, `routes/web.php`
- `config/cors.php`, `config/app.php`

## OpenAPI (نمونه)

- `app/OpenApi/ApiDocumentation.php`
- `app/OpenApi/ApiRequestSchemas.php`, `ApiRequestUpdateSchemas*.php`
- `app/OpenApi/Amenity*UpdateRequestSchema.php`, `HotelTypeWriteRequestSchema.php`, `MissingWriteRequestSchemas.php`
- `app/OpenApi/Phase16OpenApiOperations.php`, `SitemapOperations.php`
- `app/OpenApi/Attraction*.php`, `Phase07RoomOperations.php`, `FaqOpenApiOperations.php`, …

## Migration / DB

- حذف: `database/migrations/2026_12_03_000002_create_attractions_tables.php`
- ویرایش: `2026_12_06_000001_upgrade_rooms_and_meal_plans_for_phase_07.php`, `2026_12_06_000002_create_daily_pricing_tables.php`

## تست

- Feature: Article, Landing, Attraction, CORS, Gallery, Sitemap*, Swagger
- `tests/TestCase.php` (بدون تغییر گارد MySQL), `tests/Support/DomainApiTestCase.php`, `CreatesProjectTestSchema.php`

## مستندات / گزارش

- `docs/API.md`, `docs/routes/*`, `storage/api-docs/api-docs.json`
- `reports/phase19/task-c/*` (این گزارش‌ها و اسکریپت‌های کمکی)

## عمداً انجام نشد

- Commit, push, PR, merge
- تغییر دیتابیس `hotel_api` production