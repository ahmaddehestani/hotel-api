# فهرست عمومی لندینگ

- **روش و مسیر:** `GET / HEAD /api/v1/landings`
- **احراز هویت:** عمومی.
- **رفتار:** فقط لندینگ فعال و منتشرشده با دسته فعال؛ جستجو در title/excerpt، category_id و pagination؛ ترتیب انتشار نزولی و id پایدار.
- **اعتبارسنجی:** ورودی نامعتبر `422` می‌دهد؛ جزئیات فیلدها در Form Request متناظر آمده است.
- **قالب پاسخ:** envelope استاندارد پروژه با Resource متناظر؛ pagination در endpointهای فهرست مدیریتی و عمومی فعال است.
- **خطاهای اصلی:** 422، 429.
- **OpenAPI:** عملیات در `app/OpenApi/LandingOpenApiOperations.php` ثبت شده است.
