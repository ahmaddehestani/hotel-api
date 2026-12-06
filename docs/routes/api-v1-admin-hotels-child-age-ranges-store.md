# ایجاد بازه سنی کودک

- **روش و مسیر:** `POST /api/v1/admin/hotels/{hotel}/child-age-ranges`
- **نام Route:** `api.v1.admin.hotels.child-age-ranges.store`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** JSON اجباری: `min_age`, `max_age`؛ سن صحیح در محدوده unsigned small integer و min<=max.
- **رفتار:** دو سر بازه inclusive هستند. بازهٔ هم‌پوشان با بازه دیگر همان هتل رد می‌شود؛ parent hotel row برای جلوگیری از race condition قفل می‌شود.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\ChildAgeRangeController@store`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
