# بارگذاری یا جایگزینی تصویر لندینگ

- **روش و مسیر:** `POST /api/v1/admin/landings/{landing}/featured-image`
- **احراز هویت:** Sanctum Bearer و نقش admin.
- **رفتار:** multipart/form-data با فیلد file؛ اعتبارسنجی محتوای تصویر واقعی و ذخیره در collection تک‌فایلی featured_image.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 401، 403، 404، 422، 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
