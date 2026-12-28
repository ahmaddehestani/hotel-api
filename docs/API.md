# راهنمای API پروژه

## وضعیت این مستند

این سند وضعیت backend را از API قابل‌فراخوانی جدا می‌کند. endpoint سلامت، routeهای عمومی، مدیریت جغرافیا و هتل، قیمت‌گذاری، نظر هتل، FAQ، Landing Pages و Articles/Article Reviews در API وجود دارند. FAQ به هتل، شهر، استان، لندینگ و مقاله متصل است.

برای هر route ثبت‌شده یک صفحهٔ Markdown مستقل در [docs/routes/README.md](routes/README.md) وجود دارد. Swagger UI و OpenAPI 3.1 نیز برای مرور قراردادها فراهم شده‌اند؛ روش دسترسی و تولید در [docs/SWAGGER.md](SWAGGER.md) آمده است. Markdown مستقل هر route همچنان مرجع جزئیات endpoint است.

قرارداد مشترک پاسخ و Exceptionهای API، headerها، pagination و schema دقیق Resourceها در [API-CONVENTIONS.md](API-CONVENTIONS.md) آمده است.

## وضعیت پوشش OpenAPI

Source Attributes برای Phase 10 شامل ۱۹۷ عملیات HTTP از ۱۳۴ نام route نسخهٔ v1 هستند؛ این شمارش هنوز با اجرای runtime تأیید نشده است. ورودی‌های JSON به schema مشخص Form Request وصل شده‌اند؛ عملیات ایجاد و ویرایش schemaهای مجزا دارند. پاسخ هر عملیات نیز envelope نوع‌دار و Resource متناظر، شامل حالت صفحه‌بندی، مجموعه، خروجی خالی، سلامت و ورود را ارجاع می‌دهد. schemaهای دقیق در `app/OpenApi/` و فهرست صفحات Markdown route در [README](routes/README.md) نگهداری می‌شوند.

تست `SwaggerDocumentationTest` تطبیق دوطرفهٔ route/method و OpenAPI، Security، schemaهای FAQ، ورودی/خروجی و pagination را انجام می‌دهد. چون PHP در محیط Codex در دسترس نبود، این تست و تولید دوبارهٔ سند از این محیط اجرا نشده‌اند؛ ابتدا در ریشهٔ پروژه `php artisan l5-swagger:generate` و سپس `php artisan test --filter=SwaggerDocumentationTest` را اجرا کنید. فایل `storage/api-docs/api-docs.json` تا بازتولید پس از این تغییرات stale است.

## نیازمندی‌ها و راه‌اندازی

- PHP نسخهٔ 8.3 یا بالاتر با افزونه‌های لازم Laravel، از جمله `pdo_mysql`
- Composer نسخهٔ 2
- MySQL در دسترس محیط توسعه

از ریشهٔ پروژه (`basicStructure`) وابستگی‌ها را نصب و فایل تنظیمات محلی را از نمونه بسازید:

```sh
composer install
cp .env.example .env
php artisan key:generate
```

در PowerShell می‌توان به‌جای دستور کپی از `Copy-Item .env.example .env` استفاده کرد. فایل `.env` محلی است و نباید commit یا برای فرانت‌اند ارسال شود.

برای اجرای برنامه در محیط توسعه:

```sh
php artisan serve
```

آدرس محلی پیش‌فرض معمولاً `http://127.0.0.1:8000` است. برای دیدن routeهای ثبت‌شده نیز می‌توان از `php artisan route:list --path=api` استفاده کرد.

## تنظیم اتصال MySQL

ابتدا در MySQL یک پایگاه داده و کاربر برنامه بسازید و دسترسی همان پایگاه داده را به آن کاربر بدهید. سپس مقادیر `DB_HOST`، `DB_PORT`، `DB_DATABASE` و `DB_USERNAME` را در فایل محلی `.env` مطابق محیط خود تنظیم کنید و رمز کاربر را فقط در همان فایل محلی و خارج از کنترل نسخه قرار دهید. در `.env.example` رمز واقعی یا مقدار محرمانه قرار نمی‌گیرد.

برای اجرای migrationهای عمومی موجود در اسکلت Laravel:

```sh
php artisan migrate
```

این migrationها جدول‌های شهر، خیابان، امکانات، هتل، اتاق، پلن وعدهٔ غذایی، دسته‌بندی گالری، قوانین و نظرات را ایجاد می‌کنند. جدول عمومی `media` موجود در پروژه با شناسهٔ دسته‌بندی گالری تکمیل می‌شود. Phase 08 مدل و Migration قیمت‌گذاری تقویمی را اضافه می‌کند؛ Migration روی MySQL/Production در این محیط اجرا نشده و وجود فایل Migration به معنی آماده‌بودن دیتابیس واقعی نیست. رزرو و پرداخت خارج از محدوده‌اند.

## مدل‌ها و روابط پیاده‌سازی‌شده

| جدول | کاربرد و رابطه‌ها |
|---|---|
| `provinces` | استان با slug یکتا، توضیح و ترتیب نمایش؛ استان چند شهر دارد و می‌تواند تصویر شاخص داشته باشد. |
| `cities` | شهر؛ province_id برای داده‌های قدیمی nullable است، ولی ایجاد شهر جدید استان می‌خواهد. شهر چند خیابان و هتل دارد و پرچم/ترتیب مستقل صفحهٔ اصلی و مقاله دارد. |
| `streets` | خیابان متعلق به یک شهر؛ هتل می‌تواند خیابان نداشته باشد. کلید خارجی مرکب مانع اتصال هتل به خیابانی از شهر دیگر می‌شود. |
| `amenity_categories` | دسته‌بندی امکانات با ترتیب نمایش. |
| `amenities` | امکان متعلق به یک دسته؛ اتصال عمومی/مدیریتی آن در این پروژه برای هتل است. |
| `hotel_types` | نوع قابل مدیریت هتل؛ غیرفعال‌سازی نوع وابسته مجاز است، حذف نوع متصل به هتل با `409` رد می‌شود. |
| `hotels` | هتل متعلق به شهر، با نوع اختیاری برای نگاشت داده‌های قدیمی و خیابان اختیاری. `is_hunt` همان گزینهٔ هتل ویژه است. `is_active` و `is_published` باید هر دو true باشند تا عمومی شود. |
| `rooms` | اتاق متعلق به هتل، دارای ظرفیت نمایشی، تعداد تخت اختیاری، وضعیت/ترتیب و تصویر شاخص؛ جزئیات قرارداد پس از Phase 07 آمده است. |
| `room_meal_plans` | پلن وعدهٔ غذایی متعلق به اتاق؛ دارای base_price اختیاری نمایشی و first_priced_at دائمی. |
| `room_daily_prices` | نرخ شبانهٔ یک پلن با original/final price، تاریخ میلادی و قیمت اختیاری نفر اضافه؛ یکتایی پلن/تاریخ. |
| `hotel_child_age_ranges` | بازه‌های سنی inclusive و بدون هم‌پوشانی در سطح هتل. |
| `room_daily_child_prices` | مبلغ کودک به‌ازای نرخ و snapshot min/max سن؛ حذف بازهٔ اصلی Snapshot را تغییر نمی‌دهد. |
| `gallery_categories` | دسته‌بندی مشترک رسانه‌های گالری. |
| `media` | جدول polymorphic موجود Spatie؛ دسته‌بندی گالری حفظ شده است. مجموعه‌های `featured_image` (استان/شهر/هتل) و `intro_video` (فقط هتل) تک‌فایلی و جدا از گالری هستند. |
| `hotel_policies` | قانون متعلق به هتل، با ترتیب نمایش. |
| `hotel_reviews` | نظر مهمان با نام، موبایل الزامی، ایمیل اختیاری، امتیاز ۱ تا ۵، متن، وضعیت canonical سه‌گانه و پاسخ مدیر؛ ستون قدیمی `is_approved` فقط projection سازگاری است. |
| `review_submission_claims` | HMAC موبایل/محتوا با انقضا برای محدودیت ۲۴ساعته؛ شماره خام در این جدول ذخیره نمی‌شود و حذف نظر claim را حذف نمی‌کند. |
| `review_submission_rate_limits` | شمارندهٔ HMAC شدهٔ IP در پنجرهٔ ساعتی؛ IP خام ذخیره نمی‌شود و دادهٔ منقضی با Scheduler پاک می‌شود. |

روابط Eloquent متناظر در مدل‌ها تعریف شده‌اند. `Hotel::average_rating` فقط از نظرهای تأییدشده میانگین می‌گیرد؛ اگر نظر تأییدشده‌ای وجود نداشته باشد مقدار آن `null` است و مقدار میانگین تا دو رقم اعشار گرد می‌شود.

Form Requestها داده‌های ایجاد و ویرایش را اعتبارسنجی می‌کنند. ثبت مهمان بدون عضویت در `POST /api/v1/hotels/{hotel:slug}/reviews` در وضعیت pending ذخیره می‌شود؛ متن plain text است و newline/emoji حفظ می‌شود. هر IP حداکثر سه ارسال معتبر در ساعت دارد و برای هر هتل/موبایل claim اتمیک ۲۴ساعته ثبت می‌شود. فقط وضعیت approved عمومی است. موبایل و ایمیل فقط در Resource مدیریتی دیده می‌شوند.

## آدرس پایه و اتصال فرانت‌اند

آدرس پایهٔ API محلی:

```text
http://127.0.0.1:8000/api/v1
```

در محیط‌های دیگر، بخش دامنه را با URL محیط API جایگزین کنید. فرانت‌اند درخواست HTTP به همین آدرس می‌فرستد؛ endpoint سلامت با `GET /health` قابل فراخوانی است. برای دریافت JSON، هدر `Accept: application/json` را ارسال کنید.

تنظیمات CORS در `config/cors.php` قرار دارد. در Production، `CORS_ALLOWED_ORIGINS` را با مبدأهای دقیق و جداشده با کاما تنظیم کنید؛ اگر خالی باشد هیچ Origin مجاز نیست. در محیط غیر Production و بدون فهرست، wildcard توسعه فعال می‌ماند. API مدیریت از توکن Bearer در هدر Authorization استفاده می‌کند؛ جریان cookie در این مرحله فعال نشده است.

## ورود و مجوزهای مدیریت

برای ساخت اولین مدیر، پس از نصب وابستگی‌ها، تنظیم MySQL و اجرای migrationها (`php artisan migrate`) دستور تعاملی زیر را اجرا کنید:

```sh
php artisan db:seed --class=AdminUserSeeder
```

برای دیتابیس تازه و خالی، Seeder موجود حساب اصلی را ایجاد می‌کند. در دیتابیس دارای داده، migration شناسهٔ اصلی را از هویت قبلی Seeder تعیین می‌کند؛ اگر هویت قابل شناسایی نباشد عملیات پیش از تغییر schema متوقف می‌شود. Seeder مجدد حساب موجود و گذرواژهٔ آن را تغییر نمی‌دهد. فرمان قدیمی admin:create مجاز به ایجاد حساب قابل ورود نیست؛ برای راه‌اندازی جدید از آن استفاده نکنید. credential تاریخی را در خروجی تکرار نکنید.

ورود از `POST /api/v1/admin/auth/login` با `email` و `password` انجام می‌شود. `device_name` اختیاری و برای نام‌گذاری توکن است. توکن جدید به‌طور پیش‌فرض پس از ۳۰ روز منقضی می‌شود؛ مقدار دقیقه‌ای با `SANCTUM_EXPIRATION` قابل تنظیم است و سقف سراسری برای توکن‌های قدیمی نیز اعمال می‌شود. پاسخ، توکن را فقط هنگام ورود برمی‌گرداند؛ آن را محرمانه نگه دارید و در درخواست‌های محافظت‌شده بفرستید:

```http
Authorization: Bearer <token>
Accept: application/json
```

`POST /api/v1/admin/auth/logout` توکن جاری را باطل می‌کند و `GET /api/v1/admin/auth/me` اطلاعات پایهٔ کاربر جاری را می‌دهد. Login عمومی و rate-limited است؛ logout/me و APIهای مدیریت با `auth:sanctum` و نقش `admin` محافظت شده‌اند. درخواست محافظت‌شدهٔ بدون احراز هویت `401` و کاربر احرازشدهٔ بدون نقش مدیر `403` می‌گیرد.

نشست‌های Sanctum متعلق به مدیر جاری از `GET /api/v1/admin/auth/sessions` دریافت می‌شوند؛ `DELETE /api/v1/admin/auth/sessions/{session}` فقط همان توکن متعلق به کاربر جاری را باطل می‌کند و `POST /api/v1/admin/auth/logout-all` همهٔ توکن‌های او، از جمله توکن درخواست جاری، را باطل می‌کند. پاسخ فهرست نشست صفحه‌بندی‌شده است و توکن خام یا hash برنمی‌گرداند.

مدیریت کاربران فقط برای حساب اصلی Seeder دارای نقش admin در دسترس است: `GET /api/v1/admin/users` با `q`، `page` و `per_page`، `GET /api/v1/admin/users/{user}` و `PATCH /api/v1/admin/users/{user}`. ویرایش فقط نام و ایمیل را می‌پذیرد؛ مسیر ساخت حساب غیرفعال شده اما کد داخلی حفظ شده است. تغییر گذرواژهٔ خود مدیر اصلی از `PATCH /api/v1/admin/auth/change-password` انجام می‌شود و همهٔ توکن‌ها را باطل می‌کند. تغییر رمز سایر حساب‌ها، بازیابی، ثبت‌نام و مدیریت نقش خارج از محدوده‌اند.

تنظیم فعلی Sanctum برای انقضای خودکار توکن مقداری تعیین نکرده است؛ تا زمان تعیین سیاست عمر توکن، آن را فقط در محیط امن نگه دارید و برای خروج، endpoint خروج را فراخوانی کنید.

نمونهٔ بدنهٔ ورود:

```json
{
  "email": "admin@example.test",
  "password": "<گذرواژهٔ مدیر>",
  "device_name": "hotel-dashboard"
}
```

نمونهٔ پاسخ ورود (توکن نمونه نیست و در این مستند درج نشده است):

```json
{
  "data": {
    "token": "<توکن فقط در پاسخ واقعی ورود>",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "name": "مدیر",
      "email": "admin@example.test"
    }
  },
  "message": "ورود با موفقیت انجام شد."
}
```

## API مدیریت آماده

همهٔ فهرست‌های مدیریت صفحه‌بندی‌شده‌اند و از `page` و `per_page` (پیش‌فرض ۲۰، حداکثر ۱۰۰) استفاده می‌کنند. عملیات ایجاد/ویرایش از Form Requestهای مدل‌ها اعتبارسنجی می‌شوند. برای update هر دو روش `PUT` و `PATCH` در دسترس‌اند.

| منبع | فهرست و فیلترها | عملیات مدیریتی | ورودی ایجاد/ویرایش |
|---|---|---|---|
| شهرها | `GET /api/v1/admin/cities`؛ `q` | `POST`, `GET /{city}`, `PUT/PATCH /{city}`, `DELETE /{city}` | `name`, `slug` |
| خیابان‌ها | `GET /api/v1/admin/streets`؛ `q`, `city_id` | `POST`, `GET /{street}`, `PUT/PATCH /{street}`, `DELETE /{street}` | `city_id`, `name` |
| دسته‌بندی امکانات | `GET /api/v1/admin/amenity-categories`؛ `q` | `POST`, `GET /{amenity_category}`, `PUT/PATCH /{amenity_category}`, `DELETE /{amenity_category}` | `name`, `slug`, `sort_order` |
| امکانات | `GET /api/v1/admin/amenities`؛ `q`, `category_id` | `POST`, `GET /{amenity}`, `PUT/PATCH /{amenity}`, `DELETE /{amenity}` | `amenity_category_id`, `name`, `slug` |
| هتل‌ها | `GET /api/v1/admin/hotels`؛ `q`, `city_id`, `is_hunt`, `is_active`, `is_published` | `POST`, `GET /{hotel}`, `PUT/PATCH /{hotel}` | `city_id`, `street_id`، `name`, `slug`, `description`, سه فیلد وضعیت و `amenity_ids` |

در بدنهٔ هتل، `street_id` اختیاری و nullable است؛ خیابان باید به همان شهر تعلق داشته باشد. مقادیر `amenity_ids` آرایه‌ای از شناسهٔ امکانات است. `is_hunt` در مدیریت قابل تغییر و در Resource عمومی برای نمایش هتل ویژه برگردانده می‌شود؛ `is_active` و `is_published` فقط مدیریتی‌اند. حذف شهری که خیابان یا هتل دارد، خیابانی که به هتل وصل است، و دسته‌ای که امکان دارد با `409` رد می‌شود.

نمونهٔ ایجاد هتل:

```http
POST /api/v1/admin/hotels
Authorization: Bearer <token>
Content-Type: application/json
```

```json
{
  "city_id": 3,
  "street_id": 8,
  "name": "نام هتل",
  "slug": "hotel-slug",
  "description": "توضیح عمومی هتل",
  "is_hunt": false,
  "is_active": true,
  "is_published": false,
  "amenity_ids": [2, 4]
}
```

پاسخ موفق از قالب مشترک پروژه (`data` و `message`) استفاده می‌کند. خطاهای اعتبارسنجی با HTTP `422` و جزئیات فیلدها در `errors` هستند.

## API مدیریت بخش‌های وابسته به هتل آماده

تمام مسیرهای این بخش زیر `/api/v1/admin/hotels/{hotel}` هستند و `auth:sanctum` به‌همراه نقش `admin` لازم دارند. شناسهٔ هتل، اتاق و منبع فرزند در URL بررسی و به والد محدود می‌شود؛ دسترسی به اتاق، پلن، قانون، نظر یا رسانهٔ متعلق به هتل دیگر با `404` رد می‌شود. صفحه‌ها `page` و `per_page` دارند؛ پیش‌فرض معمولاً ۲۰ و سقف ۱۰۰ است (قوانین حداکثر ۵۰، رسانه حداکثر ۳۰).

| بخش | routeهای آماده | ورودی اصلی |
|---|---|---|
| اتاق | `GET/POST /rooms`، `GET/PUT/PATCH/DELETE /rooms/{room}` | ایجاد: `name`, `description`, `base_capacity`, `extra_capacity`, اختیاری `bed_count`, `is_active`, `sort_order` و حداقل یک `meal_plans[]` |
| پلن وعدهٔ اتاق | `GET/POST /rooms/{room}/meal-plans`، `GET/PUT/PATCH/DELETE /rooms/{room}/meal-plans/{mealPlan}` | `meal_plan_type` از Enum ثابت، `is_active`, `sort_order`؛ نام/توضیح آزاد ندارد |
| انواع پلن وعده | `GET /api/v1/admin/meal-plan-types` | مقادیر ثابت PHP Enum و بدون CRUD |
| جزئیات عمومی اتاق | `GET /api/v1/rooms/{room}` | اتاق فعال در هتل منتشرشده با پلن فعال؛ در غیر این صورت 404 |
| تصویر شاخص اتاق | `POST/DELETE /hotels/{hotel}/rooms/{room}/featured-image` | آپلود `multipart/form-data` با `file`؛ JPG/PNG/WebP حداکثر ۴ MiB |
| امکانات هتل | `POST/DELETE /amenities/{amenity}` | شناسهٔ امکان در مسیر |
| قوانین | `GET/POST /policies`، `GET/PUT/PATCH/DELETE /policies/{policy}` | `title`, `body`, `sort_order` |
| دسته‌بندی گالری | `GET/POST /gallery/categories`، `GET/PUT/PATCH/DELETE /gallery/categories/{category}` | `name`, `slug`, `sort_order` |
| رسانهٔ هتل | `GET/POST /gallery/media`, `PUT /gallery/media/order`, `DELETE /gallery/media/{media}` | `file`, `gallery_category_id`; ترتیب با `id`, `sort_order` |
| نظرهای هتل | `GET /reviews`, `POST /reviews`, `PATCH /reviews/{review}` | فهرست با `status`, `rating`, `date_from`, `date_to`, `q`, `mobile`, `page`, `per_page`; ویرایش `author_name`, `rating`, `body`, `status`, `manager_reply` |
| مدیریت سراسری نظر | `GET /hotel-reviews`, `GET /hotel-reviews/{review}`, `PATCH /hotel-reviews/{review}`, `DELETE /hotel-reviews/{review}` | فهرست با فیلترهای هتل/وضعیت/امتیاز/تاریخ/جست‌وجو؛ تماس فقط مدیریتی؛ حذف نظر، claim ضدتکرار را نگه می‌دارد. |

ترتیب قوانین با `sort_order` تنظیم و فهرست بر اساس آن مرتب می‌شود. وضعیت نظرها `pending`, `approved`, `rejected` است؛ `status` منبع اصلی است و flag قدیمی فقط برای سازگاری نگه داشته می‌شود. پاسخ plain text با `manager_reply` ثبت می‌شود و `manager_replied_at` خودکار به‌روز یا هنگام حذف پاسخ پاک می‌شود. فهرست عمومی فقط نظرهای approved را با ترتیب پایدار می‌دهد؛ فیلتر rating و sort امتیاز نیز موجود است.

دسته‌بندی گالری در schema فعلی سراسری است (به هتل وابسته نیست)؛ routeهای مدیریت آن برای دسترسی از مسیر هتل قرار دارند، ولی ساخت/ویرایش دسته روی همین فهرست مشترک اعمال می‌شود. رسانه از رابطهٔ polymorphic هتل به جدول `media` وصل و به یک دستهٔ گالری تخصیص داده می‌شود. دسته‌بندی با `gallery_category_id` انجام می‌شود. حذف دسته، مطابق کلید خارجی فعلی، رسانه‌های آن را بدون دسته باقی می‌گذارد.

بارگذاری با `multipart/form-data` و disk موجود `public` در Media Library انجام می‌شود. نوع فایل با `fileinfo` از بایت‌های آپلودشده تشخیص داده می‌شود؛ تصویر decode می‌شود و ساختار container/track ویدیویی بررسی می‌شود. `Content-Type` کلاینت نادیده گرفته می‌شود، و پسوند اصلی باید با نوع واقعی سازگار باشد. پسوند ناسازگار، تصویر خراب/خالی، فایل فاقد ساختار رسانهٔ مجاز، فرمت غیرمجاز، فایل اجرایی و OGG صوتی رد می‌شوند. فایل نامعتبر پیش از ذخیره‌سازی در Media Library رد می‌شود. ویدیو در این پیاده‌سازی با decoder کامل رمزگشایی نمی‌شود؛ سناریوهای fixture واقعی ویدیویی در محیط حاضر قابل اجرا نبودند و پیش از بهره‌برداری باید با نمونه‌های واقعی راستی‌آزمایی شوند. نام ذخیره‌شده UUID تصادفی با پسوند canonical دارد؛ مسیر را Media Library می‌سازد.

| نوع | پسوند مجاز | MIME واقعی مورد انتظار | سقف |
|---|---|---|---:|
| JPEG | `jpg`, `jpeg` | `image/jpeg` | ۴ MiB (4,194,304 بایت) |
| PNG | `png` | `image/png` | ۴ MiB (4,194,304 بایت) |
| WebP | `webp` | `image/webp` | ۴ MiB (4,194,304 بایت) |
| MP4 | `mp4` | `video/mp4` یا `application/mp4` همراه ساختار video track معتبر | ۲۰ MiB (20,971,520 بایت) |
| WebM | `webm` | `video/webm` همراه EBML و video track معتبر | ۲۰ MiB (20,971,520 بایت) |
| OGG ویدیویی | `ogg` | ظرف OGG همراه امضای stream ویدیویی Theora؛ MIMEهای generic مانند `application/ogg` یا `audio/ogg` فقط در صورت تشخیص video stream بررسی می‌شوند | ۲۰ MiB (20,971,520 بایت) |

OGG صوتی (از جمله Vorbis/Opus بدون Theora) پذیرفته نمی‌شود. سقف‌ها بر حسب بایت و inclusive هستند: فایل دقیقاً در سقف قبول می‌شود و یک بایت بیشتر رد خواهد شد. پردازشگر PHP وب و reverse proxy باید برای دریافت فایل ۲۰ MiB به‌علاوهٔ سربار multipart تنظیم شده باشند؛ محدودیت زیرساخت ممکن است پیش از API با `413` پاسخ دهد.

نمونهٔ درخواست (مسیر مدیریتی نیازمند Bearer token با نقش `admin` است):

```sh
curl -X POST 'https://api.example.test/api/v1/admin/hotels/12/gallery/media' \
  -H 'Authorization: Bearer <token>' \
  -H 'Accept: application/json' \
  -F 'gallery_category_id=3' \
  -F 'file=@hotel.webp;type=image/webp'
```

پاسخ موفق `201 Created` از قالب فعلی `{ "data": { "id", "name", "mime_type", "url", "category" }, "message" }` پیروی می‌کند. فایل خراب، نوع/پسوند ناسازگار، فرمت غیرمجاز و عبور از سقف با `422 Unprocessable Entity` و خطای فیلد `file` رد می‌شوند؛ نمونه:

```json
{
  "message": "اطلاعات واردشده معتبر نیست.",
  "errors": {
    "file": ["فایل باید رسانهٔ معتبر و مجاز با پسوند سازگار باشد و از سقف حجم همان نوع بیشتر نباشد."]
  }
}
```

وضعیت‌های مهم: `201` بارگذاری موفق، `401` بدون احراز هویت، `403` کاربر بدون نقش admin، `404` هتل ناموجود، `422` فایل/دستهٔ نامعتبر؛ `413` ممکن است از محدودیت وب‌سرور/PHP پیش از رسیدن درخواست به Laravel برگردد. برای URL عمومی فایل‌ها، لینک storage را در محیط اجرا با `php artisan storage:link` ایجاد کنید. حذف رسانه فایل و رکورد مربوط را از طریق Media Library حذف می‌کند.

نمونهٔ بارگذاری:

```http
POST /api/v1/admin/hotels/12/gallery/media
Authorization: Bearer <token>
Accept: application/json
Content-Type: multipart/form-data
```

فیلدهای فرم: `file` (فایل تصویر/ویدیو) و `gallery_category_id` (شناسهٔ دسته‌بندی).

نمونهٔ ترتیب‌دهی:

```json
{
  "media": [
    {"id": 41, "sort_order": 0},
    {"id": 45, "sort_order": 1}
  ]
}
```

نمونهٔ پاسخ موفق برای عملیات تغییر:

```json
{
  "data": {
    "id": 7,
    "name": "اتاق دو تخته",
    "description": null,
    "base_capacity": 2,
    "extra_capacity": 1,
    "meal_plans": [
      {"id": 9, "meal_plan_type": "breakfast", "meal_plan_label": "صبحانه", "is_active": true, "sort_order": 0}
    ]
  },
  "message": "اتاق با موفقیت به‌روزرسانی شد."
}
```

## API عمومی آماده

همهٔ فهرست‌ها صفحه‌بندی Laravel دارند: `page` شمارهٔ صفحه و `per_page` تعداد نتایج (پیش‌فرض ۲۰، بازهٔ مجاز ۱ تا ۱۰۰) است. جست‌وجوی `q` فقط در همان بخش اجرا می‌شود؛ جست‌وجوی هتل فقط در `name` و `description` است.

| روش و مسیر | پارامترها | توضیح |
|---|---|---|
| `GET /api/v1/hotels` | `q`, `city_id`, `hotel_type_id`, `star_rating`, `is_hunt`, `meal_plan`, `min_price`, `max_price`, `check_in`, `check_out`, `sort_by`, `page`, `per_page` | قیمت پایه یا میانگین یک پلن کامل؛ فیلتر وعده/قیمت روی یک پلن واحد و null در مرتب‌سازی همیشه انتهاست. |
| `GET /api/v1/hotels/{slug}` | — | جزئیات کامل هتل فعال و منتشرشده، شامل مشخصات ساختمان/اقامت و رسانهٔ ویژه. |
| `GET /api/v1/hotels/{slug}/reviews` | `page`, `per_page`, `rating`, `sort` | فقط نظرهای approved هتل فعال/منتشرشده؛ `sort` یکی از `newest`, `rating_asc`, `rating_desc` و سقف page size برابر ۵۰ است. |
| `POST /api/v1/hotels/{slug}/reviews` | `author_name`, `mobile`, `email?`, `rating`, `body` | نظر مهمان pending؛ موبایل E.164؛ پاسخ عمومی PII یا وضعیت moderation ندارد؛ 422 برای تکرار ۲۴ساعته و 429 برای سقف IP. |
| `GET /api/v1/cities` | `q`, `page`, `per_page` | فهرست شهرها؛ `q` در نام شهر جست‌وجو می‌کند. |
| `GET /api/v1/cities/{city_slug}` | — | جزئیات شهر با توضیح، استان و تصویر شاخص. |
| `GET /api/v1/provinces` | `q`, `page`, `per_page` | فهرست استان‌ها و تصویر شاخص. |
| `GET /api/v1/provinces/{province_slug}/cities` | `q`, `page`, `per_page` | شهرهای همان استان. |
| `GET /api/v1/hotel-types` | `q`, `page`, `per_page` | فقط انواع فعال هتل. |
| `GET /api/v1/cities/{city_slug}/streets` | `q`, `page`, `per_page` | خیابان‌های همان شهر؛ `q` فقط در نام خیابان جست‌وجو می‌کند. |
| `GET /api/v1/amenity-categories` | `q`, `page`, `per_page` | فهرست دسته‌بندی امکانات؛ جست‌وجو فقط در نام دسته است. |
| `GET /api/v1/amenities` | `q`, `category_id`, `page`, `per_page` | فهرست امکانات؛ جست‌وجو فقط در نام امکان است و می‌توان آن را با شناسهٔ دسته محدود کرد. |
| `GET /api/v1/health` | — | بررسی دسترس‌پذیری سرویس. |

هتل غیرفعال یا منتشرنشده در فهرست و جزئیات عمومی و نظرهایش نمایش داده نمی‌شود؛ جزئیات و نظرهای چنین هتلی پاسخ `404` می‌دهند. Resourceها فقط فیلدهای نمایشی را برمی‌گردانند؛ وضعیت‌های مدیریتی و `is_approved` در پاسخ عمومی نیستند.

نمونهٔ خلاصهٔ عضو فهرست هتل:

```json
{
  "id": 12,
  "name": "نام هتل",
  "slug": "hotel-slug",
  "short_description": "توضیح کوتاه نمایشی",
  "is_hunt": false,
  "star_rating": 4,
  "average_rating": 4.5,
  "reviews_count": 12,
  "city": {
    "id": 3,
    "name": "نام شهر",
    "slug": "city-slug",
    "short_description": null,
    "province": {"id": 2, "name": "استان نمونه", "slug": "province-slug", "featured_image": null},
    "featured_image": null
  }
}
```

فهرست‌ها پاسخ صفحه‌بندی‌شده با `data`، `links` و `meta` می‌دهند و `message` در همان سطح قرار دارد. نمونهٔ `meta` شامل شماره و اندازهٔ صفحه، تعداد کل و آخرین صفحه است.


## قیمت‌گذاری عمومی (Phase 08)

تمام مبالغ تومان صحیح و تاریخ‌ها میلادی `YYYY-MM-DD` هستند. صفر قیمت معتبر است و با null/نبود نرخ تفاوت دارد. Migrationهای این فاز نوشته شده‌اند اما روی MySQL واقعی اجرا نشده‌اند؛ ابتدا روی محیط تأییدشده بررسی شوند.

| روش | مسیر | ورودی | رفتار |
|---|---|---|---|
| `GET` | `/api/v1/meal-plans/{mealPlan}/calendar` | `from`, `to` | فقط پلن/اتاق فعال و هتل فعال و منتشرشده؛ حداکثر ۳۶۶ روز؛ روز بدون نرخ با فیلدهای قیمت null؛ بدون fallback به base_price. |
| `GET` | `/api/v1/meal-plans/{mealPlan}/quote` | `check_in`, `check_out` | حداکثر ۶۰ شب، روز خروج خارج از جمع؛ حتی یک شب بدون نرخ، total و average را null می‌کند؛ کودک و نفر اضافه فقط نمایشی‌اند. |

در فهرست هتل بدون تاریخ، `display_price` کمترین base_price پلن‌های فعال است. با تاریخ، `display_price` میانگین شبانهٔ ارزان‌ترین پلنی است که تمام شب‌ها را پوشش دهد؛ `total_price` و `room_meal_plan_id` همان پلن جداگانه می‌آیند. `price_basis` برابر `base_price` یا `stay_average` است.

نمونه quote کامل:

```json
{
  "data": {
    "room_id": 12,
    "room_meal_plan_id": 25,
    "check_in": "2027-01-10",
    "check_out": "2027-01-12",
    "nights": 2,
    "currency": "TOMAN",
    "total_price": 2400000,
    "average_nightly_price": 1200000,
    "is_complete": true,
    "daily_prices": []
  },
  "message": "استعلام قیمت با موفقیت دریافت شد."
}
```

## مدیریت قیمت‌گذاری (Phase 08)

تمام مسیرهای مدیریت زیر به `auth:sanctum` و نقش `admin` نیاز دارند. شناسه‌های hotel/room/mealPlan و بازهٔ سنی در محدودهٔ والد کنترل می‌شوند؛ تلاش برای استفاده از فرزند والد دیگر 404 است.

| روش | مسیر | ورودی/رفتار |
|---|---|---|
| `GET` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices` | `from`, `to`؛ حداکثر ۳۶۶ روز، تاریخچه نیز قابل مشاهده است. |
| `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}` | ثبت/ویرایش جزئی یک روز؛ نرخ جدید باید `original_price` و `final_price` داشته باشد؛ omitted حفظ و null صریح `extra_person_price` پاک می‌کند. |
| `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk` | `from`, `to`, اختیاری `weekdays` با ISO 1–7 و فیلدهای نرخ؛ بازهٔ شامل از ۳۶۵ روز بیشتر نیست؛ عملیات اتمیک. |
| `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/{date}` | حذف یک نرخ امروز یا آینده. |
| `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}/daily-prices/bulk` | حذف گروهی روزهای بازه با فیلتر اختیاری هفته. |
| `GET/POST/GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/child-age-ranges[/{ageRange}]` | CRUD بازه‌های سن؛ هم‌پوشانی ممنوع و Snapshot قیمت‌های قبلی پس از ویرایش/حذف حفظ می‌شود. |

ثبت/ویرایش/حذف نرخ گذشته ممنوع و امروز مجاز است (Asia/Tehran). `discount_percent` از original/final به نزدیک‌ترین درصد صحیح محاسبه می‌شود؛ اگر original برابر صفر باشد صفر است. مبلغ هر نرخ حداکثر ۹٬۰۰۰٬۰۰۰٬۰۰۰٬۰۰۰٬۰۰۰ تومان پذیرفته می‌شود تا محاسبات integer ایمن بمانند.

## فیلترهای هتل

- پشتیبانی می‌شوند: جست‌وجوی `q` در نام و توضیح هتل، `city_id`، `is_hunt` و فیلتر Enum `meal_plan` در پلن‌های فعال اتاق.
- فیلتر نوع (`hotel_type_id`) و ستاره (`star_rating` از ۱ تا ۵) پشتیبانی می‌شوند. نوع غیرفعال در فهرست عمومی نیست و برای فیلتر نیز پذیرفته نمی‌شود.
- فیلتر خیابان، محدوده/منطقه و تعداد تخت نیاز نیست و نباید اضافه شود. تعداد تخت مشخصهٔ نمایشی اختیاری اتاق است و در API فیلتر نمی‌شود.
- پشتیبانی می‌شود: فیلتر دقیق ستاره، بازهٔ قیمت تومان، تاریخ ورود/خروج، وعده و مرتب‌سازی قیمت؛ بازه قیمت و وعده همیشه روی یک پلن واجد شرایط اعمال می‌شوند. هتلی که برای پلن‌های واجد شرایطش قیمت معلوم ندارد با قیمت null باقی می‌ماند؛ قیمت معلوم خارج از بازه حذف می‌شود و پلن بی‌قیمت آن را نجات نمی‌دهد. قیمت صفر معتبر است.

## تکمیل Phase 06: جغرافیا و دادهٔ پایهٔ هتل

این بخش، توصیف‌های قدیمی‌تر همین فایل دربارهٔ فیلدهای گمشده را برای routeهای فعلی جایگزین می‌کند. Migrationهای افزایشی ایجاد شده‌اند اما اجرا نشده‌اند؛ تا اعمال آن‌ها endpointهای مرتبط روی دیتابیسی که schema قدیمی دارد در دسترس عملیاتی نیستند.

- `is_hunt` همان «هتل ویژه» است و در کارت عمومی به‌صورت Boolean نمایش داده می‌شود. فیلد دوم ساخته نشده است.
- اطلاعات هتل شامل `name` اجباری، `full_name` اختیاری، `description` متن کامل، `short_description` تا ۵۰۰ نویسه، `hotel_type_id`، `star_rating` nullable از ۱ تا ۵، `address`، سال ساخت/بازسازی شمسی، طبقات، تعداد مستقل کل اتاق هتل، ساعت ورود/خروج `HH:mm` و `sort_order` است. استان از `city.province` به دست می‌آید؛ `province_id` در جدول هتل نداریم. `description` سقف مصنوعی ۲۰۰۰۰ ندارد.
- سال‌های ساخت و بازسازی در صورت ارسال باید سال شمسی مثبت و حداکثر سال جاری باشند؛ بازسازی پیش از ساخت رد می‌شود. تعداد طبقه و کل اتاق فقط اگر مقدار داشته باشند باید مثبت باشند. ساعت‌ها nullable هستند.
- فهرست هتل `description` و فیلدهای داخلی را برنمی‌گرداند؛ جزئیات آن را برمی‌گرداند. `is_hunt` برای ترتیب (نزولی)، سپس `sort_order` و نام استفاده می‌شود.
- شهرهای قدیمی می‌توانند province_id تهی داشته باشند؛ ایجاد شهر جدید به استان نیاز دارد. شهر دو پرچم نمایشی مستقل `is_featured_homepage` و `is_featured_blog` و ترتیب‌های `homepage_sort_order` و `blog_sort_order` دارد. اگر هر دو فیلتر ارسال شوند، ترتیب صفحهٔ اصلی اولویت دارد.
- تصویر شاخص از Media Library و collection تک‌فایلی `featured_image` مدیریت می‌شود؛ ویدیوی معرفی فقط برای هتل و collection تک‌فایلی `intro_video` است. این collectionها به گالری دسته‌بندی‌شده اضافه نمی‌شوند.
- Upload تصویر: JPG/JPEG، PNG، WebP با محدودیت ۴ MiB؛ ویدیو: MP4/WebM/OGG ویدیویی با سقف ۲۰ MiB. تشخیص با محتوای فایل انجام می‌شود، پسوند ناسازگار، تصویر خراب، OGG صوتی و فایل نامعتبر با `422` رد می‌شوند. در جایگزینی فایل قبلی تا ذخیره موفق فایل جدید حفظ می‌شود.
- Routeهای مدیریتی استان و نوع هتل CRUD هستند و `auth:sanctum` به‌همراه نقش `admin` می‌خواهند. حذف استان دارای شهر و حذف نوع دارای هتل با `409` رد می‌شود. نوع غیرفعال عمومی نیست و به هتل تازه نسبت داده نمی‌شود؛ ارتباط قبلی حفظ می‌شود.
- صفحات Markdown مستقل endpointها در [فهرست routeها](routes/README.md) قرار دارند؛ شامل چهار route عمومی جدید، CRUD مدیریت استان/نوع هتل و هشت route رسانه‌ای.

## قالب پاسخ موفق

endpoint سلامت پاسخ HTTP `200` با این ساختار برمی‌گرداند:

```json
{
  "data": {
    "status": "ok"
  },
  "message": "API is available."
}
```

این قالب قرارداد endpoint سلامت است. پاسخ منابع از Laravel API Resourceهای عمومی/مدیریتی و wrapper فعلی `ApiBaseController` استفاده می‌کند؛ schema هر Resource در [API-CONVENTIONS.md](API-CONVENTIONS.md) مستند است.

## خطاها

تمام Exceptionهای مسیر `/api/*` اکنون حتی بدون `Accept: application/json` پاسخ JSON می‌دهند. خطای اعتبارسنجی `422` دارای `message` و `errors` و سایر Exceptionها دارای `message` عمومی هستند؛ status و headerهای لازم مانند `Allow` و `Retry-After` حفظ می‌شوند. Exceptionهای داخلی جزئیات SQL، مسیر فایل یا stack trace را در body نمایش نمی‌دهند. پاسخ خطا و statusهای استاندارد در [API-CONVENTIONS.md](API-CONVENTIONS.md) شرح داده شده‌اند. پاسخ‌های دستی دامنه مانند تعارض `409` ساختار فعلی `{message}` را حفظ می‌کنند.

## Routeهای آماده

| روش | مسیر | توضیح |
|---|---|---|
| `GET` | `/api/v1/health` | بررسی دسترس‌پذیری API؛ پاسخ `200` در صورت پاسخ‌گو بودن سرویس |
| `GET` | `/api/v1/hotels` | فهرست هتل‌های عمومی |
| `GET` | `/api/v1/hotels/{slug}` | جزئیات هتل عمومی |
| `GET` | `/api/v1/hotels/{slug}/reviews` | نظرهای approved |
| `POST` | `/api/v1/hotels/{slug}/reviews` | ثبت نظر مهمان با وضعیت اولیه pending |
| `GET` | `/api/v1/cities` | فهرست شهرها |
| `GET` | `/api/v1/cities/{city_slug}/streets` | خیابان‌های یک شهر |
| `GET` | `/api/v1/amenity-categories` | دسته‌بندی امکانات |
| `GET` | `/api/v1/amenities` | فهرست امکانات |
| `POST` | `/api/v1/admin/auth/login` | ورود مدیر؛ عمومی ولی محدودشده با rate limit |
| `PATCH` | `/api/v1/admin/auth/change-password` | تغییر گذرواژه مدیر اصلی و ابطال تمام توکن‌ها |
| `POST` | `/api/v1/admin/auth/logout` | خروج و ابطال توکن جاری؛ مدیر لازم است |
| `GET` | `/api/v1/admin/auth/me` | اطلاعات کاربر جاری؛ مدیر لازم است |
| `GET` | `/api/v1/admin/auth/sessions` | نشست‌های Sanctum کاربر جاری؛ مدیر لازم است، صفحه‌بندی ثابت ۲۰ |
| `DELETE` | `/api/v1/admin/auth/sessions/{session}` | ابطال نشست متعلق به کاربر جاری؛ مدیر لازم است |
| `POST` | `/api/v1/admin/auth/logout-all` | ابطال همهٔ نشست‌های کاربر جاری، شامل جاری؛ مدیر لازم است |
| `GET` | `/api/v1/admin/users` | فهرست کاربران، جست‌وجوی نام/ایمیل و صفحه‌بندی؛ مدیر لازم است |
| `GET` | `/api/v1/admin/users/{user}` | جزئیات محدود کاربر؛ مدیر لازم است |
| `PATCH` | `/api/v1/admin/users/{user}` | ویرایش نام/ایمیل؛ مدیر لازم است |
| `GET/POST` | `/api/v1/admin/cities` | فهرست صفحه‌بندی‌شده و ایجاد شهر |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/cities/{city}` | جزئیات، ویرایش و حذف شهر |
| `GET/POST` | `/api/v1/admin/streets` | فهرست صفحه‌بندی‌شده و ایجاد خیابان |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/streets/{street}` | جزئیات، ویرایش و حذف خیابان |
| `GET/POST` | `/api/v1/admin/amenity-categories` | فهرست صفحه‌بندی‌شده و ایجاد دسته |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/amenity-categories/{amenity_category}` | جزئیات، ویرایش و حذف دسته |
| `GET/POST` | `/api/v1/admin/amenities` | فهرست صفحه‌بندی‌شده و ایجاد امکان |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/amenities/{amenity}` | جزئیات، ویرایش و حذف امکان |
| `GET/POST` | `/api/v1/admin/hotels` | فهرست مدیریت و ایجاد هتل |
| `GET/PUT/PATCH` | `/api/v1/admin/hotels/{hotel}` | جزئیات و ویرایش هتل |
| `GET` | `/api/v1/rooms/{room}` | جزئیات عمومی اتاق فعال و پلن‌های فعال |
| `GET` | `/api/v1/admin/meal-plan-types` | مقادیر Enum ثابت وعده |
| `POST/DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/featured-image` | آپلود، جایگزینی و حذف تصویر شاخص اتاق |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/rooms` | فهرست صفحه‌بندی‌شده و ایجاد اتاق همراه حداقل یک پلن غذایی |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | جزئیات، ویرایش و حذف اتاق |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans` | فهرست و ایجاد پلن وعده |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | جزئیات، ویرایش و حذف پلن |
| `POST/DELETE` | `/api/v1/admin/hotels/{hotel}/amenities/{amenity}` | اتصال و جداسازی امکان هتل |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/policies` | فهرست صفحه‌بندی‌شده و ایجاد قانون |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | جزئیات، ویرایش و حذف قانون |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/gallery/categories` | فهرست دسته‌های مشترک و ایجاد دسته |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | جزئیات، ویرایش و حذف دسته |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/gallery/media` | فهرست صفحه‌بندی‌شده و بارگذاری رسانه |
| `PUT` | `/api/v1/admin/hotels/{hotel}/gallery/media/order` | ترتیب‌دهی رسانه‌های همین هتل |
| `DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/media/{media}` | حذف رسانهٔ همین هتل |
| `GET` | `/api/v1/admin/hotels/{hotel}/reviews` | فهرست scoped با فیلتر status |
| `PATCH` | `/api/v1/admin/hotels/{hotel}/reviews/{review}` | ویرایش/moderation scoped و پاسخ مدیر |
| `GET` | `/api/v1/admin/hotel-reviews` | فهرست سراسری با جست‌وجو و فیلترها |
| `GET` | `/api/v1/admin/hotel-reviews/{review}` | جزئیات مدیریتی شامل موبایل/ایمیل |
| `PATCH` | `/api/v1/admin/hotel-reviews/{review}` | ویرایش متن، امتیاز، وضعیت و پاسخ؛ تماس تغییر نمی‌کند |
| `DELETE` | `/api/v1/admin/hotel-reviews/{review}` | حذف دائمی؛ claim ۲۴ساعته باقی می‌ماند |

## Routeهای آینده (پیاده‌سازی‌نشده)

این قابلیت‌ها در roadmap هستند و route یا منبع اجرایی آن‌ها در این نسخه موجود نیست:

- مدیریت استان‌ها و انواع هتل؛ تعداد و نوع تخت اتاق (برای مدیریت/نمایش، نه فیلتر هتل).
- قیمت پایهٔ نمایشی و قیمت کودک/نفر اضافه برای مدیریت و نمایش؛ قیمت پایه جای نرخ روزانه نیست و قیمت کودک/نفر اضافه در محاسبهٔ quote دخالت نمی‌کنند.
- نرخ‌های روزانه، تقویم، quote و فیلتر/مرتب‌سازی قیمت در Phase 08 پیاده‌سازی شده‌اند؛ Migration و اجرای runtime هنوز در محیط واقعی تأیید نشده است.
- FAQ هتل، فقط از سؤال مادر ثابت و سؤال اختصاصی هر هتل؛ بدون سؤال مادر متغیر، placeholder یا template engine.
- مقاله، چند هتل و چند لندینگ منتخب برای هر مقاله، جاذبه، لندینگ و SEO.
- Banner و استوری تصویری/ویدیویی صفحهٔ اصلی.
- تماس با ما (مستقل از اطلاعات تماس هتل)، آمار بازدید، Autocomplete و API تجمیعی صفحهٔ اصلی.
- Sitemap خودکار و تکمیل/تأیید `robots.txt` (فایل scaffold فعلی هنوز با دامنه و sitemap production تأیید نشده است).
- رزرو آنلاین، پرداخت و حساب/ورود مهمان خارج از محدوده‌اند.

برای تمام routeهای فعلی، صفحهٔ مستقل Markdown در [docs/routes/README.md](routes/README.md) موجود است. routeهای جدید نیز باید هم‌زمان با پیاده‌سازی، صفحهٔ مستقل Markdown و Attributes متناظر OpenAPI بگیرند. Swagger جایگزین Markdown نیست و Postman Collection فعلاً ایجاد نمی‌شود. دسته‌بندی گالری فعلی حفظ و تکمیل می‌شود؛ سیستم موازی ایجاد نکنید. ساختار Role & Permission و schema دیتابیس بدون تأیید مالک تغییر نکند. Audit Log مدیریتی، فیلترهای خیابان/منطقه/تخت، اطلاعات تماس/وب/شبکه/نقشهٔ صفحهٔ هتل و FAQ پویا لازم نیستند.

## FAQ (Phase 10)

بانک مادر شش scope ثابت `hotel`, `article`, `landing`, `city`, `province`, `site` دارد. تخصیص واقعی و سؤال اختصاصی برای Hotel، City، Province، Landing، Article و مالک ثابت سایت فعال است. جاذبه و اتاق scope ندارند.

- عمومی سایت: `GET /api/v1/faqs`
- FAQ هتل و شهر در جزئیات عمومی فعلی و FAQ استان در `GET /api/v1/provinces/{province:slug}`
- مدیریت بانک مادر: `GET/POST /api/v1/admin/faq-bank/{scope}/items`, `GET/PATCH/DELETE /api/v1/admin/faq-bank/{scope}/items/{item}`
- مدیریت تخصیص و custom برای hotel/city/province/landing: `/api/v1/admin/faqs/{scope}/{owner}` و زیرمسیرهای `bank-items` و `custom`
- مدیریت عمومی سایت: `/api/v1/admin/faqs/site` و زیرمسیرهای `bank-items` و `custom`

هر دو endpointهای مدیریتی Sanctum و نقش `admin` می‌خواهند. جایگزینی تخصیص‌ها اتمیک است؛ FAQ عمومی فقط فیلدهای id/source/question/answer را می‌دهد و مادرها را پیش از customها مرتب می‌کند. HTML رد می‌شود و متن ساده، emoji و newline باقی می‌ماند. سند هر route در [فهرست Routeها](routes/README.md) آمده است.


## صفحات لندینگ — Phase 11

LandingCategory مستقل از دسته‌بندی مقاله و جاذبه است. API عمومی `GET /api/v1/landing-categories` فقط دسته‌های فعال را می‌دهد. `GET /api/v1/landings` با `q`، `category_id` و `per_page` جستجو و صفحه‌بندی می‌کند؛ جزئیات با slug در `GET /api/v1/landings/{slug}` ارائه می‌شود. فقط Landing فعال با `published_at` معتبر و دستهٔ فعال عمومی است؛ رکورد دیگر در endpoint عمومی 404 می‌شود. مرتب‌سازی فهرست انتشار نزولی و سپس شناسه است.

مدیریت با Sanctum و نقش `admin` محافظت شده است: CRUD دسته‌ها و لندینگ‌ها، انتخاب/جایگزینی ترتیبی هتل‌ها در `PUT /api/v1/admin/landings/{landing}/hotels` و تصویر شاخص در مسیر `featured-image`. حذف دستهٔ در حال استفاده با 409 رد می‌شود. انتخاب هتل صرفاً دستی است؛ رابطهٔ غیرفعال در مدیریت می‌ماند اما در خروجی عمومی پنهان می‌شود. Landing بدون هتل مجاز است.

`content` در زمان ذخیره با Stevebauman Purify و allowlist پروژه پاک‌سازی می‌شود؛ حفظ markup مجاز شامل پاراگراف، تیتر، فهرست، تأکید، نقل‌قول، لینک و تصویر است و script، handler، iframe، CSS و scheme ناامن حذف/رد می‌شوند. تصویر شاخص از Media Library و collection تک‌فایلی استفاده می‌کند و فایل از نظر محتوای واقعی اعتبارسنجی می‌شود.

FAQ از scope موجود `landing` استفاده می‌کند: ابتدا بانک مادر فعال و سپس سؤال اختصاصی فعال با ترتیب مستقل ارائه می‌شود؛ حذف Landing فقط تخصیص و FAQهای اختصاصی همان مالک را پاک می‌کند و سؤال مادر مشترک باقی می‌ماند. تغییر slug در این فاز slug قبلی را در `landing_slug_histories` نگه می‌دارد؛ پاسخ 301 و مدل SEO مشترک متعلق به Phase 14 است. اتصال مقاله به Landing در Phase 12 انجام شده و Homepage API در Phase 17 ساخته می‌شود.

تمام routeهای افزوده‌شده صفحهٔ مستقل در [docs/routes/README.md](routes/README.md) دارند. اجرای PHPUnit و Swagger generation در محیط فعلی انجام نشد (PHP/Composer/vendor موجود نیستند).


## مقالات و نظرات مقاله — Phase 12

API عمومی دسته‌بندی‌های فعال را از `GET /api/v1/article-categories` و فهرست منتشرشده را از `GET /api/v1/articles` ارائه می‌کند. فهرست از `category_id`, `q`, `title`, `excerpt`, `page` و `per_page` پشتیبانی می‌کند؛ `title` و `excerpt` فیلترهای جداگانه‌اند و `q` فقط عنوان یا excerpt را جست‌وجو می‌کند. جزئیات با `GET /api/v1/articles/{slug}` است؛ مقاله باید فعال، زمان انتشارش رسیده و دسته‌اش فعال باشد. پیش‌نویس یا محتوای غیرعمومی 404 می‌دهد.

مدیریت دسته‌بندی و مقاله زیر `/api/v1/admin/article-categories` و `/api/v1/admin/articles` با Sanctum و نقش `admin` انجام می‌شود. دسته‌بندی مقاله مستقل از LandingCategory است و حذف دستهٔ دارای مقاله با 409 رد می‌شود. هر Article یک دسته و User نویسنده دارد، Tag ندارد و تغییر slug، مقدار قبلی را در `article_slug_histories` ذخیره می‌کند؛ Redirect واقعی و schema کامل SEO در Phase 14 است. نویسندهٔ عمومی فقط `id` و `name` دارد.

HTML مقاله با Purify پاک‌سازی می‌شود. imageهای محتوا فقط وقتی در خروجی باقی می‌مانند که URL متعلق به رسانهٔ collection `content` همان Article باشد؛ endpointهای مدیریت رسانه درون‌محتوا GIF معتبر را هم می‌پذیرند. سقف فعلی فنی برابر ۴ MiB است و از سقف عمومی تصویر پروژه استفاده می‌کند؛ این یک تصمیم تجاری جدید نیست. تصویر شاخص GIF نمی‌پذیرد. مقالهٔ عمومی هتل‌های منتخب فعال/منتشرشده و Landingهای منتخب قابل انتشار را با ترتیب دستی ارائه می‌کند؛ انتخاب‌های پنهان در API مدیریت باقی می‌مانند. API کامل Homepage، embed template و آمار views اضافه نشده‌اند.

FAQ مقاله از owner scope موجود `article` استفاده می‌کند؛ جدول FAQ جدیدی ایجاد نشده است. خروجی جزئیات ابتدا بانک مادر فعال و سپس سؤال اختصاصی فعال را طبق ترتیب FAQ برمی‌گرداند.

### Article Reviews

`GET /api/v1/articles/{slug}/reviews` فقط نظرهای approved را صفحه‌بندی می‌کند (پیش‌فرض ۲۰ و سقف ۵۰). `POST` عمومی بدون عضویت، نام، موبایل E.164، rating صحیح ۱..۵ و body plain text می‌گیرد؛ email اختیاری و نظر جدید pending است. `average_rating` و `review_count` فقط از approvedها محاسبه می‌شوند؛ بدون نظر تأییدشده مقدار average برابر null و count برابر صفر است. موبایل و email هیچ‌گاه در API عمومی برگردانده نمی‌شوند.

مدیریت سراسری در `/api/v1/admin/article-reviews` و مدیریت nested در `/api/v1/admin/articles/{article}/reviews` است. مدیر می‌تواند نام، امتیاز، متن، وضعیت سه‌گانه و پاسخ متن ساده را مدیریت یا نظر را حذف کند؛ mobile/email در ورودی تغییر مدیر وجود ندارند. ثبت مقاله از `ReviewSubmissionService` Phase 09 استفاده می‌کند؛ کلید deduplication با `reviewable_type=article` از hotel مستقل است، HMAC می‌شود و claim پس از حذف نظر تا پایان TTL باقی می‌ماند. محدودیت IP موجود مشترک است و IP خام ذخیره نمی‌شود.

فهرست دقیق routeها در `docs/routes/README.md` و صفحات مستقل Article و ArticleReview قرار دارد؛ رفتار تست اجرا‌نشده در گزارش `PHASE-12-ARTICLES-REVIEWS.md` ثبت شده است.


## جاذبه‌های گردشگری — Phase 13

### انتشار عمومی

- `GET /api/v1/attraction-categories`: دسته‌های فعال با ترتیب `sort_order`, `id`.
- `GET /api/v1/attractions`: فهرست صفحه‌بندی‌شدهٔ موارد عمومی. فیلترها: `category_id`, `city_id`, `province_id`, `q`, `page`, `per_page`. جست‌وجوی `q` فقط در نام و excerpt است. ترتیب پیش‌فرض انتشار جدیدتر، سپس نام و شناسه است.
- `GET /api/v1/attractions/{attraction:slug}`: جزئیات عمومی. موارد غیرفعال، پیش‌نویس، زمان‌بندی آینده یا با دسته غیرفعال 404 هستند.
- استان از `city.province` استخراج می‌شود. درخواست مدیریتی `province_id` نمی‌پذیرد.
- فهرست عمومی `AttractionListResource` را می‌دهد و محتوای کامل را بارگذاری نمی‌کند؛ جزئیات با `AttractionResource` شامل HTML پاک‌شده، دسته، شهر، استان، تصویر شاخص، گالری مرتب و `related_hotels` است.

### مدیریت

تمام endpointهای زیر `auth:sanctum` و `role:admin` لازم دارند:

| قابلیت | مسیر |
|---|---|
| CRUD دسته‌ها | `/api/v1/admin/attraction-categories` و `/{attraction_category}` |
| CRUD جاذبه | `/api/v1/admin/attractions` و `/{attraction}` |
| تصویر شاخص | `POST/DELETE /api/v1/admin/attractions/{attraction}/featured-image` |
| گالری | `POST /api/v1/admin/attractions/{attraction}/gallery`، `PUT .../gallery/order`، `DELETE .../gallery/{media}` |
| جایگزینی ارتباط هتل و جاذبه | `PUT /api/v1/admin/hotels/{hotel}/attractions` |

ایجاد دسته نام و slug اجباری دارد. حذف دستهٔ دارای جاذبه `409` برمی‌گرداند. ایجاد/ویرایش جاذبه فیلدهای اجباری `attraction_category_id`, `city_id`, `name`, `slug` را الزامی می‌داند و `content` اختیاری است؛ `province_id` با Rule ممنوع است. slug پیشین در `attraction_slug_histories` ذخیره می‌شود. Redirect واقعی به Phase 14 واگذار شده است.

فاصلهٔ رابطه `distance_meters` یک عدد صحیح نامنفی است. درخواست جایگزینی کامل به‌شکل `{"attractions":[{"attraction_id":12,"distance_meters":850}]}` دریافت می‌شود؛ ترتیب آرایه در `sort_order` ذخیره و عملیات در تراکنش اجرا می‌شود. فاصله فقط مقدار ثبت‌شدهٔ مدیر است.

### HTML و رسانه

HTML با Purify allowlist موجود پاک‌سازی می‌شود؛ تگ/ویژگی اجرایی، iframe، style و تصاویر درون محتوا حذف می‌شوند. تصاویر فقط از Media Library و فایل‌های واقعی JPEG/PNG/WebP با سقف مشترک ۴ MiB پذیرفته می‌شوند؛ نام فایل UUID است. Featured image از collection تک‌تصویری و gallery از collection چندتصویری استفاده می‌کند. حذف/مرتب‌سازی رسانه به رکوردهای collection و مدل همین جاذبه scope شده است.

### گسترش جزئیات عمومی هتل

`GET /api/v1/hotels/{hotel:slug}` فیلد `nearby_attractions` را با موارد منتشرشدهٔ متصل، دسته، تصویر، فاصلهٔ ثبت‌شده و ترتیب دستی برمی‌گرداند. موارد نامرتبط یا نامنتشرشده نمایش داده نمی‌شوند. جاذبه‌های مرتبط در جزئیات جاذبه نیز فقط هتل فعال و منتشرشده را نشان می‌دهند.

### موارد خارج از محدوده

در این فاز مختصات/نقشه/مسیریابی/محاسبهٔ خودکار فاصله، FAQ، Review، SEO و Redirect کامل، Sitemap، بازدید جاذبه و Frontend ایجاد نشده‌اند. سؤال `OPEN-010` دربارهٔ مختصات/نقشه همچنان باز است.

### مستندات مستقل

فهرست route docs مربوط در [docs/routes/README.md](routes/README.md) آمده است. قرارداد OpenAPI در `app/OpenApi/AttractionOpenApiOperations.php` و `AttractionOpenApiSchemas.php` ثبت شده؛ تولید زندهٔ Swagger در این فاز اجرا نشده است.

## SEO عمومی — Phase 14.3 در شاخه توسعه

جزئیات عمومی هتل، مقاله، لندینگ، جاذبه، شهر و استان حاوی `seo` است؛ `canonical_path` مستقل از دامنه و `canonical_url` فقط از override معتبر یا `FRONTEND_URL` معتبر ساخته می‌شود. صفحات ثابت از `GET /api/v1/seo/static-pages/{key}` خوانده می‌شوند. داده ساخت‌یافته هتل، مقاله و جاذبه از فیلدهای واقعی تولید می‌شود و AggregateRating فقط با نظر تأییدشده وجود دارد. اجرا و تست runtime هنوز NOT_RUN است.

### قرارداد Breadcrumb

فیلد `breadcrumbs` در جزئیات هتل و جاذبه از `structured_data` مستقل است. در صورت وجود دامنه معتبر Frontend و شهر معتبر، یک `BreadcrumbList` شامل نام و مسیرهای جغرافیایی واقعی و صفحه مقصد ارائه می‌شود؛ در غیر این صورت null است. Frontend مسئول درج JSON-LD در HTML است.

## بنر و استوری — Phase 15 در حال توسعه

بنرهای عمومی از `GET /api/v1/banners` و استوری‌های صفحه اصلی از `GET /api/v1/stories` دریافت می‌شوند. مسیرهای مدیریتی زیر Sanctum و نقش admin هستند. شروع بازه شامل و پایان غیرشامل است. ویدیوی استوری MP4/WebM تا ۵۰ MiB با ffprobe بررسی می‌شود؛ در نبود ffprobe فایل ویدیو پذیرفته نمی‌شود. تصویر JPEG/PNG/WebP با محدودیت موجود تصویر بررسی می‌شود. تراکنش دیتابیس rollback کامل filesystem را تضمین نمی‌کند. وضعیت runtime: NOT_RUN.

سقف سراسری Media Library در کد ۵۰ MiB است. تصویرهای قبلی و تصویر استوری حداکثر ۴ MiB و ویدیوهای مسیرهای قدیمی حداکثر ۱۰ MiB هستند؛ این مقدار، سقف مؤثر قبلی پکیج را حفظ می‌کند. ویدیوی استوری MP4/WebM حداکثر ۵۰ MiB است و ffprobe و ffmpeg را برای بررسی stream و decode نیاز دارد. مقادیر `upload_max_filesize`، `post_max_size`، سقف وب‌سرور، فضای ذخیره و زمان پردازش محیط واقعی مستقل‌اند و اینجا تأیید نشده‌اند.

- [GET /api/v1/homepage — صفحه اصلی](routes/api-v1-homepage-show.md)

- [GET /api/v1/autocomplete — جست‌وجوی سریع](routes/api-v1-autocomplete-index.md)

- [GET /sitemap.xml](routes/api-sitemap-xml.md)
- [GET /robots.txt](routes/api-robots-txt.md)

## مختصات جغرافیایی — Phase 21

`latitude` (از ‎-90 تا 90) و `longitude` (از ‎-180 تا 180) اختیاری و nullable هستند. هر دو باید عدد معتبر یا هر دو null باشند. دقت ذخیره حداکثر هشت رقم اعشار است. صفر معتبر است. در ویرایش، فیلد ارسال‌نشده حفظ می‌شود و جفت نهایی اعتبارسنجی می‌شود؛ برای حذف مختصات هر دو را null ارسال کنید. پاسخ نامعتبر 422 است.

در `data` پاسخ، هر دو کلید همیشه ارائه می‌شوند: `{"latitude":36.2972,"longitude":59.6067}` یا `{"latitude":null,"longitude":null}`. نوع JSON عدد یا null است؛ نه رشته.

مسیرهای موجود: `POST /api/v1/admin/hotels`، `PUT/PATCH /api/v1/admin/hotels/{hotel}`، `GET /api/v1/admin/hotels/{hotel}`، `GET /api/v1/admin/hotels` و `GET /api/v1/hotels/{hotel:slug}`. مسیر جدید یا سرویس نقشه/Geocoding ایجاد نشده است. فهرست عمومی هتل تغییر نکرده است.

نمونه PATCH:

```json
{"latitude": 36.2972, "longitude": 59.6067}
```

## پوستر ویدیوی معرفی — Phase 22

فیلد `intro_video_poster` در پاسخ هتل از نوع MediaResource (`id`, `name`, `mime_type`, `size`, `url`) یا `null` است. آدرس `url` برای Poster ویدیو در فرانت‌اند استفاده می‌شود. پوستر فقط برای هتل دارای `intro_video` نمایش داده می‌شود؛ `featured_image` مستقل است.

- [آپلود یا جایگزینی پوستر](routes/api-v1-admin-hotels-intro-video-poster-store.md): POST multipart/form-data، فایل `file`، JPEG/PNG/WebP حداکثر ۴ MiB.
- [حذف پوستر](routes/api-v1-admin-hotels-intro-video-poster-destroy.md): DELETE، پاسخ 200.
- مسیرهای نمایش: جزئیات عمومی هتل، جزئیات و فهرست مدیریت و پاسخ ایجاد/ویرایش هتل.
- ذخیره در Media Library موجود، بدون Migration. آپلود پوستر بدون ویدیو با 422 و خطای `file` رد می‌شود. حذف یا جایگزینی موفق ویدیو پوستر قبلی را نیز حذف می‌کند؛ شکست جایگزینی ویدیو هر دو رسانه قبلی را حفظ می‌کند. حذف یا جایگزینی پوستر اثری بر ویدیو ندارد.

## Phase 23 — منوی غذایی و احراز هویت مدیر اصلی



`food_menu` متن سادهٔ اختیاری (`string|null`)، حداکثر ۱۶٬۳۸۳ نویسه (حداکثر ۴ بایت UTF-8 به‌ازای هر نویسه در ستون TEXT) است. در PUT/PATCH عدم ارسال آن مقدار قبلی را حفظ می‌کند و `null` آن را پاک می‌کند. در فرانت‌اند به‌صورت متن، نه HTML خام، نمایش داده شود. مستقل از Meal Plan و قیمت‌گذاری است.

[تغییر گذرواژه](routes/api-v1-admin-auth-change-password.md): رمز جدید حداقل ۱۲ نویسه و حداکثر ۷۲ بایت، با رمز فعلی و تأیید. فقط حساب Seeder که نشانگر داخلی یکتا دارد وارد می‌شود. توکن‌های سایر حساب‌ها رد می‌شوند. سند JSON موجود برای تغییرات Phase 23 به‌صورت ایستا اصلاح شده است؛ بازتولید کامل Swagger و آزمون آن NOT_RUN هستند و باید در محیط ایزوله انجام شوند.

## Phase 24 — وعده‌های غذایی و زبان فارسی API

- مقادیر معتبر: `breakfast` (با صبحانه)، `breakfast_lunch` (با صبحانه و ناهار)، `full_board` (با سه وعده غذایی)، `room_only` (بدون وعده غذایی)، `half_board` (نیم‌برد)، `all_inclusive` (آل اینکلوسیو).
- تنها مقدار جدید `breakfast_lunch` است. انواع قبلی، شناسه‌ها، ارتباط اتاق و وعده و تمام قیمت‌ها حفظ شده‌اند. ستون موجود رشته‌ای است؛ Migration یا Backfill لازم نیست.
- پیام‌های تولیدشده توسط API به فارسی ارائه می‌شوند، مستقل از Accept-Language. کلیدهای JSON، مقدارهای Enum، شناسه‌ها، URL، وضعیت HTTP و فیلدهای خطا بدون تغییر هستند. محتوای ثبت‌شده کاربران ترجمه نمی‌شود.

- تست‌ها و Swagger runtime: NOT_RUN؛ فایل Swagger فعال به‌صورت ایستا اصلاح شده است.
