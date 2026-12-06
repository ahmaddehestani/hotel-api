# فهرست بازه‌های سنی کودک هتل

- **روش و مسیر:** `GET /api/v1/admin/hotels/{hotel}/child-age-ranges`
- **نام Route:** `api.v1.admin.hotels.child-age-ranges.index`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** پارامتر مسیر hotel؛ query `page`, `per_page` (پیش‌فرض ۲۰، حداکثر ۱۰۰).
- **رفتار:** بازه‌های همین هتل، مرتب‌شده بر اساس min_age و شناسه، با envelope صفحه‌بندی بازمی‌گردند.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\ChildAgeRangeController@index`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
