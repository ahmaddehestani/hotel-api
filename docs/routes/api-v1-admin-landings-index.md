# فهرست مدیریتی لندینگ

- **روش و مسیر:** `GET / HEAD /api/v1/admin/landings`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** همهٔ وضعیت‌ها با فیلترهای q، landing_category_id، is_active، is_published، is_featured_homepage و pagination.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 401، 403، 422، 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
