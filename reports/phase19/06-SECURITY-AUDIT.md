# ممیزی امنیت — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**روش:** بازبینی سورس + تست‌های planned؛ تست مخرب روی Production انجام نشد.

## یافته‌های تأییدشده با شواهد اجرایی

| ID | شدت | عنوان | شواهد |
|---|---|---|---|
| BUG-001 | P0 | عدم بالا آمدن application | `php artisan` و ۲۳۱ تست Feature Error — سرویس در دسترس نیست |
| BUG-002 | P0 | Fatal مدل Hotel | `php -l` / `php -r require Hotel` — redeclare `attractions()` |
| REQ-001 | P0 | نبود Sitemap/Robots پویا | جستجوی سورس — بدون route؛ robots استاتیک |

## یافته‌های ایستا (runtime NOT_VERIFIED)

| ID | شدت | موضوع | فایل / محل |
|---|---|---|---|
| SEC-001 | P1 | CORS در config زمان boot به `app()` وابسته است | `config/cors.php` |
| SEC-002 | P2 | `APP_DEBUG=true` در `.env` محلی | محیط local — ریسک Production اگر کپی شود |
| SEC-003 | P2 | Swagger در testing/local باز است | `SwaggerDocumentationAccess` — عمدی؛ Production نیاز opt-in |
| SEC-004 | NOT_VERIFIED | Rate limit endpoints | throttle روی autocomplete/contact/views در route تعریف شده — اجرا نشد |
| SEC-005 | NOT_VERIFIED | HTML Purify روی مقاله/لندینگ/جاذبه | سرویس‌های sanitizer موجود — تست اجرا نشد |
| SEC-006 | NOT_RUN | `composer audit` | شبکه timeout |

## تست‌های امنیتی موجود (اجرا نشده)

- `HotelGalleryUploadSecurityTest` — MIME، اندازه، spoofing.
- `AdminAuthenticationTest` — login، نقش، rate limit.
- `ApiExceptionResponseTest` — عدم افشای SQL/stack در پاسخ عمومی.
- `CorsConfigurationTest`, `SecurityConfigurationTest`.

همه به bootstrap وابسته و در اجرای Phase 19 **Error** شدند.

## موارد بررسی‌نشده

- IDOR روی resourceهای admin — **NOT_VERIFIED**
- CORS واقعی با Origin جعل‌شده — **NOT_VERIFIED**
- File upload روی استوری ویدیو ۵۰MiB — **NOT_VERIFIED** (تست‌های ویدیو تاریخی skipped)

## شمارش یافته امنیتی (طبق ثبت نقص)

| شدت | تعداد (با برچسب SEC/BUG/REQ مرتبط امنیت) |
|---|---|
| P0 | 3 |
| P1 | 1 |
| P2 | 2 |
| NOT_VERIFIED / NOT_RUN | 4+ |

## جمع‌بندی

تا رفع BUG-001 و BUG-002، **ممیزی امنیت runtime عملاً انجام نشده است.** طراحی سطح بالا (Sanctum، role admin، fake mail در تست، Purify، ValidMediaUpload) در سورس دیده می‌شود اما **اثبات نشده است.**