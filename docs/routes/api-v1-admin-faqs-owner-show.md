# نمایش FAQهای یک مالک

- **روش و مسیر:** `GET /api/v1/admin/faqs/{scope}/{owner}`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** دو آرایهٔ جدا bank_items و custom_items؛ scopeهای owner شامل hotel، city، province، landing و article هستند؛ owner مقاله در Phase 12 به whitelist افزوده شده است.
- **اعتبارسنجی:** متن ساده است؛ HTML رد می‌شود؛ متن فارسی، emoji و newline حفظ می‌شوند. ورودی نامعتبر `422` می‌دهد.
- **قالب پاسخ:** پاسخ موفق با envelope `{data, message}`؛ فهرست بانک مادر با pagination استاندارد پروژه.
- **خطاهای اصلی:** `401`، `403`، `404` و `422`؛ rate limit با `429`.
- **OpenAPI:** عملیات در `app/OpenApi/FaqOpenApiOperations.php` ثبت شده است.
