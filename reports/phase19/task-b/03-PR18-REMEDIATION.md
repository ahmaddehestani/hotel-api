# Task B — PR #18 Remediation

مبنا: `reports/phase19/task-a/02-PR18-CONFLICT-AUDIT.md` — **Revert کامل انجام نشد.**

## اقدامات سورس

| حوزه | اقدام | دلیل |
|---|---|---|
| Migration `2026_12_03_000002` | **حذف فایل** | تکرار `attractions` / `attraction_hotel` با `2026_12_06_000005` (Phase 13) |
| Migrationهای `000001`, `000003`, `000004` | نگه‌داری | گالری مشترک و فیلدهای Phase 07B |
| `Hotel::attractions()` | بدون تغییر (Task A) | یک relation مصوب Phase 13 |
| Routes گالری | **افزودن** `PATCH …/category`, `PATCH …/media`, `POST attach`, `DELETE /admin/gallery/media/{media}` | Controller از PR موجود بود؛ route در `v1.php` ثبت نشده بود |
| جاذبهٔ هتل | نگه‌داشتن **فقط** `PUT /admin/hotels/{hotel}/attractions` | قرارداد Phase 13؛ CRUD تکی PR18 route ندارد |
| `AttractionType*` (مدل/کنترلر/OpenAPI) | **بدون حذف کد** | مرده در runtime (route ثبت نشده)؛ حذف گسترده خارج محدودهٔ حداقلی |
| تست `HotelAttractionApiTest` | بازنویسی روی Phase 13 / `nearby_attractions` | تست PR18 POST/PATCH مسیر مصوب نداشت |
| تست `AttractionManagementApiTest` | بازنویسی روی `attraction-categories` + admin attractions | جایگزین `attraction-types` |
| `HotelAttractionResourceTest` | `HotelAttractionResource` + `distance_meters` | جایگزین `AttractionResource` / `distance_kilometers` PR18 |

## موارد نیازمند تصمیم مالک (آینده)

- حذف یا ادغام `HotelAttractionDocumentation.php` و docs قدیمی `api-v1-admin-hotels-attractions-*` (قرارداد attach/patch).
- حذف یا wiring `AttractionTypeController` در صورت عدم نیاز محصولی.
- `HotelAttractionService` بدون route — نگه‌داری یا حذف در فاز جداگانه.

## Sitemap

محتوای واقعی Phase 18 از **`phase18-final.patch`** اعمال شد (جدا از بدنهٔ اشتباه PR18).