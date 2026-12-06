# جزئیات دسته‌بندی لندینگ

- **روش و مسیر:** `GET / HEAD /api/v1/admin/landing-categories/{landing_category}`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** نمایش دسته‌بندی با شناسه.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 401، 403، 404، 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
