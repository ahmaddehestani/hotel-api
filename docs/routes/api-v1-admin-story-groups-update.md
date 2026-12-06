# مدیریت گروه استوری

- روش: PUT / PATCH
- مسیر: `/api/v1/admin/story-groups/{story_group}`
- دسترسی: Sanctum و نقش admin.

فیلدهای مدیریت شامل عنوان، وضعیت، ترتیب و بازه اختیاری‌اند؛ بنر `placement` و `link_url` نیز دارد. شروع بازه شامل و پایان غیرشامل است.

وضعیت runtime و Swagger تولیدشده: NOT_RUN. فایل‌سیستم با تراکنش دیتابیس به‌صورت کامل rollback نمی‌شود.
