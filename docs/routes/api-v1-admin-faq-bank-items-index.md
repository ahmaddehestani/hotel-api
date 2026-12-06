# فهرست بانک مادر FAQ

- **روش و مسیر:** `GET /api/v1/admin/faq-bank/{scope}/items`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** صفحه‌بندی‌شده بر اساس حوزه، مرتب‌سازی sort_order و سپس id؛ q برای جست‌وجو.
- **اعتبارسنجی:** متن ساده است؛ HTML رد می‌شود؛ متن فارسی، emoji و newline حفظ می‌شوند. ورودی نامعتبر `422` می‌دهد.
- **قالب پاسخ:** پاسخ موفق با envelope `{data, message}`؛ فهرست بانک مادر با pagination استاندارد پروژه.
- **خطاهای اصلی:** `401`، `403`، `404` و `422`؛ rate limit با `429`.
- **OpenAPI:** عملیات در `app/OpenApi/FaqOpenApiOperations.php` ثبت شده است.
