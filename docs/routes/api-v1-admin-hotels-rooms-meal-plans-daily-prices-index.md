# تقویم مدیریتی قیمت

- **روش و مسیر:** `GET /api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices`
- **نام Route:** `api.v1.admin.hotels.rooms.meal-plans.daily-prices.index`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** query: `from`, `to` به صورت `YYYY-MM-DD`؛ حداکثر ۳۶۶ روز.
- **رفتار:** مالکیت هتل، اتاق و پلن کنترل می‌شود. کل بازه با روزهای فاقد نرخ و مقادیر null بازمی‌گردد؛ مشاهدهٔ تاریخچه مجاز است.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\DailyPriceController@index`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
