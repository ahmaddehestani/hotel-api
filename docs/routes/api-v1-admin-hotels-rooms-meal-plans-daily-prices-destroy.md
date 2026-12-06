# حذف نرخ یک روز

- **روش و مسیر:** `DELETE /api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}`
- **نام Route:** `api.v1.admin.hotels.rooms.meal-plans.daily-prices.destroy`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** مسیر `date` با قالب `YYYY-MM-DD`.
- **رفتار:** حذف نرخ تاریخ گذشته ممنوع است. markerهای first_priced_at دائمی‌اند و با حذف نرخ پاک نمی‌شوند. پاسخ data شامل deleted بولی است.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\DailyPriceController@destroy`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
