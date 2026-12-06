# Task C — MySQL

## اتصال

- پورت **3306**: باز
- نسخه: **MariaDB 11.8.2**
- دیتابیس پیکربندی `.env`: `hotel_api` (بدون اجرای تست مخرب روی آن)

## Migration (ایزوله)

اسکریپت: `reports/phase19/task-c/run-mysql-test-suite.php`

| مرحله | نتیجه |
|---|---|
| `CREATE DATABASE IF NOT EXISTS hotel_api_phase19_test` | OK |
| اثبات `SELECT DATABASE()` = `hotel_api_phase19_test` | OK |
| `php artisan migrate:fresh --force` روی DB تست | OK (همه migrationهای فهرست‌شده در خروجی) |

## PHPUnit روی MySQL

پیکربندی: `reports/phase19/task-c/phpunit.mysql.xml`

**نتیجه:** اجرای suite با `DB_CONNECTION=mysql` توسط گارد تست متوقف می‌شود:

```php
// tests/TestCase.php
$this->assertSame('sqlite', config('database.default'), 'Tests must use isolated SQLite.');
```

این رفتار **عمدی** است تا PHPUnit به دیتابیس `.env` وصل نشود. بنابراین:

| متریک | MySQL suite |
|---|---|
| Passed / Failed | **NOT_RUN** (۲۵۵ failure فوری به‌خاطر گارد، بدون assertion تجاری) |
| FK / Trigger / concurrency در MySQL | در همین harness **NOT_RUN** |

## پیش‌نیاز اجرای واقعی MySQL feature tests (برای فاز بعد)

1. Suite یا base class جدا با ایزولاسیون DB اختصاصی (truncate/migrate بین تست‌ها)، **یا**
2. تصمیم مالک برای شکستن/گسترش گارد SQLite با شرط env صریح (مثلاً `MYSQL_TESTING=1` + DB ثابت تست)

**روی `hotel_api` اصلی migrate:test اجرا نشد.**