# حذف بازه سنی کودک

- **روش و مسیر:** `DELETE /api/v1/admin/hotels/{hotel}/child-age-ranges/{ageRange}`
- **نام Route:** `api.v1.admin.hotels.child-age-ranges.destroy`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** پارامترهای مسیر hotel و ageRange.
- **رفتار:** حذف بازه باعث حذف Snapshotهای نرخ نمی‌شود: FK مرجع بازه null می‌شود و سن‌های ثبت‌شده و مبلغ حفظ می‌شوند.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\ChildAgeRangeController@destroy`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
