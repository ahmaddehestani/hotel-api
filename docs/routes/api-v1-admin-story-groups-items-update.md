# مدیریت آیتم استوری

- روش: PUT / PATCH
- مسیر: `/api/v1/admin/story-groups/{story_group}/items/{story_item}`
- دسترسی: Sanctum و نقش admin.

آیتم به گروه مسیر محدود است. فیلدها شامل `media_type`, `link_url`, `sort_order`, `duration_seconds` هستند. تغییر نوع با رسانه موجود رد می‌شود.

وضعیت runtime و Swagger تولیدشده: NOT_RUN. فایل‌سیستم با تراکنش دیتابیس به‌صورت کامل rollback نمی‌شود.
