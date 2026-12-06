# ممیزی کارایی — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**وضعیت:** **NOT_RUN** برای اندازه‌گیری HTTP/Query به‌دلیل شکست bootstrap.

## برنامه اندازه‌گیری (اجرا نشده)

مسیرهای هدف: لیست/جزئیات هتل، قیمت، مقالات، Homepage، Autocomplete، Sitemap (موجود نیست).

## بررسی ایستای Homepage / Autocomplete

| موضوع | مشاهده سورس | وضعیت اندازه‌گیری |
|---|---|---|
| Homepage — چند بخش با query جدا | `HomepageService` چندین `::query()` با `with()` | NOT_RUN |
| قیمت هتل در homepage | `selectSub` از `HotelPriceQuery` | NOT_RUN |
| Autocomplete | `whereRaw` + `orderByRaw` روی نام نرمال‌شده | NOT_RUN |
| کش Homepage | عمداً NOT_IMPLEMENTED | بدهی فنی |

## EXPLAIN / دیتابیس

MySQL در دسترس نبود — **BLOCKED**.

## PERF ثبت‌شده

| ID | شدت | عنوان |
|---|---|---|
| PERF-001 | P2 | عدم اندازه‌گیری Query count و زمان Homepage در runtime |
| PERF-002 | P3 | نبود کش Homepage (نیازمندی باز / بدهی ثبت‌شده در Phase 17) |

## جمع‌بندی

نتایج عددی ارائه **نشده** تا از تخمین جلوگیری شود. پس از رفع bootstrap، پیشنهاد: اجرای تست با `DB::listen` یا Telescope غیرفعال در testing برای شمارش query روی `GET /api/v1/homepage`.