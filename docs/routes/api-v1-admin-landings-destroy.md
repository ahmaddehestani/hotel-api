# حذف لندینگ

- **روش و مسیر:** `DELETE /api/v1/admin/landings/{landing}`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** حذف Landing و داده‌های وابستهٔ FAQ، تصویر، انتخاب هتل و slug history؛ هتل‌ها و سؤالات مادر حفظ می‌شوند.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 401، 403، 404، 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
