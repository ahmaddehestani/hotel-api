# فهرست دسته‌بندی عمومی لندینگ

- **روش و مسیر:** `GET / HEAD /api/v1/landing-categories`
- **احراز هویت:** عمومی.
- **رفتار:** فقط دسته‌های فعال، مرتب بر اساس sort_order و نام و شناسه؛ پاسخ collection.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
