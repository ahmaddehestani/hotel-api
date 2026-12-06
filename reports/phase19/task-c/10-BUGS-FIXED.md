# Task C — باگ‌های رفع‌شده (خلاصه)

## اپلیکیشن / API

- قیمت‌گذاری و فیلتر هتل (`HotelPriceQuery`, روابط `Hotel`)
- Landing، Article، Attraction، Gallery (validation / route / media)
- CORS و پیکربندی امنیت تست
- Sitemap / robots (کنترلر، coordinator، تست‌ها)
- Migrationها: حذف تداخل `2026_12_03_000002_create_attractions_tables`، اصلاح RuntimeException در migrationهای Phase 07/08

## OpenAPI (نمونه‌های کلیدی این جلسه)

- ارجاع `AmenityCategoryUpdateRequest` / `AmenityUpdateRequest` در operationهای update
- `AttractionOpenApiOperations`: body ویرایش → `*UpdateRequest`؛ حذف operationهای تکراری legacy در `AttractionDocumentation`
- پارامتر صفحه‌بندی و پاسخ‌های 422/429 در spec
- Sitemap: پاسخ 429
- تقسیم schemaهای request برای پایداری تولید spec

## تست

- `SwaggerDocumentationTest`: `RoomWriteRequest.required` شامل `meal_plans` (هم‌راستا با `RoomRequest` و `HotelRoomApiTest`)

## امنیت

- بدون حذف Sanctum/admin gate
- بدون commit credential