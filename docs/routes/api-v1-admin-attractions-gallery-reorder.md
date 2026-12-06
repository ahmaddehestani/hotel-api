# api.v1.admin.attractions.gallery.reorder

- **روش:** `PUT`
- **URI:** `/api/v1/admin/attractions/{attraction}/gallery/order`
- **Route name:** `api.v1.admin.attractions.gallery.reorder`
- **Handler:** `App\Http\Controllers\Api\V1\Admin\AttractionController@reorderGallery`
- **احراز هویت:** Sanctum + role:admin
- **اعتبارسنجی:** Form Request مرتبط در `app/Http/Requests/`؛ routeهای خواندنی عمومی فقط queryهای ذکرشده را می‌پذیرند.

## رفتار

JSON با media_ids[]؛ همهٔ رسانه‌ها باید متعلق به گالری همین جاذبه باشند.

## پاسخ

از envelope مشترک API استفاده می‌شود: پاسخ موفق `{data, message}` و پاسخ صفحه‌بندی `{data, links, meta, message}`. Resourceها مطابق جزئیات `docs/API.md` هستند. خطای اعتبارسنجی `422` با `errors`، احراز هویت/نقش `401/403`، منبع ناموجود `404` و تعارض حذف دستهٔ درحال‌استفاده `409` است.

## کنترل امنیت

ورودی با Form Request اعتبارسنجی می‌شود. رسانه و رابطه‌ها با scope جاذبه/هتل مالکیت‌سنجی می‌شوند؛ هیچ فاصله‌ای به‌طور خودکار محاسبه نمی‌شود.

## وضعیت آزمون

تست‌های Feature مرتبط در `tests/Feature/AttractionApiTest.php` و `tests/Feature/SwaggerDocumentationTest.php` تعریف شده‌اند. اجرای PHPUnit و تولید زندهٔ Swagger در این محیط انجام نشده است (`NOT_RUN`).
