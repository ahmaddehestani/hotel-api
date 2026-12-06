# Task B — وضعیت MySQL

| بررسی | نتیجه |
|---|---|
| `Test-NetConnection 127.0.0.1:3306` | **False** (Connection refused) |
| سرویس Windows با نام `*mysql*` | خروجی خالی در `Get-Service` |
| PHPUnit | `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` — **ایزوله از MySQL** |
| `php artisan migrate:fresh` بدون override | تلاش برای MySQL از `.env` → refused |

## نتیجه

**BLOCKED** برای Migration و تست MySQL اختصاصی.

## راه‌اندازی (در صورت نصب دستی توسط مالک)

نام سرویس بسته به توزیع متفاوت است، مثال‌ها:
- `net start MySQL80`
- `net start MariaDB`

پس از بالا آمدن سرویس: دیتابیس و کاربر **آزمایشی جدا** تعریف شود؛ `.env.testing` یا متغیرهای محیطی PHPUnit دست‌نخورده بمانند.

**نصب سرویس جدید بدون تأیید مالک انجام نشد.**