# ممیزی تداخل PR #18 (merge `047edd0`)

**مبنا:** `361b9a46259a3ae30868b527237cc6d2c37c13bb`  
**بعد از PR:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**آمار Git:** 57 فایل، +1482 / −27 — **محتوا: گالری مشترک + جاذبه PR07/18، نه Sitemap**

## جمع‌بندی

PR با عنوان Phase 18 / Sitemap ادغام شده، اما diff فقط **Phase 07 gallery / shared media / hotel–attraction (مدل قدیمی)** است. **Sitemap در این merge نیست.** Patch صحیح Sitemap جداگانه در `07-SITEMAP-PATCH-RECOVERY.md` بررسی شده است.

## Migration — تداخل بحرانی

| Migration | محتوا | تداخل |
|---|---|---|
| `2026_12_06_000005_create_attraction_tables.php` | **قبلاً در master (Phase 13):** `attraction_categories`, `attractions`, `attraction_slug_histories`, `attraction_hotel` (فقط `distance_meters`, `sort_order`) | مرجع مصوب |
| `2026_12_03_000002_create_attractions_tables.php` | **اضافه‌شده در PR18:** `attraction_types`, `attractions`, `attraction_hotel` (با `drive_minutes`, `walk_minutes`, `timestamps`) | **تکراری نام جدول** — اجرای هر دو روی DB خالی **شکست** می‌خورد |
| `2026_12_03_000001_add_phase_07b_status_fields.php` | `is_active` روی gallery/amenity | ممکن است با ستون‌های موجود تداخل داشته باشد اگر قبلاً اضافه شده باشند |
| `2026_12_03_000003_create_hotel_gallery_media_table.php` | pivot گالری مشترک | **مستقل** — مفید |
| `2026_12_03_000004_create_shared_media_owner.php` | مالکیت رسانه مشترک | **مستقل** |

**سؤال ممیزی:** آیا `attractions` دوباره ایجاد می‌شود؟ — **بله، در صورت اجرای هر دو migration 000005 و 000002.** روی DB فقط Phase 13 اجرا شده باشد، migration 000002 با `create attractions` fail می‌شود.

## Model — تداخل

| مدل | وضعیت |
|---|---|
| `Hotel` | قبل از PR: یک `attractions()` مصوب Phase 13. PR **متد دوم** با pivot گسترده اضافه کرد → **BUG-002 (رفع شد)** |
| `Attraction` (Phase 13) vs schema PR18 (`attraction_type_id`) | دو طراحی موازی — تست `HotelAttractionApiTest` از `AttractionType` استفاده می‌کند؛ مدل `Attraction` Phase 13 از `category` استفاده می‌کند |
| `AttractionType` (PR18) | مدل جدید؛ با `AttractionCategory` Phase 13 هم‌پوشانی مفهومی |
| `GalleryMedia`, `HotelGalleryMedia`, `SharedMediaOwner` | افزودنی‌های PR — **مستقل و مفید** اگر migration تکراری حذف/ادغام شود |

## Route — تکراری / ناقص

| قرارداد | Phase 13 (موجود در `v1.php`) | PR18 (تست/مستندات) |
|---|---|---|
| جایگزینی گروهی | `PUT /admin/hotels/{hotel}/attractions` → `HotelAttractionController::replace` | همان در سورس |
| CRUD تکی attach/patch/delete | **وجود ندارد** | `HotelAttractionApiTest` و OpenAPI `HotelAttractionDocumentation` انتظار `POST/PUT/PATCH/DELETE .../hotels/{hotel}/attractions/{attraction}` دارند — **Route ثبت نشده** |
| `AttractionType` admin | در PR افزوده شده | با `AttractionCategory` Phase 13 تداخل محصولی |

## Service — ناسازگاری

| سرویس | نقش |
|---|---|
| `AttractionService::replaceHotelAttractions` | مصوب Phase 13 — استفاده در Controller فعلی |
| `HotelAttractionService` (PR18) | attach/update/detach تکی — **در Route وصل نیست**؛ Controller فعلی از `AttractionService` استفاده می‌کند |
| `HotelGalleryService`, `SharedGalleryMediaService` | گالری مشترک — معماری مجزا از Spatie مستقیم روی Hotel |

## قرارداد Phase 13

| بند | وضعیت پس از PR18 |
|---|---|
| `distance_meters` + `sort_order` + ترتیب pivot | در مدل Hotel **بازگردانده شد** (Task A) |
| Replace اتمیک `PUT .../attractions` | **IMPLEMENTED** |
| `AttractionHotelResource` / عمومی `nearby_attractions` | **در سورس**؛ تست‌های PR18 مسیر متفاوت می‌زنند |
| بدون drive/walk در pivot DB Phase 13 | **حفظ شد** در مدل؛ Request PR18 هنوز فیلدهای اضافی دارد |

## تغییرات ضروری و مستقل PR (پیشنهاد مالک — خارج Task A)

1. نگه‌داشت: `hotel_gallery_media`, `shared_media_owner`, سرویس‌های گالری مشترک، تست‌های `SharedGalleryMediaServiceTest` (با رفع route 404).
2. حذف/ادغام یا عدم اجرا: migration `2026_12_03_000002` و مدل `AttractionType` اگر Phase 13 مرجع است.
3. هم‌راست‌سازی: یا Routeهای تکی HotelAttraction + `HotelAttractionService`، یا حذف تست/OpenAPI PR18 و تکیه بر replace مصوب.
4. **جدا:** اعمال Patch Sitemap واقعی (`phase18-final.patch`).

## Revert

طبق دستور مالک **انجام نشد.** این سند برای تصمیم مرحله بعد است.