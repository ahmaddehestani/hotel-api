# جایگزینی تخصیص‌های مادر

- **روش و مسیر:** `PUT /api/v1/admin/faqs/{scope}/{owner}/bank-items`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** faq_bank_item_ids به‌صورت اتمیک جایگزین می‌شود؛ شناسهٔ تکراری یا scopeهای معتبر شامل hotel، city، province، landing و article هستند؛ تخصیص خارج از scope با 422 رد می‌شود.
- **اعتبارسنجی:** متن ساده است؛ HTML رد می‌شود؛ متن فارسی، emoji و newline حفظ می‌شوند. ورودی نامعتبر `422` می‌دهد.
- **قالب پاسخ:** پاسخ موفق با envelope `{data, message}`؛ فهرست بانک مادر با pagination استاندارد پروژه.
- **خطاهای اصلی:** `401`، `403`، `404` و `422`؛ rate limit با `429`.
- **OpenAPI:** عملیات در `app/OpenApi/FaqOpenApiOperations.php` ثبت شده است.
