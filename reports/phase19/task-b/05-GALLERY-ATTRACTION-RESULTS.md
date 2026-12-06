# Task B — گالری و جاذبه‌ها

## Routeهای افزوده‌شده (`routes/api/v1.php`)

- `PATCH /api/v1/admin/hotels/{hotel}/gallery/media/{media}/category`
- `PATCH /api/v1/admin/hotels/{hotel}/gallery/media/{media}`
- `POST /api/v1/admin/hotels/{hotel}/gallery/media/{media}` (attach)
- `DELETE /api/v1/admin/gallery/media/{media}` (`destroyUnusedMedia` → 409 هنگام استفاده)

## تست‌های هدف

| تست | نتیجه Task B (بدون Purify در vendor) |
|---|---|
| `SharedGalleryMediaServiceTest` | **موفق** (شامل DELETE admin gallery → 409) |
| `HotelGalleryUploadSecurityTest` | بخش بزرگی موفق؛ ۴ skip ویدیو/ffmpeg (مانند Task A) |
| `HotelAttractionApiTest` | auth OK؛ سناریوی public با ایجاد `Attraction` → **Error Purify** |
| `AttractionManagementApiTest` | categories OK تا ایجاد attraction با HTML → **500 Purify** |
| `HotelAttractionResourceTest` | **موفق** |
| `AttractionApiTest` (Phase 13) | در suite کامل: خطاهای Purify روی محتوا |

## قرارداد مصوب

- جایگزینی گروهی: `PUT /api/v1/admin/hotels/{hotel}/attractions`
- خروجی عمومی هتل: `data.nearby_attractions` با `HotelAttractionResource`
- بدون endpointهای POST/PATCH/DELETE تکی PR18