# Task C — محیط

## وابستگی‌ها

| مورد | وضعیت |
|---|---|
| `stevebauman/purify` | نصب (`composer show` تأیید شد) |
| PHP PDO | `mysql`, `sqlite` در دسترس |
| `composer update` | اجرا **نشد** (مطابق دستور) |

## دیتابیس

| منبع | مقدار |
|---|---|
| `.env` (اصلی) | `hotel_api` @ `127.0.0.1:3306` — **تست‌ها روی این DB اجرا نشدند** |
| `db-probe.php` | متصل؛ نسخه سرور: **11.8.2-MariaDB** |
| PHPUnit پیش‌فرض | `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` (`phpunit.xml`, `force=true`) |
| دیتابیس migration آزمایشی | `hotel_api_phase19_test` (ایجاد/مهاجرت فقط روی این نام) |

## ایزولاسیون Storage

- `tests/TestCase.php`: ریشهٔ disk موقت زیر `sys_get_temp_dir()` برای `local` / `public`
- `CACHE_STORE=array` در تست

## ابزار رسانه

- `ffmpeg`: **در PATH نیست** → ۷ تست skip