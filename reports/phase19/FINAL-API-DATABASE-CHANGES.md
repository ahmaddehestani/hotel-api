# Phase 19 — تغییرات API و دیتابیس

Baseline: `047edd0c26d063273dc60468193e4bbc790df2ac`

---

## API — Routeهای مهم

### افزوده / بازیابی‌شده

| Method | URI | نام | رفتار |
|---|---|---|---|
| GET | `/sitemap.xml` | `sitemap.root` | XML لحظه‌ای |
| GET | `/robots.txt` | `robots` | متن لحظه‌ای |
| DELETE | `/api/v1/admin/gallery/media/{media}` | `gallery.media.destroy` | حذف رسانه orphan؛ 409 اگر به هتل لینک دارد |
| PATCH | `/api/v1/admin/hotels/{hotel}/gallery/media/{media}` | `hotels.gallery.media.patch` | به‌روز pivot |
| PATCH | `.../category` | `hotels.gallery.media.category.patch` | دسته pivot |
| POST | `.../media/{media}` | `hotels.gallery.media.attach` | attach shared |

### حذف / جایگزین

- **`public/robots.txt`** حذف شد → فقط route (جلوگیری از سایه روی `robots.txt` پویا).
- Routeهای CRUD تک‌جاذبهٔ PR18 برای pivot هتل **بازگردانده نشد** — مصوب: `PUT /api/v1/admin/hotels/{hotel}/attractions` (replace).

### بدون تغییر قرارداد عمومی مهم

- Pricing: `GET /meal-plans/{mealPlan}/calendar|quote`
- Hotels public: index/show، reviews
- Auth admin: Sanctum + role admin

**CSV endpoint:** `final-api-changes.csv`

---

## Request / Response / Validation

- `AdminGalleryUploadRequest`, `AdminGalleryMediaCategoryRequest` — اعتبارسنجی آپلود/دسته
- `LandingHotelReplaceRequest`, `CityRequest` — اصلاحات جزئی Phase C
- `RoomWriteRequest` (OpenAPI) — `meal_plans` required هم‌راستا با API
- پاسخ‌های استاندارد 422/429 در OpenAPI برای عملیات paginated

---

## Authentication / Authorization

- بدون تغییر سیاست: یک admin؛ gate `role:admin`
- Login throttle 5/min حفظ شد
- Testing: limiter نام `api` بدون سقف — **فقط `APP_ENV=testing`**

---

## Breaking changes

| مورد | شدت | توضیح |
|---|---|---|
| حذف robots استاتیک | پایین | مصرف‌کننده باید از همان URL استفاده کند؛ محتوا پویا |
| Migration حذف‌شده جاذبه | متوسط | نصب از صفر OK؛ DB قدیمی با migration اجراشده ممکن است نیاز به بررسی دستی داشته باشد |
| OpenAPI schema rename/split | متوسط | کلاینت‌های codegen ممکن است نیاز به regen داشته باشند |

**هیچ breaking عمدی روی JSON response فیلدهای عمومی هتل/اتاق بدون مستندات Task C گزارش نشد** — بازبینی diff توصیه می‌شود.

---

## دیتابیس — Migrationها

### حذف‌شده

- `database/migrations/2026_12_03_000002_create_attractions_tables.php` — تکرار با `2026_12_06_000005` (Phase 13)

### اصلاح‌شده (نمونه)

- `2026_12_06_000001_upgrade_rooms_and_meal_plans_for_phase_07.php`
- `2026_12_06_000002_create_daily_pricing_tables.php`

### جداول / روابط (مصوب، بدون migration جدید در این فاز مگر موارد بالا)

- `attractions`, `attraction_hotel` — schema Phase 13
- `hotel_gallery_media` pivot — گالری مشترک
- `contact_messages`, `article_daily_views`, `site_settings` — Phase 16

---

## نصب و ارتقا

### نصب از صفر

```bash
composer install
cp .env.example .env
php artisan key:generate
# configure DB
php artisan migrate
php artisan l5-swagger:generate
php artisan test
```

### ارتقای DB موجود

1. Backup کامل
2. بررسی جدول `migrations` — آیا `2026_12_03_000002` اجرا شده؟
3. اگر بله و جداول تکراری: **اقدام دستی مالک** قبل از migrate
4. `php artisan migrate`

**Rollback:** migrationهای production را در محیط واقعی بدون مجوز اجرا نکنید.

---

## Model relationships (تغییرات مهم)

- `Hotel::attractions()` — قرارداد Phase 13 (pivot با فاصله و ...)
- `GalleryMedia::galleryHotels()` + delete guard 409
- `SharedMediaOwner` + attach/detach service

---

## Frontend آینده

- Sitemap/robots از دامنهٔ `FRONTEND_DOMAIN`
- OpenAPI 359 عملیات — منبع truth برای فرانت بعدی