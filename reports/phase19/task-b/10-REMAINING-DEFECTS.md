# Task B — نقص‌های باقی‌مانده

## G1 — Purify نصب‌نشده (بحرانی)

| | |
|---|---|
| تست‌های تحت تأثیر | ~۵۱ Error + شماری از ۲۷ Failure (500 در API) |
| خطا | `Class "Stevebauman\Purify\Facades\Purify" not found` |
| علت | `composer install` در Agent: شبکه غیرفعال |
| انتظار | Sanitize HTML با Purify واقعی |
| اصلاح | `composer install --prefer-dist` روی ماشین مالک |
| شدت | **بحرانی** |
| وابستگی | هیچ |

## G2 — Swagger parity tests

| | |
|---|---|
| تست | `SwaggerDocumentationTest` (۳ failure) |
| علت | شمارش route ۲۴۴ vs ۲۲۶؛ componentهای قدیمی؛ envelope upload |
| شدت | متوسط |
| وابستگی | تصمیم روی شمارش HEAD و scope تست |

## G3 — MySQL

| | |
|---|---|
| شدت | محیط |
| اصلاح | راه‌اندازی سرویس محلی |

## G4 — Pricing / Landing جزئی

- `Phase08PricingTest::test_hotel_listing_selects_same_plan…`
- `LandingApiTest::test_landing_phase_does_not_create_article…`
- وابسته به Purify یا داده/SEED — بررسی پس از G1

## G5 — مستندات OpenAPI مرده PR18

- `HotelAttractionDocumentation`, `AttractionDocumentation` (attraction-types)
- شدت: پایین تا متوسط

## Skipped (۷ در گزارش PHPUnit)

| فایل | علت |
|---|---|
| `HotelGalleryUploadSecurityTest` | ۴× fixture ویدیو/ffmpeg/OGG |
| `PromoApiTest` | ffmpeg/ffprobe برای story video (چند مسیر skip در همان کلاس؛ جمع‌بندی PHPUnit = 7) |

Skipها **موفق محسوب نمی‌شوند**؛ ابزار/فایل نمونه لازم است.