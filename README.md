# Hotel API (Laravel)

API نسخه‌دار هتل تحت `/api/v1` — معرفی هتل، قیمت نمایشی، محتوا و تماس. رزرو/پرداخت آنلاین در scope نیست.

## نیازمندی‌ها

| جزء | نسخه / توضیح |
|---|---|
| PHP | 8.2+ (تست‌شده با **8.4.22**) |
| Laravel | **13.x** (پروژه: 13.45.0) |
| Composer | 2.x |
| Database | **MySQL / MariaDB** (production)؛ SQLite `:memory:` برای تست پیش‌فرض |
| Extensions | openssl, mbstring, pdo, tokenizer, xml, ctype, json, fileinfo, gd, … (`composer check-platform-reqs`) |
| ffmpeg / ffprobe | **اختیاری برای dev** — **الزامی** برای اجرای تست‌های ویدیو گالری و Promo (۷ تست) |

## نصب

```bash
composer install
cp .env.example .env
php artisan key:generate
```

تنظیم `.env`: `DB_*`, `APP_URL`, `FRONTEND_DOMAIN` (برای sitemap/robots canonical).

```bash
php artisan migrate
php artisan serve
```

## تست

**پیش‌فرض (SQLite ایزوله):**

```bash
php artisan test
```

انتظار: 249 passed، 7 skipped بدون ffmpeg.

**MariaDB اختیاری** (فقط DB آزمایشی `hotel_api_phase19_test`):

```bash
php vendor/phpunit/phpunit/phpunit -c reports/phase19/phpunit.mariadb.xml
```

## Swagger

```bash
php artisan l5-swagger:generate
```

خروجی: `storage/api-docs/api-docs.json` — UI در محیط غیر-production طبق `SwaggerDocumentationAccess`.

## Sitemap و Robots

- `GET /sitemap.xml`
- `GET /robots.txt`

تولید **لحظه‌ای** از دیتابیس؛ بدون cron/cache/fایل استاتیک. `public/robots.txt` حذف شده تا با route تداخل نکند.

## مستندات

- [docs/API.md](docs/API.md)
- [HOTEL-API-MASTER-SPEC.md](HOTEL-API-MASTER-SPEC.md)
- [PHASE-19-FINAL-AUDIT.md](PHASE-19-FINAL-AUDIT.md)
- [reports/phase19/FINAL-RELEASE-REPORT.md](reports/phase19/FINAL-RELEASE-REPORT.md)

## Production

- `APP_ENV=production`, `APP_DEBUG=false`
- CORS و Sanctum مطابق دامنه
- Backup قبل از `php artisan migrate`
- نصب ffmpeg روی سرور آپلود
- `composer audit` پس از deploy

## License

MIT (Laravel framework components per upstream licenses).