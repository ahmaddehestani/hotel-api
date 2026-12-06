# Task C — Swagger / OpenAPI

## تست خودکار

```
php artisan test --filter=SwaggerDocumentationTest
```

| تست | نتیجه |
|---|---|
| UI در testing | PASS |
| Production gate | PASS |
| OpenAPI 3.1 | PASS |
| ۲۴۴ route نام‌دار v1 ↔ operations | PASS |
| Schema/components + usage | PASS |
| Success envelopes | PASS |
| Pagination / upload | PASS |
| بدون secret در JSON | PASS |

## علت‌های اصلی رفع‌شده

1. **swagger-php cleanup:** schemaهای `*UpdateRequest` بدون `$ref` در operation حذف می‌شدند → ارجاع PUT/PATCH به `*UpdateRequest` و حذف operationهای تکراری در `AttractionDocumentation`.
2. **تقسیم فایل‌های schema** (محدودیت attribute روی کلاس‌های بزرگ): `ApiRequestUpdateSchemas*`, `Amenity*UpdateRequestSchema`, `HotelTypeWriteRequestSchema`, `MissingWriteRequestSchemas`.
3. **پارامتر `page` / `per_page` / `q`** روی چند index صفحه‌بندی‌شده.
4. پاسخ **422** برای queryهای validated و **429** برای همهٔ operationهای `api_v1_*` و sitemap/robots.
5. assertion `RoomWriteRequest.required` در تست با قرارداد واقعی (`meal_plans` الزامی در POST) هم‌راستا شد.

## تطابق route ↔ spec

`php reports/phase19/task-c/compare-openapi.php`:

- expected operations: **359**
- actual operations: **359**
- missing / extra: خالی