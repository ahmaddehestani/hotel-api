# مدیریت تنظیمات SEO

مسیر: `/api/v1/admin/seo/{type}/{key}` با متدهای GET/HEAD، PUT و DELETE. دسترسی با Sanctum و نقش admin است.

نوع مجاز: `hotel`, `article`, `landing`, `attraction`, `city`, `province`, `static_page`. کلید موجودیت شناسه عددی و کلید صفحه ثابت یکی از `homepage`, `contact`, `hotels_index`, `articles_index`, `landings_index`, `attractions_index` است.

PUT فیلدهای اختیاری `meta_title`, `meta_description`, `canonical_url`, `is_indexable`, `is_followable`, `og_title`, `og_description`, `og_image_id` را می‌پذیرد. تصویر باید رسانه تصویری متعلق به همان مالک باشد. DELETE مقادیر اختصاصی را حذف می‌کند. پاسخ GET و PUT شامل override و resolved است؛ مقادیر خالی متن از اطلاعات واقعی مالک جایگزین می‌شوند. URL کانونی مستقل باید HTTP/HTTPS بدون نام کاربری، رمز و fragment باشد.

برای `static_page` فیلد `og_image_id` در PUT پذیرفته نمی‌شود؛ تصویر با مسیر اختصاصی `static-pages/{key}/og-image` مدیریت می‌شود.
