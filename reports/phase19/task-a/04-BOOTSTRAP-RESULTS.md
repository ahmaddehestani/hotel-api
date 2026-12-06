# Bootstrap و Artisan — پس از Task A

| دستور | Exit | نتیجه |
|---|---|---|
| `php artisan --version` | 0 | Laravel Framework **13.45.0** |
| `php artisan about` | 0 | Environment **local**؛ DB driver mysql در about (از `.env`؛ PHPUnit همچنان SQLite) |
| `php artisan route:list` | 0 | **249 routes** نمایش داده شد |
| `php artisan config:cache` | 0 | Configuration cached successfully |
| `php artisan about` (با config cache) | 0 | Bootstrap موفق |
| `php artisan config:clear` | 0 | Cache پاک شد (بدون باقی‌ماندن در محیط اصلی) |
| `php artisan l5-swagger:generate` | 1 | خطا: `PromoOpenApiOperations.php:58` — Unknown named parameter `$type` |

## Config Cache و CORS

- مقدار `allowed_origins` در زمان `config:cache` با `env('APP_ENV')` و `env('CORS_ALLOWED_ORIGINS')` **freeze** می‌شود — الگوی استاندارد لاراول.
- در runtime پس از cache، تغییر `.env` بدون `config:clear` اعمال نمی‌شود.

## ایزولاسیون تست (اثبات طراحی)

`phpunit.xml` + `Tests\TestCase::setUp()`:

- `APP_ENV=testing`
- `database.default=sqlite`, database `:memory:`
- Storage موقت؛ Mail/Queue fake

**در اجرای suite پس از اصلاح:** bootstrap Laravel برای Feature tests موفق است (156 Pass).

## OpenAPI Loading

- فایل‌های Schema اصلاح‌شده parse می‌شوند.
- تولید کامل OpenAPI به‌خاطر **PromoOpenApiOperations** هنوز **FAIL** است.