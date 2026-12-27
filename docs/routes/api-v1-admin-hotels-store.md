# ایجاد هتل

- روش: POST
- مسیر: /api/v1/admin/hotels
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
JSON: city_id، name و slug اجباری؛ hotel_type_id در صورت ارسال باید فعال باشد؛ اختیاری street_id، full_name، description، short_description، star_rating، address، year_built، year_renovated، floor_count، total_rooms، check_in_time، check_out_time، sort_order، is_hunt/is_active/is_published، amenity_ids.

## رفتار
سال‌ها شمسی و حداکثر سال جاری؛ renovation کمتر از built نامعتبر؛ ستاره ۱..۵؛ طبقات/کل اتاق در صورت ارسال مثبت؛ ساعت HH:mm. خیابان باید در همان شهر باشد.

## پاسخ
HTTP 201 با AdminHotelResource (شامل `amenities` در صورت ارسال `amenity_ids`).

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.

## مختصات جغرافیایی — Phase 21

`latitude` (از ‎-90 تا 90) و `longitude` (از ‎-180 تا 180) اختیاری و nullable هستند. هر دو باید عدد معتبر یا هر دو null باشند. دقت ذخیره حداکثر هشت رقم اعشار است. صفر معتبر است. در ویرایش، فیلد ارسال‌نشده حفظ می‌شود و جفت نهایی اعتبارسنجی می‌شود؛ برای حذف مختصات هر دو را null ارسال کنید. پاسخ نامعتبر 422 است.

در `data` پاسخ، هر دو کلید همیشه ارائه می‌شوند: `{"latitude":36.2972,"longitude":59.6067}` یا `{"latitude":null,"longitude":null}`. نوع JSON عدد یا null است؛ نه رشته.

## پوستر ویدیوی معرفی — Phase 22

فیلد `intro_video_poster` در پاسخ هتل از نوع MediaResource (`id`, `name`, `mime_type`, `size`, `url`) یا `null` است. آدرس `url` برای Poster ویدیو در فرانت‌اند استفاده می‌شود. `intro_video` و `featured_image` مستقل هستند.


`food_menu` متن سادهٔ اختیاری (`string|null`)، حداکثر ۱۶٬۳۸۳ نویسه (حداکثر ۴ بایت UTF-8 به‌ازای هر نویسه در ستون TEXT) است. در PUT/PATCH عدم ارسال آن مقدار قبلی را حفظ می‌کند و `null` آن را پاک می‌کند. در فرانت‌اند به‌صورت متن، نه HTML خام، نمایش داده شود. مستقل از Meal Plan و قیمت‌گذاری است.
