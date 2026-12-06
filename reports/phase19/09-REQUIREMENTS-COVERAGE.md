# تطبیق نیازمندی‌ها — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**مرجع:** `HOTEL-API-MASTER-SPEC.md`، `DECISIONS.md` (فقط APPROVED)  
**جزئیات CSV:** [requirements-coverage.csv](requirements-coverage.csv)

## خلاصه وضعیت

| وضعیت | تفسیر |
|---|---|
| IMPLEMENTED | کد و route در سورس هست |
| PARTIAL | پیاده‌سازی ناقص یا runtime اثبات نشده |
| NOT_IMPLEMENTED | در محدوده مصوب نیست |
| NOT_APPLICABLE | خارج از محدوده محصول |
| NOT_VERIFIED | بدون اجرای موفق |

## نمونه بندهای حیاتی

| بخش / تصمیم | نیازمندی | پیاده‌سازی | تست اجرا | نتیجه واقعی |
|---|---|---|---|---|
| دامنه محصول | API-only، بدون رزرو آنلاین | IMPLEMENTED | — | NOT_APPLICABLE رزرو |
| AUTH | یک مدیر، Sanctum | IMPLEMENTED | FAIL | NOT_VERIFIED |
| GEO-001.. | استان/شهر/خیابان | IMPLEMENTED | FAIL | NOT_VERIFIED |
| ROOM/PRICE | اتاق، قیمت تقویم | IMPLEMENTED | FAIL | NOT_VERIFIED |
| REVIEW-* | نظر هتل/مقاله | IMPLEMENTED | FAIL | NOT_VERIFIED |
| FAQ | بانک و مالک | IMPLEMENTED | FAIL | NOT_VERIFIED |
| SEO-007 APPROVED | Sitemap + robots پویا | **NOT_IMPLEMENTED** | خیر | **FAIL** |
| OPEN-007 OPEN | دامنه Frontend | تصمیم باز | — | NOT_VERIFIED canonical |
| Phase 17 | Homepage بدون کش | PARTIAL | FAIL | NOT_VERIFIED |
| Phase 18 | Sitemap لحظه‌ای بدون cron | NOT_IMPLEMENTED | — | FAIL (REQ-001) |

## Phase 18 — شکاف مصوب

پیام merge commit `047edd0` به Phase 18 اشاره می‌کند، اما diff همان commit شامل **گالری مشترک و جاذبه** است و **هیچ** فایل Sitemap/Robots. `ROADMAP.md` هنوز Phase 18 را **PENDING** می‌داند — با تاریخچه Git ناسازگاری فرایندی.

## تصمیم‌های باز

موارد `OPEN-*` و `PROPOSED` به‌عنوان نقص قطعی Product ثبت **نشدند**؛ در CSV با `NOT_APPLICABLE` یا `OPEN_DECISION` علامت خورده‌اند.

## انطباق کلی

در SHA فعلی **انطباق runtime با Master Spec اثبات نشده**؛ بیشتر ماژول‌های هسته در سورس موجودند اما Sitemap/Robots و اجرای تست مانع اعلام انطباق است.