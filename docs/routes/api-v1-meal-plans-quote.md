# استعلام قیمت اقامت

- **روش و مسیر:** `GET /api/v1/meal-plans/{mealPlan}/quote`
- **نام Route:** `api.v1.meal-plans.quote`.
- **احراز هویت:** عمومی.
- **ورودی:** query: `check_in`, `check_out`; خروج بعد از ورود و حداکثر ۶۰ شب.
- **رفتار:** جمع فقط final_price شب‌های همان پلن را شامل می‌شود و روز خروج خارج است. نبود حتی یک شب نرخ، total و average را null می‌کند. قیمت کودک/نفر اضافه در جمع نیست؛ تاریخ ورود گذشته و پلن/منبع غیرفعال رد می‌شوند.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\PricingController@quote`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
