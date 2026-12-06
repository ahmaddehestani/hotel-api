# Task C — لاگ اجرا

## دستورات اجراشده (معتبر)

| زمان تقریبی | دستور | نتیجه |
|---|---|---|
| Task C | `php artisan test --log-junit reports/phase19/task-c/phpunit-results.xml` | **249 pass, 0 fail, 0 err, 7 skip** |
| Task C | `php artisan test --filter=SwaggerDocumentationTest` | **8/8 pass** |
| Task C | `php reports/phase19/task-c/compare-openapi.php` | 359=359 |
| Task C | `php reports/phase19/scripts/db-probe.php` | connected MariaDB 11.8.2 |
| Task C | `php reports/phase19/task-c/run-mysql-test-suite.php` | migrate:fresh OK؛ phpunit mysql **blocked by TestCase guard** |

## اصلاحات Swagger (این جلسه)

- تقسیم `ApiRequestUpdateSchemas` → Part2/Part3 + فایل‌های تک‌schema
- `fix-amenity-openapi-refs.php` — body update amenity
- `fix-update-request-refs.php` — **توجه:** delimiter `#` در regex اشتباه بود؛ `fix-double-hash-refs.php` اصلاح `##/components`
- `fix-missing-page-params.php`, `fix-missing-422-responses.php`, `fix-missing-429-responses.php`
- `fix-provinces-pagination-params.php`

## NOT_RUN

- `composer update`
- تست روی `hotel_api` (اصلی)
- ffmpeg-dependent tests (بدون نصب ffmpeg)