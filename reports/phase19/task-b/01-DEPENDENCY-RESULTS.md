# Task B — نتایج Dependency (Purify)

## بررسی `stevebauman/purify`

| مورد | نتیجه |
|---|---|
| `composer.json` | `"stevebauman/purify": "^6.3"` — موجود |
| `composer.lock` | `stevebauman/purify` v6.3.2 و `ezyang/htmlpurifier` v4.19.1 قفل شده‌اند |
| `vendor/stevebauman/purify` | **ناموجود** (۲ پکیج در lock نصب نشده‌اند) |
| سازگاری PHP/Laravel | lock با PHP 8.4.22 و Laravel 13 تأیید `composer check-platform-reqs` |
| Service Provider | پس از نصب، Laravel package auto-discovery استاندارد پکیج اعمال می‌شود |

## اجرای `composer install --no-interaction --prefer-dist`

**وضعیت: BLOCKED (شبکهٔ محیط Agent)**

```
Failed to download … Network disabled, request canceled (GitHub zipball)
```

`composer update` اجرا نشد. نسخهٔ lock تغییر نکرد.

## `composer validate` / `check-platform-reqs`

- `composer.json` معتبر
- تمام platform reqs موفق (به‌جز پکیج‌های نصب‌نشده در vendor)

## `composer audit`

**BLOCKED** — دسترسی به `packagist.org/api/security-advisories` در همین محیط قطع است.

## تست‌های Article / Landing / Attraction (پس از Task B)

تا زمان نصب Purify، هر مسیری که `ArticleContentSanitizer` / `AttractionContentSanitizer` / Landing با Purify را لمس کند با **Error: Class Stevebauman\Purify\Facades\Purify not found** می‌افتد.

Suite کامل Task B: **۵۱ Error** مرتبط با Purify (تخمین از خروجی PHPUnit).

## اقدام پیشنهادی مالک (محیط لوکال با شبکه)

```powershell
cd D:\project\hotel-t\basicStructure
composer install --no-interaction --prefer-dist
composer audit
vendor\bin\phpunit tests/Feature/ArticleApiTest.php tests/Feature/LandingApiTest.php tests/Feature/AttractionApiTest.php
```