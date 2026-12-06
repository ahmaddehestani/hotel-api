# api.v1.attractions.index

- **روش:** `GET / HEAD`
- **URI:** `/api/v1/attractions`
- **Route name:** `api.v1.attractions.index`
- **Handler:** `App\Http\Controllers\Api\V1\AttractionController@index`
- **احراز هویت:** عمومی
- **اعتبارسنجی:** Form Request مرتبط در `app/Http/Requests/`؛ routeهای خواندنی عمومی فقط queryهای ذکرشده را می‌پذیرند.

## رفتار

فقط جاذبه‌های فعال و منتشرشده با دستهٔ فعال و شهر دارای استان؛ فیلتر category_id، city_id، province_id، q، page و per_page.

## پاسخ

از envelope مشترک API استفاده می‌شود: پاسخ موفق `{data, message}` و پاسخ صفحه‌بندی `{data, links, meta, message}`. Resourceها مطابق جزئیات `docs/API.md` هستند. خطای اعتبارسنجی `422` با `errors`، احراز هویت/نقش `401/403`، منبع ناموجود `404` و تعارض حذف دستهٔ درحال‌استفاده `409` است.

## کنترل امنیت

ورودی با Form Request اعتبارسنجی می‌شود. رسانه و رابطه‌ها با scope جاذبه/هتل مالکیت‌سنجی می‌شوند؛ هیچ فاصله‌ای به‌طور خودکار محاسبه نمی‌شود.

## وضعیت آزمون

تست‌های Feature مرتبط در `tests/Feature/AttractionApiTest.php` و `tests/Feature/SwaggerDocumentationTest.php` تعریف شده‌اند. اجرای PHPUnit و تولید زندهٔ Swagger در این محیط انجام نشده است (`NOT_RUN`).
