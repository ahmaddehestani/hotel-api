# ویدیوی معرفی هتل

- روش و مسیر: `DELETE /api/v1/admin/hotels/{hotel}/intro-video`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- Media Library: مجموعهٔ `intro_video`، تک‌فایلی و جدا از گالری دسته‌بندی‌شده.
- ورودی ندارد؛ مجموعهٔ مشخص‌شده حذف می‌شود.
- پاسخ موفق: HTTP 200 با data خالی و پیام حذف.
- خطاها: HTTP 401، 403، 404 یا 429.
- handler: PresentationMediaController؛ اعتبارسنجی مشترک ValidMediaUpload.

- حذف ویدیو، پوستر `intro_video_poster` همان هتل را نیز در همان تراکنش دیتابیس حذف می‌کند؛ پاک‌سازی فایل‌ها پس از ثبت تراکنش انجام می‌شود.
