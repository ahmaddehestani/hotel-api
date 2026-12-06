# ثبت و ویرایش گروهی نرخ

- **روش و مسیر:** `PATCH /api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk`
- **نام Route:** `api.v1.admin.hotels.rooms.meal-plans.daily-prices.bulk-update`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** JSON: `from`, `to`; اختیاری `weekdays` از ۱ تا ۷؛ نرخ‌ها همان فیلدهای endpoint تک‌روز.
- **رفتار:** بازه شامل و حداکثر ۳۶۵ روز تقویمی است. تاریخ‌ها ابتدا/انتها و weekdays بر اساس ISO هستند. عملیات روی یک پلن، با Lock و Transaction اتمیک انجام می‌شود؛ omitted حفظ می‌شود، null برای فیلد اختیاری پاک‌کننده است و child_prices ارسال‌شده جایگزین مجموعهٔ هر روز می‌شود.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\DailyPriceController@bulkUpdate`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
