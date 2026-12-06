# مدیریت رسانه آیتم

- روش: POST
- مسیر: `/api/v1/admin/story-groups/{story_group}/items/{story_item}/media`
- دسترسی: Sanctum و نقش admin.

فایل در فیلد `file` ارسال می‌شود. رسانه فقط به مالک مسیر تعلق دارد؛ تصویر JPEG/PNG/WebP و ویدیو MP4/WebM بر اساس نوع واقعی و محدودیت مربوط بررسی می‌شود.

وضعیت runtime و Swagger تولیدشده: NOT_RUN. فایل‌سیستم با تراکنش دیتابیس به‌صورت کامل rollback نمی‌شود.
