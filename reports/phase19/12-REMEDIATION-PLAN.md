# برنامه اصلاح — Phase 19

**پیش‌نیاز:** تأیید مالک برای تغییر سورس (خارج از محدوده ممیزی خالص).

## فاز A — رفع بحرانی (P0)

| گام | نقص | اقدام پیشنهادی | وابستگی |
|---|---|---|---|
| A1 | BUG-001 | در `config/cors.php` به‌جای `app()->environment()` از `env('APP_ENV') === 'production'` یا defer کردن محاسبه origins به ServiceProvider | — |
| A2 | BUG-002 | ادغام دو `attractions()` در `Hotel.php`؛ یک pivot با ستون‌های مصوب | A1 برای تست |
| A3 | BUG-003 | اصلاح رشته SQL در `LandingApiTest.php:199` (حذف escape اشتباه) | — |
| A4 | REQ-001 | پیاده‌سازی واقعی Phase 18: routes `sitemap.xml`, `robots.txt`, service تولید لحظه‌ای | SEO موجود |
| A5 | DB-001 | بالا آوردن MySQL؛ DB `hotel_api_phase19_test`؛ `php artisan migrate` فقط روی آن | محیط |

## فاز B — کیفیت (P1)

| گام | نقص | اقدام |
|---|---|---|
| B1 | DOC-002 | تعمیر bracket در OpenApi Schema files |
| B2 | TEST-001 | اجرای کامل `php artisan test`؛ رفع شکست‌های باقیمانده |
| B3 | INFRA-002 | `composer audit` در CI با شبکه |
| B4 | SEC-001 | بازبینی CORS پس از A1 با تست CorsConfigurationTest |

## فاز C — تکمیل (P2/P3)

- تست‌های تکمیلی Sitemap: noindex، حجم URL، lastmod (پس از A4).
- PERF-001: benchmark Homepage با query log.
- همگام‌سازی `IMPLEMENTATION-STATUS.md` و `ROADMAP.md` با واقعیت Git (PROC-001).

## ترتیب پیشنهادی

```mermaid
flowchart LR
  A1[BUG-001 CORS] --> A2[BUG-002 Hotel]
  A1 --> B2[Full tests]
  A2 --> B2
  A3[BUG-003 Landing test] --> B2
  B1[OpenAPI schemas] --> Swagger[Swagger generate]
  A4[Phase 18 Sitemap] --> SitemapTests[Edge case tests]
  A5[MySQL migrate test] --> Deploy[Staging deploy]
  B2 --> Deploy
```

## خارج از محدوده این برنامه

Upgrade پکیج‌ها، تغییر رمز مدیر، deploy Production، merge بدون PR — فقط با دستور صریح مالک.