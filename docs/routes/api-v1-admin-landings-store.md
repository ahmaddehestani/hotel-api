# ایجاد لندینگ

- **روش و مسیر:** `POST /api/v1/admin/landings`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** ایجاد پیش‌نویس؛ category، title، slug و content الزامی؛ published_at باید ISO-8601 همراه timezone باشد.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 401، 403، 422، 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
