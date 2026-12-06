# نتایج تست — پس از Task A

**دستور:**

```text
php artisan test --log-junit reports/phase19/task-a/phpunit-results-after-fix.xml
```

| شاخص | Baseline (قبل) | بعد از Task A |
|---|---|---|
| Tests شناسایی‌شده | 247 | **247** |
| Tests اجراشده | 232 (15 Parse) | **247** |
| **Passed** | 1 | **156** |
| **Failed** | 0 | **84** |
| **Errors** | 231 | **0** |
| **Skipped** | 0 | **7** |
| **Assertions** | 1 | **2117** |
| Duration | ~7.4s (partial) | **~26.9s** |
| Exit code | 2 | **2** |

JUnit: `reports/phase19/task-a/phpunit-results-after-fix.xml`

## ایزولاسیون قبل از اجرا

- SQLite `:memory:` از طریق `phpunit.xml` force و assert در `TestCase` — **PASS**
- اتصال MySQL در تست‌ها استفاده نشد (سرویس در دسترس نبود)
- Storage تست در مسیر temp مجزا — **PASS**

## Skipped (7)

تست‌های ویدیویی/رسانه در `HotelGalleryUploadSecurityTest` (سه مورد تاریخی + موارد وابسته به fixture) — همان رفتار گزارش‌های فازهای قبل؛ **موفق محسوب نمی‌شوند.**

## گروه‌بندی Failureها (84) — علت مشترک

| گروه | تقریبی | علت | نمونه |
|---|---|---|---|
| **A — Purify نصب نیست** | ~45+ | `vendor/stevebauman/purify` وجود ندارد؛ `Class "Stevebauman\Purify\Facades\Purify" not found` | `ArticleApiTest`, `LandingApiTest`, `AttractionApiTest`, بخشی SEO |
| **B — Swagger / PromoOpenApi** | 6 | `PromoOpenApiOperations` attribute `$type` → `/docs` برمی‌گرداند 404 | `SwaggerDocumentationTest` |
| **C — PR18 HotelAttraction routes** | 3 | تست‌ها `POST/PATCH/DELETE .../hotels/{id}/attractions/{id}`؛ فقط `PUT replace` در routes | `HotelAttractionApiTest` |
| **D — گالری / Route admin** | ~15 | آپلود گالری؛ انتظار 200/422 دریافت 404 یا مسیر تغییرکرده PR18 | `HotelGalleryUploadSecurityTest` |
| **E — سایر Assertion** | ~15 | Pricing فیلتر، CORS preflight، SharedGallery 409→404، Resource unit، Contact views، ... | پراکنده |

**توجه:** Failureهای گروه A–E خارج از محدوده Task A (رفع bootstrap/syntax) عمداً **اصلاح نشدند**؛ فقط گزارش شدند.

## مقایسه با Baseline

- مانع bootstrap (**231 Error یکسان**) **برطرف شد**.
- **156** تست Feature/Unit که قبلاً اجرا نمی‌شدند اکنون Pass شده‌اند.
- کیفیت کلی suite: **PARTIAL** — نیازمند Purify، Swagger Promo، هم‌راست‌سازی PR18.