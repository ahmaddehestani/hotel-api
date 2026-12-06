# ویرایش سؤال مادر FAQ

- **روش و مسیر:** `PATCH /api/v1/admin/faq-bank/{scope}/items/{item}`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** فیلدهای question، answer، is_active و sort_order اختیاری‌اند.
- **اعتبارسنجی:** متن ساده است؛ HTML رد می‌شود؛ متن فارسی، emoji و newline حفظ می‌شوند. ورودی نامعتبر `422` می‌دهد.
- **قالب پاسخ:** پاسخ موفق با envelope `{data, message}`؛ فهرست بانک مادر با pagination استاندارد پروژه.
- **خطاهای اصلی:** `401`، `403`، `404` و `422`؛ rate limit با `429`.
- **OpenAPI:** عملیات در `app/OpenApi/FaqOpenApiOperations.php` ثبت شده است.
