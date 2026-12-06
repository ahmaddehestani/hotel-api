# آمادگی Production — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**نتیجه:** **NOT READY**

## چک‌لیست

| مورد | وضعیت | توضیح |
|---|---|---|
| PHP نسخه هدف | PARTIAL | 8.4.22 اجرا شد؛ 8.3 NOT_RUN |
| وابستگی‌ها قفل‌شده | PASS | vendor موجود |
| `APP_DEBUG=false` در Production | NOT_VERIFIED | env محلی true |
| Bootstrap / `artisan migrate` | **FAIL** | BUG-001 |
| تست‌های خودکار Pass | **FAIL** | ۱/۲۴۷ Pass |
| Migration MySQL اثبات‌شده | **BLOCKED** | DB-001 |
| Secrets در repo | PASS | `.env` gitignore (فرض standard Laravel) |
| CORS Production allowlist | PARTIAL | نیاز `CORS_ALLOWED_ORIGINS` — runtime نشد |
| HTTPS / Reverse proxy | NOT_VERIFIED | محیط سرور |
| Storage permissions | NOT_VERIFIED | |
| Swagger در Production بسته | PARTIAL | پیش‌فرض بسته؛ opt-in |
| Sitemap/Robots لحظه‌ای | **FAIL** | REQ-001 |
| Frontend URL / OPEN-007 | OPEN | تصمیم مالک |
| Backup / Queue | OUT_OF_SCOPE | طبق spec |

## موانع انتشار (به ترتیب)

1. رفع bootstrap (CORS config).
2. رفع Fatal `Hotel` model.
3. اجرای موفق suite تست و رفع شکست‌ها.
4. پیاده‌سازی و تست Sitemap/Robots مصوب.
5. Migration روی staging DB و سپس Production با مجوز جداگانه.

## Queue / Scheduler

پیش‌فرض `sync`؛ وابستگی عملیاتی به cron برای Sitemap **مصوب نیست** (تولید لحظه‌ای).

## تأیید سرور

موارد SSL، firewall Swagger، سرو robots روی دامنه Frontend — **NOT_VERIFIED**.