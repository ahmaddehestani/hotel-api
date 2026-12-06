# MySQL — وضعیت محلی و پیش‌نیاز تست

## بررسی انجام‌شده (بدون تغییر دیتابیس)

| بررسی | نتیجه |
|---|---|
| سرویس Windows `mysql` / `mariadb` | سرویس ثبت‌شده در `Get-Service` یافت نشد (یا نام متفاوت) |
| `netstat` پورت 3306 | Listener فعال دیده نشد؛ گاهی `SYN_SENT` (کلاینت بدون پاسخ) |
| `reports/phase19/scripts/db-probe.php` | **connection refused** به `hotel_api` @ `127.0.0.1:3306` |
| MariaDB client | `11.8.2` در PATH موجود است |

## دیتابیس اصلی

- نام پیکربندی‌شده: `hotel_api` (بدون افشای credential)
- **هیچ** migrate / wipe / seed اجرا نشد

## پیش‌نیاز اجرای Migration/تست MySQL (برای مالک)

1. **راه‌اندازی سرویس** MySQL/MariaDB روی localhost (یا تنظیم `DB_HOST` به سرور مجاز).
2. ایجاد دیتابیس ایزوله، مثلاً `hotel_api_phase19_test` (خالی).
3. کاربر با دسترسی **فقط** به همان DB (بدون `DROP`/`CREATE` روی `hotel_api` مگر صریحاً مجاز).
4. به‌روزرسانی `.env.testing` یا env موقت CI با `DB_DATABASE=hotel_api_phase19_test`.
5. اجرا فقط روی DB تست: `php artisan migrate --env=testing` یا PHPUnit با override — **نه** روی `hotel_api` production.
6. قبل از migrate: **حل تداخل migration** `2026_12_03_000002` vs `2026_12_06_000005` (ر.ک. `02-PR18-CONFLICT-AUDIT.md`).

## وضعیت Task A

Migration MySQL: **NOT_RUN** / **BLOCKED**