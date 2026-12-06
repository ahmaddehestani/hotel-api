# ویرایش بازه سنی کودک

- **روش و مسیر:** `PUT/PATCH /api/v1/admin/hotels/{hotel}/child-age-ranges/{ageRange}`
- **نام Route:** `api.v1.admin.hotels.child-age-ranges.update`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** JSON اختیاری: `min_age`, `max_age`.
- **رفتار:** بازه پس از کنترل مالکیت، min<=max و عدم هم‌پوشانی ذخیره می‌شود. Snapshot سن نرخ‌های قبلی دست‌نخورده می‌ماند.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\ChildAgeRangeController@update`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
