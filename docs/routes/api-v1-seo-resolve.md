# حل مسیر صفحه

`GET /api/v1/seo/resolve?path=/cities/old-slug` مسیری عمومی است و مسیرهای cities، provinces، hotels، articles، landings و attractions را می‌پذیرد. خروجی مسیر مقصد نهایی و برای آدرس قدیمی status_code برابر 301 را ارائه می‌دهد؛ اعمال HTTP 301 واقعی به عهده Frontend است. مسیر نامعتبر و مقصد غیرعمومی پاسخ 404 یکسان دارند.

تاریخچه Hotel، City و Province با Migration جدید و تاریخچه مقاله، لندینگ و جاذبه با جدول‌های موجود خوانده می‌شود. اجرای PHP، PHPUnit، Migration و Swagger در محیط توسعه فعلی NOT_RUN است.
