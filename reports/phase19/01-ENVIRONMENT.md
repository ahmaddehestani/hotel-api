# محیط اجرا — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`

## سیستم عامل و مسیر

| مورد | مقدار |
|---|---|
| OS | Windows 10 (10.0.19045) |
| Workspace | `D:\project\hotel-t\basicStructure` |
| Shell | PowerShell |

## Git

| مورد | مقدار |
|---|---|
| شاخه پایه | `master` (تمیز) |
| شاخه ممیزی | `phase/19-final-audit` |
| آخرین commit | `047edd0` — Merge PR #18 (پیام: sitemap/robots) |
| Remote | `main` → `https://github.com/ahmaddehestani/hotel-api.git` |

## Runtime

| ابزار | نسخه | وضعیت |
|---|---|---|
| PHP | 8.4.22 (NTS, VS2022 x64) | PASS — سازگار با `composer.json` `^8.3` |
| PHP 8.3 اختصاصی | — | NOT_RUN |
| Composer | 2.10.3 | PASS |
| Laravel (lock) | 13.45.0 | PASS (نصب vendor موجود) |
| PHPUnit | 12.5.45 | PASS (اجرای suite: FAIL به‌علت bootstrap) |
| MySQL/MariaDB server | — | BLOCKED — connection refused |
| MariaDB client | 11.8.2 | PASS |

## Extensionهای PHP (انتخابی)

فعال: `pdo_mysql`, `pdo_sqlite`, `mysqli`, `gd`, `fileinfo`, `intl`, `openssl`, `mbstring`, `zip`, `sodium`.  
**Xdebug / PCOV:** یافت نشد — گزارش پوشش کد تولید نشد.

## تنظیمات PHP (ini)

| تنظیم | مقدار |
|---|---|
| memory_limit | 1024M |
| max_execution_time | 0 |
| upload_max_filesize | 1024M |
| post_max_size | 1024M |

## Composer

| دستور | Exit | نتیجه |
|---|---|---|
| `composer validate` | 0 | `./composer.json is valid` |
| `composer check-platform-reqs` | 0 | همه requirementهای platform موفق |
| `composer audit` | 100 | Timeout اتصال به packagist (offline نیز بدون کش advisory شکست خورد) |

## فایل‌های محیط

| فایل | وضعیت |
|---|---|
| `.env` | موجود (مقادیر محرمانه در گزارش تکرار نشده) |
| `.env.testing` | وجود ندارد |
| `bootstrap/cache/config.php` | وجود ندارد (config cache غیرفعال) |

## دیتابیس اصلی (پیکربندی — بدون رمز)

از probe ایزوله `reports/phase19/scripts/db-probe.php`:

| مورد | مقدار |
|---|---|
| DB_CONNECTION | mysql |
| DB_HOST | 127.0.0.1 |
| DB_PORT | 3306 |
| DB_DATABASE (پیکربندی‌شده) | `hotel_api` |
| اتصال واقعی | **FAILED** — SQLSTATE 2002 connection refused |

## ایزولاسیون تست (طراحی پروژه)

`phpunit.xml` با `force="true"`: `APP_ENV=testing`, SQLite `:memory:`, Mail/Queue/Session array, Storage local.  
`Tests\TestCase` پیش از هر تست اتصال SQLite و محیط را assert می‌کند و Storage موقت جدا می‌سازد.

**نکته ممیزی:** علی‌رغم طراحی ایزوله، به‌دلیل شکست bootstrap در `config/cors.php`، هیچ تست Feature به مرحله assert دیتابیس نرسید.

## موانع محیطی

1. سرویس MySQL/MariaDB روی localhost در زمان ممیزی در دسترس نبود.
2. `php artisan` و `php artisan test` به‌خاطر خطای config بالا نمی‌آیند.
3. `composer audit` به شبکه اینترنت وابسته بود و در timeout متوقف شد.