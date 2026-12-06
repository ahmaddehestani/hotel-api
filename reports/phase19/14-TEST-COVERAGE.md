# پوشش تست — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`

## پوشش کد (Code Coverage)

| ابزار | وضعیت |
|---|---|
| Xdebug | نصب نیست |
| PCOV | نصب نیست |
| گزارش درصد | **تولید نشد** — درصد ساختگی اعلام نشده |

## پوشش نیازمندی / Endpoint (منطقی)

| حوزه | پیاده‌سازی | تست نوشته شده | تست Pass در Phase 19 |
|---|---|---|---|
| Admin auth | بله | بله | خیر |
| Geography | بله | بله | خیر |
| Hotels / rooms | بله | بله | خیر |
| Pricing | بله | بله | خیر |
| Reviews | بله | بله | خیر |
| FAQ | بله | بله | خیر |
| Landing | بله | بله | بارگذاری نشد |
| Articles | بله | بله | خیر |
| Attractions | بله | بله | خیر |
| SEO / redirect | بله | بله | خیر |
| Banners / stories | بله | بله | خیر |
| Contact / views / settings | بله | بله | خیر |
| Homepage | بله | بله | خیر |
| Autocomplete | بله | بله | خیر |
| **Sitemap / Robots** | **خیر** | **خیر** | — |
| Swagger parity | جزئی | بله | خیر |

## تست‌های تکمیلی Phase 19

طبق دستور ممیزی، تست‌های Sitemap مرزی (noindex، حجم ۵۰k URL، …) **نوشته نشدند** چون قابلیت در سورس وجود ندارد و bootstrap مانع اجرای تست مکمل روی کد موجود است.

پس از پیاده‌سازی REQ-001 پیشنهاد می‌شود فایل جداگانه `tests/Feature/SitemapRobotsPhase18Test.php` (خارج از محدوده این ممیزی بدون تأیید اصلاح).

## شرایط مرزی دارای تست در سورس (اجرا نشده)

- `AutocompleteApiTest` — ی/ک، فاصله، حد طول، injection patterns
- `HomepageApiTest` — ساختار ۹ بخش
- `Phase08PricingTest` — تاریخ، overlap، quote
- `HotelGalleryUploadSecurityTest` — MIME/honeypot

## Skipped تاریخی

سه تست ویدیویی در گزارش Phase 01 — در اجرای Phase 19 **NOT_RUN**.

## جمع‌بندی

پوشش نوشتاری تست برای بسیاری ماژول‌های مصوب **خوب** است، اما **پوشش اجرایی در SHA فعلی نزدیک صفر** است (۱ assertion موفق).