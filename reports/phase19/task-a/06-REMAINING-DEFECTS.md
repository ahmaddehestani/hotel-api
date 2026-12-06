# نقص‌های باقی‌ماننده — پس از Task A

## رفع‌شده در Task A

BUG-001, BUG-002, BUG-003, DOC-002 (سه فایل Schema)

## باز — محیط / وابستگی

| ID | شدت | عنوان |
|---|---|---|
| INFRA-003 | P1 | پکیج `stevebauman/purify` در `composer.json` اما **در vendor نصب نیست** — `composer install` لازم |
| DB-001 | P0 | MySQL connection refused — Migration واقعی BLOCKED |
| INFRA-002 | P2 | `composer audit` اجرا نشده (شبکه) |

## باز — PR #18 / معماری

| ID | شدت | عنوان |
|---|---|---|
| REQ-001 | P0 | Sitemap/Robots هنوز در master نیست |
| PR18-001 | P0 | دو migration برای `attractions` / `attraction_hotel` |
| PR18-002 | P1 | Routeهای HotelAttraction تکی vs تست PR18 |
| PR18-003 | P1 | `HotelAttractionRequest` با فیلدهای drive/walk vs schema Phase 13 |

## باز — مستندات / Swagger

| ID | شدت | عنوان |
|---|---|---|
| DOC-003 | P1 | `PromoOpenApiOperations.php:58` — `Unknown named parameter $type` |
| DOC-004 | P2 | شکست 6 تست `SwaggerDocumentationTest` |

## باز — تست / رفتار

| ID | شدت | عنوان |
|---|---|---|
| TEST-004 | P2 | 84 Failure تجاری/محیطی (جزئیات در `05-TEST-RESULTS-AFTER-FIX.md`) |
| TEST-005 | P3 | 7 skipped ویدیو/fixture |

## Production Ready

**خیر** — Purify، MySQL، Sitemap، Swagger کامل و Pass suite هنوز برقرار نیست.