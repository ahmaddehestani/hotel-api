# Phase 19 — تست، امنیت، کارایی (نهایی)

## نتایج تست SQLite (معیار اصلی CI محلی)

| متریک | مقدار |
|---|---:|
| Tests | 256 |
| Passed | 249 |
| Failed | 0 |
| Errors | 0 |
| Skipped | 7 |
| Assertions | 5539 |
| مدت (~) | 40–44s |
| Exit code | 0 |

**JUnit:** `reports/phase19/final-phpunit-sqlite.xml`  
**خروجی:** `reports/phase19/final-sqlite-test-output.txt`

### Skipped (۷)

| کلاس | تعداد | علت |
|---|---:|---|
| `HotelGalleryUploadSecurityTest` | 3 | `ffmpeg` / ساخت fixture ویدیو |
| `PromoApiTest` | 4 | `ffmpeg` و `ffprobe` در PATH نیست |

**نصب پیشنهادی Windows (مالک):**  
`winget install Gyan.FFmpeg` یا دانلود از https://ffmpeg.org و افزودن `bin` به PATH؛ سپس `where ffmpeg` و اجرای مجدد تست‌های بالا.

---

## MariaDB (`hotel_api_phase19_test`) — نتیجه نهایی واقعی

**پیکربندی:** `reports/phase19/phpunit.mariadb.xml`, env `HOTEL_API_USE_MARIADB_TEST_DB=1`  
**اجرای معتبر:** همان run پس از اصلاح harness (بدون restart از ابتدا توسط مالک).

| متریک | مقدار |
|---|---:|
| Tests | 256 |
| Passed (اجراشده) | 240 |
| Failed | 0 |
| Errors | 0 |
| Skipped | 16 |
| Assertions | 5265 |
| مدت | 19:14 |
| Exit code | 0 |
| PHPUnit Notices | 1 (OK, but there were issues) |

**JUnit:** `reports/phase19/final-phpunit-mariadb.xml`  
**Log:** `reports/phase19/final-mariadb-test-output.txt`

### ۱۶ Skip روی MariaDB

| علت | تعداد |
|---|---:|
| ffmpeg / ffprobe (گالری + Promo) | 7 |
| `skipUnlessSqlite()` — trigger/rollback مخصوص SQLite | 9 |

کلاس‌های نمونه برای skip دیتابیس: `AttractionApiTest`, `FaqApiTest`, `HotelApiTest` (۲), `HotelRoomApiTest`, `LandingApiTest`, `Phase08PricingTest`, `RedirectResolveTest`, `SeoMetadataApiTest`.

---

## کاهش Assertions: 5587 (Task C) → 5539 (SQLite نهایی)

**دلیل quantified (مقایسه JUnit testcase به testcase):** مجموع **−۴۸** assertion.

| منبع | توضیح |
|---|---|
| `HotelGalleryUploadSecurityTest` (۲۴ متد) | هر متد **−۲** assertion: در `setUp` دو `assertSame` مربوط به اجبار SQLite (`database.default` و `:memory:`) حذف شد و به `bootstrapProjectDatabaseSchema()` منتقل شد؛ این دو assert قبلاً **قبل از هر تست** اجرا و شمارش می‌شدند (۲۴×۲=۴۸). |
| سایر تغییرات assertion | برخی assertها از ستون `media.gallery_category_id` به pivot `hotel_gallery_media` منتقل شدند (تعداد خالص در همان ۴۸ لحاظ شده؛ رفتار تست قوی‌تر است نه ضعیف‌تر). |

اسکریپت شواهد: `reports/phase19/compare-junit-assertions.php`  
Task C XML: `task-c/phpunit-results.xml` (5587)؛ نهایی: `final-phpunit-sqlite.xml` (5539).

**SQLite 5539 vs MariaDB 5265:** تفاوت عمدتاً به‌خاطر **۹ skip اضافه** روی MariaDB (سناریوهای SQLite-only که assertionهایشان اصلاً اجرا نمی‌شوند) و تفاوت جزئی Unit (`SecurityConfigurationTest` datapool در برخی runها).

---

## Rate Limiter در Testing — آیا تست امنیت تضعیف شده؟

**خیر — برای محدودیت‌های امنیتی مصوب پوشش حفظ شده است.**

| مکانیزم | تحت تأثیر `Limit::none()` برای limiter `api`? | شواهد |
|---|---|---|
| محدودیت نظرات هتل/مقاله (۴مین درخواست → 429) | **خیر** | منطق اپ: `review_submission_rate_limits` — `HotelReviewApiTest` و `ArticleReviewApiTest` روی SQLite و MariaDB **PASS** با `assertStatus(429)` |
| `POST /contact-messages` throttle `5,1` | **خیر** | middleware اختصاصی route |
| `POST /admin/auth/login` throttle `5,1` | **خیر** | middleware اختصاصی route |
| `GET /autocomplete` throttle `60,1` | **خیر** | middleware اختصاصی route |
| `POST /articles/.../views` throttle `60,1` | **خیر** | middleware اختصاصی route |
| سقف سراسری `ThrottleRequests:api` (۶۰/min) | **بله، فقط در testing** | برای جلوگیری از 429 کاذب در suite طولانی MariaDB؛ **production بدون تغییر** (`Limit::perMinute(60)`) |
| مستندات OpenAPI پاسخ 429 | **خیر** | `SwaggerDocumentationTest` همچنان وجود response 429 را بررسی می‌کند (spec، نه runtime middleware سراسری) |

تغییر: `app/Providers/RouteServiceProvider.php` — شرط `app()->environment('testing')`.

---

## Swagger

| بررسی | نتیجه |
|---|---|
| `php artisan l5-swagger:generate` | exit 0 |
| `SwaggerDocumentationTest` | 8/8 |
| `compare-openapi.php` | 359 expected = 359 actual |

---

## composer

| دستور | exit | یادداشت |
|---|---:|---|
| `composer validate` | 0 | |
| `composer check-platform-reqs` | 0 | PHP 8.4.22 |
| `composer audit` | 100 | **NOT_RUN** — network disabled به packagist advisories |

---

## تغییرات تست در Phase 19 (خلاصه)

- بازنویسی `HotelAttractionApiTest`, `AttractionManagementApiTest`, `HotelAttractionResourceTest` پس از PR18
- افزودن/بازیابی `SitemapAndRobotsTest`
- `SwaggerDocumentationTest` — `meal_plans` required
- Harness: `ConfiguresIsolatedTestDatabase`, `phpunit.mariadb.xml`, `CreatesApplication` override
- `Phase16ContactAndViewsTest` — سازگار با MariaDB migrate:fresh
- `RouteServiceProvider` — `Limit::none()` برای `api` فقط در `testing` (رفع 429 ناشی از cache/file در suite طولانی)

---

## امنیت

### رفع‌شده / تأیید‌شده در فاز

- اعتبارسنجی آپلود رسانه (`ValidMediaUpload`, Form Requestها) — بدون خاموش کردن برای pass تست
- CORS به‌روز در `config/cors.php`
- Handler API — پیام عمومی بدون افشای trace در پاسخ JSON
- Routeهای admin با `auth:sanctum` + `role:admin`
- throttle اختصاصی: login 5/min، contact 5/min، article views 60/min — **در production فعال**

### باز / نیازمند اقدام مالک

- `composer audit` اجرا نشد
- ویدیو: بدون ffmpeg تست end-to-end اجرا نشد
- نام route تکراری در نام‌گذاری (`api.v1.admin.api.v1.admin.*`) — cosmetic، بدون تداخل URI

---

## کارایی

- ممیزی N+1 و زمان پاسخ در execution log این فاز **NOT_RUN** (بدون عدد ساختگی).
- `HotelPriceQuery` در Task C اصلاح شده — regression pricing روی SQLite سبز.

---

## یکپارچگی داده (شواهد تست)

- Gallery shared media: 409 هنگام delete در use — `GalleryMedia::delete`, `SharedGalleryMediaServiceTest`
- Pricing overlap / daily — `Phase08PricingTest` (SQLite triggers؛ MariaDB skip بخشی)
- Sitemap: محتوای منتشرنشده / redirect — `SitemapAndRobotsTest`

---

## محدودیت‌های محیط

- Windows 10، PHP 8.4.22
- ffmpeg/ffprobe: not installed
- composer audit: no network in agent sandbox