# حذف FAQ اختصاصی مالک

- **روش و مسیر:** `DELETE /api/v1/admin/faqs/{scope}/{owner}/custom/{faq}`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** حذف فقط پس از تطبیق scope و مالک انجام می‌شود.
- **دامنهٔ مالک:** `hotel`, `city`, `province`, `landing`, `article`؛ مالک Article در Phase 12 فعال شده است.
- **اعتبارسنجی:** متن ساده است؛ HTML رد می‌شود؛ متن فارسی، emoji و newline حفظ می‌شوند. ورودی نامعتبر `422` می‌دهد.
- **قالب پاسخ:** پاسخ موفق با envelope `{data, message}`؛ فهرست بانک مادر با pagination استاندارد پروژه.
- **خطاهای اصلی:** `401`، `403`، `404` و `422`؛ rate limit با `429`.
- **OpenAPI:** عملیات در `app/OpenApi/FaqOpenApiOperations.php` ثبت شده است.
