# نتایج تست — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**PHPUnit:** 12.5.45 روی PHP 8.4.22  
**پیکربندی:** `phpunit.xml` (SQLite `:memory:`)

## شناسایی تست‌ها

| منبع | تعداد متد `test_*` |
|---|---|
| `tests/Feature` | 239 |
| `tests/Unit` | 8 |
| **جمع شناسایی‌شده** | **247** |

## اجرای SQLite (محیط testing)

### اجرای ۱ — کل suite

```text
php artisan test --log-junit reports/phase19/phpunit-results.xml
```

| مورد | مقدار |
|---|---|
| Exit code | 1 |
| علت | همان خطای bootstrap — suite شروع نشد |

### اجرای ۲ — بدون `LandingApiTest.php` (Parse Error در خط ۱۹۹)

```text
vendor\bin\phpunit.bat --log-junit reports\phase19\phpunit-results-partial.xml <سایر فایل‌ها>
```

| شاخص | مقدار |
|---|---|
| Tests | 232 |
| Assertions | 1 |
| Errors | 231 |
| Failures | 0 |
| Skipped | 0 |
| Passed | 1 |
| زمان | ~7.4s |
| Exit code | 2 |

**تنها تست موفق:** `Tests\Unit\ExampleTest::test_that_true_is_true` (بدون bootstrap Laravel).

**علت Errors (یکسان):** `Illuminate\Contracts\Container\BindingResolutionException: Target class [env] does not exist` — stack به `config/cors.php:13` و `app()->environment('production')`.

### اجرای ۳ — `LandingApiTest.php`

| وضعیت | NOT_RUN |
|---|---|
| علت | `Parse error: unexpected token "\"` در خط ۱۹۹ — PHPUnit قبل از bootstrap متوقف می‌شود |

## تست‌های اجرا‌نشده

| گروه | تعداد | دلیل |
|---|---|---|
| `LandingApiTest` | 15 | Parse Error فایل |
| تست‌های وابسته به bootstrap موفق | 231 | Error یکسان CORS config |
| MySQL جداگانه | همه DB-heavy | BLOCKED — سرویس DB |

## تست‌های ویدیو (تاریخی)

گزارش‌های Phase 01/03 سه تست skipped برای fixture ویدیو واقعی ثبت کرده‌اند. در اجرای جاری به‌خاطر Errors زودهنگام، وضعیت skipped بازتولید نشد — **NOT_RUN**.

## JUnit XML

| فایل | وضعیت |
|---|---|
| `reports/phase19/phpunit-results.xml` | ایجاد نشد (artisan شکست) |
| `reports/phase19/phpunit-results-partial.xml` | از اجرای جزئی (در صورت وجود پس از اجرا) |

## جمع‌بندی

**هیچ تست Feature/Integration مرتبط با API در SHA فعلی Pass نشده است.** نتایج موفق گزارش‌های فازهای قبلی (مثلاً Phase 05 با ۶۰ Pass) **اثبات وضعیت این commit نیستند**.

## وضعیت نهایی اجرا

| محیط | وضعیت |
|---|---|
| SQLite in-memory | **FAIL** |
| MySQL | **BLOCKED** |