# ثبت یا ویرایش نرخ یک روز

- **روش و مسیر:** `PATCH /api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}`
- **نام Route:** `api.v1.admin.hotels.rooms.meal-plans.daily-prices.update`.
- **احراز هویت:** مدیر با Sanctum و role:admin.
- **ورودی:** مسیر `date` با `YYYY-MM-DD`. JSON اختیاری: `original_price`, `final_price`, `extra_person_price`, `child_prices[]`.
- **رفتار:** برای نرخ جدید original و final الزامی‌اند و original>=final>=0 است. قیمت اختیاری نفر اضافه null می‌پذیرد. child_prices در صورت ارسال جایگزین کل مجموعهٔ همان روز می‌شود و آرایه خالی آن را پاک می‌کند؛ هر age_range باید متعلق به همین هتل باشد. گذشته ممنوع و امروز مجاز است.
- **پاسخ:** envelope استاندارد `data` و `message`; فهرست‌ها علاوه بر آن `links` و `meta` دارند. اعتبارسنجی 422، منبع/مالکیت ناموجود 404 و rate limit 429 است.
- **Handler:** `App\Http\Controllers\Api\V1\Admin\DailyPriceController@update`
- **وضعیت runtime:** تعریف Route، Request و Resource در سورس انجام شده؛ PHPUnit، MySQL و تولید OpenAPI در این محیط اجرا نشده‌اند.
