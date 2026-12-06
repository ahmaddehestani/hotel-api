# تقویم عمومی قیمت پلن

- **روش و مسیر:** `GET /api/v1/meal-plans/{mealPlan}/calendar`
- **نام Route:** `api.v1.meal-plans.calendar`.
- **احراز هویت:** عمومی.
- **ورودی:** query: `from`, `to` با قالب `YYYY-MM-DD`; بازهٔ شامل حداکثر ۳۶۶ روز.
- **رفتار:** فقط پلن/اتاق فعال و هتل فعال و منتشرشده. هر روز شامل قیمت اصلی/نهایی، تخفیف، قیمت نفر اضافه و Snapshot قیمت کودک است. روز فاقد نرخ با قیمت‌های null برمی‌گردد؛ base_price هرگز جای نرخ روزانه نیست.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\PricingController@calendar`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
