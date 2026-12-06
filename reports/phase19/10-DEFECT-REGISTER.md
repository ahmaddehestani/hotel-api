# ثبت نقص — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**فرمت ماشین:** [defects.json](defects.json)، [defects.csv](defects.csv)

## خلاصه بر اساس شدت

| P0 | P1 | P2 | P3 |
|---|---|---|---|
| 4 | 5 | 6 | 4 |

## فهرست (خلاصه)

| ID | P | عنوان |
|---|---|---|
| BUG-001 | 0 | Bootstrap: `config/cors.php` و `app()->environment()` |
| BUG-002 | 0 | `Hotel::attractions()` تکراری |
| REQ-001 | 0 | Phase 18 Sitemap/Robots پیاده‌سازی نشده؛ merge نادرست |
| DB-001 | 0 | Migration MySQL قابل اجرا نیست (سرویس DB) |
| BUG-003 | 1 | Parse Error در `LandingApiTest.php:199` |
| DOC-002 | 1 | Parse Error در سه فایل OpenAPI Schema |
| TEST-001 | 1 | ۲۳۱ تست Feature Error مشترک bootstrap |
| SEC-001 | 1 | الگوی ناامن/شکننده CORS در config cache path |
| INFRA-002 | 1 | `composer audit` انجام نشد |
| TEST-002 | 2 | ۱۵ تست Landing اجرا نشد |
| PERF-001 | 2 | کارایی Homepage اندازه‌گیری نشد |
| API-001 | 2 | `robots.txt` بدون Sitemap directive |
| DOC-001 | 2 | ناسازگاری ROADMAP و Git برای Phase 18 |
| SEC-002 | 2 | APP_DEBUG در env محلی |
| TEST-003 | 2 | تست ویدیو skipped تاریخی بازتولید نشد |
| PERF-002 | 3 | کش Homepage پیاده نشده |
| INFRA-001 | 3 | PHP 8.3 هدف اجرا نشد |
| DOC-003 | 3 | `api-endpoints.csv` access برای group routes تقریبی |
| PROC-001 | 3 | IMPLEMENTATION-STATUS با سورس Sitemap قدیمی |

جزئیات کامل، مراحل بازتولید و پیشنهاد اصلاح در `defects.json` است.