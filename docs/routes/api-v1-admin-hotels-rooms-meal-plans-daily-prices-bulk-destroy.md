# حذف گروهی نرخ

- **روش و مسیر:** `DELETE /api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk`
- **نام Route:** `api.v1.admin.hotels.rooms.meal-plans.daily-prices.bulk-destroy`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** JSON: `from`, `to`; اختیاری `weekdays` از ۱ تا ۷.
- **رفتار:** بازه حداکثر ۳۶۵ روز، فقط امروز و آینده؛ عملیات اتمیک روی یک پلن. پاسخ data شامل deleted_days است.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\DailyPriceController@bulkDestroy`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
