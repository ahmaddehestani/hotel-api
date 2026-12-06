# ممیزی دیتابیس — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`

## دیتابیس اصلی — حفاظت

| بررسی | نتیجه |
|---|---|
| نام DB پیکربندی‌شده (`.env`) | `hotel_api` |
| Probe اتصال PDO | **connection refused** — هیچ query مخربی اجرا نشد |
| `migrate:fresh` / `db:wipe` / seeder | **NOT_RUN** (ممنوع و بدون اتصال) |

## تنظیمات اتصال

| منبع | default تست | default اپ (وقتی bootstrap کار کند) |
|---|---|---|
| `phpunit.xml` | sqlite + `:memory:` | — |
| `config/database.php` | utf8mb4 / utf8mb4_unicode_ci | از env |
| `Tests\TestCase` | assert sqlite in-memory | — |

فراخوانی `RefreshDatabase` در تست‌های دامنه یافت نشد؛ schema از `CreatesProjectTestSchema` در حافظه ساخته می‌شود (رفتار تاریخی پروژه).

## Migrationها (ایستا)

| شاخص | مقدار |
|---|---|
| فایل‌های `database/migrations/*.php` | 36 |
| اجرا روی MySQL ایزوله | **BLOCKED** |
| Rollback واقعی | **NOT_RUN** |
| اجرا روی SQLite از طریق migrations پروژه در تست | تست‌ها به migration کامل وابسته نیستند |

### بررسی ایستای نمونه

- ترتیب زمانی از جغرافia (2026_11_29) تا site_settings/contact (2026_12_06) قابل دنبال‌کردن است.
- Migrationهای Phase 07 دارای preflight داده و `RuntimeException` در صورت داده نامعتبر (هشدار lint روی `use RuntimeException`).
- FK و indexها در فایل‌ها تعریف شده‌اند؛ **تأیید روی MySQL واقعی نشده است.**

## SQLite در PHPUnit

| موضوع | وضعیت |
|---|---|
| سازگاری با MySQL | NOT_VERIFIED — پروژه خود اعلام کرده SQLite جایگزین Migration MySQL نیست |
| Trigger تست rollback در LandingApiTest | تعریف شده اما فایل تست Parse Error دارد |

## Schema دیتابیس اصلی (read-only)

به‌دلیل نبود listener MySQL، **هیچ** `SHOW TABLES` یا استخراج داده کاربر انجام نشد. وضعیت schema Production: **UNKNOWN**.

## دیتابیس آزمایشی پیشنهادی (اجرا نشده)

نام پیشنهادی برای فاز بعد: `hotel_api_phase19_test` با کاربر محدود به همان DB. ایجاد و `migrate` فقط پس از بالا آمدن سرویس و مجوز مالک.

## مشکلات ثبت‌شده

- **DB-001** (P0): عدم امکان اثبات Migration MySQL در محیط ممیزی.
- **BUG-002** (P0): مدل `Hotel` قبل از هر query قابل load نیست (تکرار متد relation).

## وضعیت کلی

| بخش | وضعیت |
|---|---|
| Migration MySQL | BLOCKED |
| Migration SQLite via artisan | NOT_RUN |
| ایزولاسیون تست (طراحی) | PASS (سورس) |
| اجرای واقعی تست DB | FAIL |