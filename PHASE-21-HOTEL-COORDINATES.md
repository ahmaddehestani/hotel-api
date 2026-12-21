# Phase 21 — مختصات جغرافیایی هتل

مبنا: `151ea7eb7effd6920b85c64745c166bd4831ae6d`، شاخه `phase/21-hotel-coordinates`.

## پیاده‌سازی

- بررسی همه Migrationهای موجود: ستون latitude و longitude وجود نداشت.
- Migration افزایشی `2026_12_21_000001_add_coordinates_to_hotels_table.php`: latitude decimal(10,8)، longitude decimal(11,8)، هر دو nullable، بدون داده فرضی، rollback با حذف دو ستون.
- `Hotel`، `HotelRequest`، `HotelResource` و `AdminHotelResource`: ذخیره دقیق، اعتبارسنجی جفت نهایی با تفکیک omission/null، خروجی عدد یا null. در مسیر update قفل موجود SlugReservationService و بررسی مجدد جفت در رویداد saving مانع ثبت جفت ناقص ناشی از تغییر هم‌زمان می‌شوند.
- OpenAPI: HotelWriteRequest، HotelUpdateRequest، HotelResource، AdminHotelResource؛ مسیرها و envelope پیشین حفظ شده‌اند.
- مستندات API و مسیرهای موجود، ROADMAP و IMPLEMENTATION-STATUS به‌روز شدند.
- تست جدید HotelCoordinatesTest و schema مشترک تست: ایجاد، ویرایش جزئی، null، صفر، محدوده، خروجی مدیریت و عمومی، خطای 422 و دسترسی.

## بررسی

تغییرات فقط روی شاخه کاری و از طریق اتصال GitHub انجام می‌شوند. PHP، Composer و checkout قابل استفاده در این محیط وجود ندارند؛ PHPUnit، MySQL، Migration و Swagger generation همگی NOT_RUN هستند. Migration روی Production اجرا نشده است. هیچ وابستگی، نقشه، مسیریابی، Geocoding یا جستجوی مکانی اضافه نشده است.
