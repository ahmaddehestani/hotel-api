# وضعیت پیاده‌سازی — جاری و تاریخی

Phase 17 با PR #17 در master ادغام شده است. Phase 18 در شاخه کاری است و Sitemap و Robots در هر درخواست از داده جاری ساخته می‌شوند. تست‌ها و Swagger و MySQL همچنان NOT_RUN هستند.


## Phase 17 — شاخه کاری

Homepage API و Autocomplete در سورس شاخه پیاده‌سازی شده‌اند؛ کش Homepage: NOT_IMPLEMENTED / DISABLED. تست runtime، MySQL/SQLite، Swagger و Migration: NOT_RUN. این شاخه هنوز در master ادغام نشده است.


## Phase 15 — وضعیت پس از ادغام

- بنر، گروه/آیتم استوری، مسیرهای عمومی و مدیریتی و مدیریت رسانه با PR #14 در SHA `9da4b459a5f2609e89add5e4013eabbb515ef1be` در master ادغام شده‌اند؛ صحت اجرای PHP، ویدیو، Migration MySQL و Swagger هنوز تأیید نشده است (NOT_RUN).
- Phase 19 (Task A–C + مأموریت نهایی روی شاخه `phase/19-final-audit`): PHPUnit SQLite **249/256 passed** (۷ skipped ffmpeg)؛ Swagger **359/359**؛ Sitemap/Robots بازیابی شد. MariaDB PHPUnit اختیاری: اجرای نهایی **0 failure / 0 error / 16 skipped / 5265 assertions** (`final-phpunit-mariadb.xml`). `composer audit` در محیط agent اجرا نشد. commit/merge توسط مالک. Phase 16 در سورس پیاده است؛ وضعیت قدیمی «آغاز نشده» دیگر معتبر نیست.

## Current Implementation Snapshot — Phase 14 در master

- Metadata و API مدیریتی/عمومی SEO، تاریخچه و رزرو slug، Resolve و داده Schema.org با PR #13 و SHA `9aad91898f8badd80a64512e3ca353270dc34618` در master موجود هستند. انطباق هدف و runtime تا بررسی واقعی PARTIAL / NOT_RUN است؛ Migration روی Production اجرا نشده است.
- محدودیت حذف آبشاری MySQL، خطای پاک‌سازی فایل و SQL خارج از سرویس slug در PHASE-14-SEO-REDIRECTS.md ثبت شده است.

## Historical Implementation Snapshot پس از Phase 13

- **Baseline:** شاخه `phase/13-tourist-attractions` از SHA مبنای تأییدشدهٔ `b59e188a89d4256a29858abb5149e579623817bf` ساخته شد. پیاده‌سازی Phase 13 از طریق PR شمارهٔ ۱۱ با squash در SHA `1aa83ed22562f2953caa78dbc581359a30345de9` در master ادغام شده است.
- **Current Implementation:** دستهٔ مستقل جاذبه، جاذبه، تاریخچهٔ slug، رسانهٔ شاخص/گالری، انتشار عمومی، جست‌وجو، فیلتر دسته/شهر/استان، API عمومی/مدیریتی و ارتباط دستی هتل-جاذبه با فاصله و ترتیب پیاده‌سازی شده‌اند.
- **Target Requirements Compliance:** PARTIAL تا اجرای runtime؛ مختصات/نقشه همچنان OPEN-010، SEO/Redirect کامل به Phase 14، و Homepage/Sitemap به فازهای بعدی واگذار شده‌اند. FAQ و Review برای جاذبه عمداً وجود ندارند.
- **شمارش ایستا پس از تغییرات:** ۱۹۶ route نام‌گذاری‌شده و ۲۹۰ عملیات OpenAPI مورد انتظار (۲۶۲ قبلی + ۲۸ روش Phase 13)، ۲۵ Migration، ۳۰ Model و ۱۶۹ تست تعریف‌شده در سورس. آمار Route/OpenAPI با PHP/Route Collection یا Generator زنده تأیید نشده است.
- **Migration/DB:** Migration افزایشی `2026_12_06_000005_create_attraction_tables.php` چهار جدول `attraction_categories`, `attractions`, `attraction_slug_histories`, `attraction_hotel` را می‌سازد. روی دیتابیس واقعی یا Production اجرا نشده؛ schema واقعی `UNKNOWN` است.
- **Testing/Runtime:** ۱۱ تست Feature اختصاصی Attraction و assertions تطبیق Swagger تعریف شده‌اند؛ هیچ تستی در این محیط اجرا نشده (`NOT_RUN`). PHP، Composer، PHPUnit، MySQL و Swagger Generator در دسترس نبودند. سازگاری Migration با MySQL واقعی تأیید نشده است.
- **Security/HTML/Media:** محتوای عمومی با Purify allowlist موجود پاک‌سازی می‌شود و تصاویر درون HTML حذف می‌شوند. آپلود فقط JPEG/PNG/WebP با اعتبارسنجی محتوای واقعی و سقف مشترک ۴ MiB دارد؛ نام‌ها UUID هستند و حذف/مرتب‌سازی gallery محدود به مدل جاذبه است.
- **وابستگی‌ها:** پکیج تازه‌ای اضافه نشد. Queue و محدودیت runtime فاز 06.2 همچنان طبق گزارش همان فاز باقی‌اند.

### وضعیت ماژول Phase 13

| ماژول | Current Implementation Status | Target Compliance | شواهد | تست تعریف‌شده | Runtime |
|---|---|---|---|---|---|
| Attraction Categories | IMPLEMENTED | PARTIAL | Migration، Model، CRUD admin، فهرست عمومی فعال، منع حذف دستهٔ درحال‌استفاده | `AttractionApiTest`, `SwaggerDocumentationTest` | NOT_RUN |
| Attractions | IMPLEMENTED | PARTIAL | Migration، Model، slug history، انتشار، filter/search، Resourceهای عمومی/مدیریتی | `AttractionApiTest`, `SwaggerDocumentationTest` | NOT_RUN |
| Attraction HTML | IMPLEMENTED | PARTIAL | Purify پروفایل موجود، حذف img در محتوای HTML، خروجی public Resource | تست sanitization در `AttractionApiTest` | NOT_RUN |
| Attraction Media | IMPLEMENTED | PARTIAL | featured collection تک‌تصویری و gallery چندتصویری، upload و مالکیت scoped | تست ورودی نامعتبر و مالکیت مسیر در `AttractionApiTest` | NOT_RUN |
| Hotel–Attraction | IMPLEMENTED | PARTIAL | Pivot یکتا با distance_meters/sort_order، replace اتمیک و نمایش دوطرفهٔ عمومی | `AttractionApiTest` | NOT_RUN |
| Attraction City/Province | IMPLEMENTED | PARTIAL | city_id با استان معتبر؛ Province فقط از City Resource | `AttractionApiTest` | NOT_RUN |

## Historical Phase 12 Snapshot

- Phase 12 در PR #9 با squash در master ادغام شد و مستندات وضعیت از طریق PR #10 همگام شدند؛ SHA مبنای پس از اصلاح مستندات `b59e188a89d4256a29858abb5149e579623817bf` است.
- Article، دستهٔ مستقل، تاریخچهٔ slug، روابط مرتب `article_hotel` و `article_landing` و Article Reviews در سورس وجود دارند. HTML با Purify پاک‌سازی می‌شود؛ رسانهٔ درون متن فقط از collection همان مقاله مجاز است. Article FAQ از زیرساخت مشترک استفاده می‌کند.
- Phase 12 گزارش داده بود ۶ جدول جدید و APIهای عمومی/مدیریتی مقاله و دسته، ارتباط، رسانه، نظرات و FAQ ایجاد شده‌اند. آزمون runtime و Migration MySQL در محیط آن فاز اجرا نشده بود.
- در SHA مبنای Phase 13 فایل `IMPLEMENTATION-STATUS.md` به‌صورت باینری/ناخوانا بود. این نسخهٔ UTF-8 از آخرین نسخهٔ متنی سالم در والد commit Phase 12 بازیابی و با شواهد شاخه فعلی reconciled شد؛ سوابق تاریخی زیر حفظ شده‌اند.


## Historical Implementation Snapshot پس از Phase 11 (master پس از PR #7)

- **Branch/Base:** Phase 11 از master مبنای `7decafab59c51a4d16a7752ae15141ef14582a92` توسعه یافت و با squash merge commit `20e7db99cb2398aa36e4a5b5542038d3c5994acd` در master ثبت شد.
- **Current Implementation:** Landing Pages و Landing Categories در سورس این شاخه IMPLEMENTED هستند: migration، مدل‌ها، Requests، Resources، سرویس پاک‌سازی HTML، Controllers، routeها، انتخاب هتل، تصویر شاخص و اتصال FAQ.
- **Target Requirements Compliance:** PARTIAL تا اجرای PHP/MySQL و بررسی runtime؛ پوشش ایستا با بخش Phase 11 و کدهای موجود هماهنگ شده است. SEO redirect مشترک، اتصال Article و Homepage API عمداً به فازهای 14، 12 و 17 واگذار شده‌اند.
- **تعریف و آمار:** تست Feature اختصاصی و تست Swagger توسعه یافته‌اند؛ شمار تستِ اجراشده وجود ندارد. PHP، Composer و `vendor/` موجود نیستند؛ PHPUnit، Artisan، Swagger generation و Migration MySQL برابر NOT_RUN هستند.
- **Migration/DB:** Migration چهار جدول landing_categories, landings, landing_hotel و landing_slug_histories را تعریف می‌کند؛ روی هیچ دیتابیس واقعی یا Production اجرا نشده است.
- **وابستگی:** `stevebauman/purify` به composer.json/lock افزوده شده؛ حل وابستگی با اجرای Composer و سازگاری runtime تأیید نشده است.

### وضعیت ماژول‌های Phase 11

| ماژول | Current Implementation Status | Target Compliance | شواهد | تست تعریف‌شده | Runtime |
|---|---|---|---|---|---|
| Landing Categories | IMPLEMENTED | PARTIAL | مدل، Migration، CRUD مدیریتی، فهرست عمومی فعال و محدودیت حذف امن | `LandingApiTest`, `SwaggerDocumentationTest` | NOT_RUN |
| Landing Pages | IMPLEMENTED | PARTIAL | draft/publish، slug یکتا و تاریخچه، جستجو، pagination، featured homepage، Resource عمومی/مدیریتی | `LandingApiTest`, `SwaggerDocumentationTest` | NOT_RUN |
| Landing HTML Security | IMPLEMENTED | PARTIAL | Purify با allowlist و ذخیرهٔ sanitized؛ وابستگی اجرا نشده | تست sanitization در `LandingApiTest` | NOT_RUN |
| Landing Media | IMPLEMENTED | PARTIAL | Spatie collection تک‌فایلی و upload/replace/delete با ValidMediaUpload | تست تصویر در `LandingApiTest` | NOT_RUN |
| Landing–Hotel Selection | IMPLEMENTED | PARTIAL | pivot مرتب، sync تراکنشی، نگه‌داشت انتخاب‌های غیرفعال برای مدیریت و پنهان‌سازی عمومی | تست relation/rollback در `LandingApiTest` | NOT_RUN |
| Landing FAQ | IMPLEMENTED | PARTIAL | FaqScope/owner whitelist و FAQ عمومی/مدیریتی، حذف مالک‌محور | `LandingApiTest`, `FaqApiTest` | NOT_RUN |


## Historical Implementation Snapshot پس از Phase 10

- **شاخه/مبنا:** `phase/10-faq-infrastructure`, از master در `7677d4bbfd13668f02e930e78cb2528b720b1619`.
- **وضعیت فعلی:** Phase 06.2 ادغام شده؛ اتاق و وعده Phase 07، قیمت‌گذاری Phase 08 و نظر هتل Phase 09 در سورس پیاده‌سازی شده‌اند. Phase 10 بانک FAQ شش حوزه، API مادرها و مالک‌ها، اتصال به Hotel/City/Province/site و نمایش عمومی FAQ هتل/شهر/استان را اضافه می‌کند. اتصال Article/Landing به ایجاد مدل‌های آن فازها وابسته است.
- **شمارش ایستا:** ۱۳۴ route نام‌گذاری‌شده و ۱۹۷ عملیات OpenAPI شامل HEAD در تعریف‌های محلی وجود دارند. PHP در محیط موجود نیست، بنابراین شمارش و قراردادها با اجرای Route Collection یا تولید Swagger تأیید نشده‌اند. Migration FAQ اجرا نشده و PHPUnit برابر `NOT_RUN` است.

### Historical Phase 09 Snapshot (2026-12-06)

- **شاخه/مبنا در آن مرحله:** `phase/09-hotel-reviews`, از master در `23831add47deae38f2aa4746a2d1404681cefd91`.
- **Hotel Reviews — Current Implementation at Phase 09:** IMPLEMENTED. نظر عمومی مهمان، وضعیت `ReviewStatus` سه‌گانه، moderation scoped و سراسری، Resourceهای عمومی/مدیریتی مجزا، فیلترها، حذف مدیر، claim ۲۴ساعته و محدودیت سه ارسال/IP/ساعت پیاده‌سازی شده‌اند.
- **Hotel Reviews — Target Compliance:** COMPLETE براساس تطبیق ایستای کد و قرارداد Phase 09؛ اجرای واقعی endpointها هنوز اثبات نشده است.
- **تغییر داده:** Migration افزایشی mobile/email nullable و status را اضافه و boolean legacy را فقط برای statusهای null به approved/pending تبدیل می‌کند. ستون قدیمی `is_approved` حفظ و هنگام save به‌عنوان projection status همگام می‌شود. هیچ دادهٔ واقعی بررسی/تغییر نکرده‌ایم.
- **حفاظت ضدتکرار:** کلید موبایل HMAC شامل هتل است؛ قید یکتا و expiry در جداول مجزا هستند و با حذف review حذف نمی‌شوند. IP خام ذخیره نمی‌شود؛ پاک‌سازی hourly زمان‌بندی شده است.
- **تست:** `HotelReviewApiTest` برای ثبت/اعتبارسنجی/عدم افشای PII، تکرار، rate limit و مدیریت توسعه یافته؛ `SwaggerDocumentationTest` با فیلدهای جدید همگام شده است. شمار نتیجهٔ اجراشده وجود ندارد.
- **Runtime Verification:** NOT_RUN — PHP، Composer، `vendor`، PHPUnit و MySQL آزمایشی در این محیط در دسترس نیستند؛ Swagger تولید/آزمون نشده است. Migration روی Production اجرا نشده است.
- **وضعیت زمان ثبت Snapshot:** Article Reviews در Phase 12 برنامه‌ریزی شده بود؛ Phase 10 و دیگر ماژول‌ها در آن مقطع آغاز نشده بودند.

## Historical Phase 08 Snapshot (2026-12-06)

این بخش شواهد سورس Phase 08 پس از Merge Commit `23831add47deae38f2aa4746a2d1404681cefd91` را ثبت می‌کند. Migrationهای آن روی MySQL اجرا نشده و PHPUnit/Swagger runtime همچنان NOT_RUN هستند.

| ماژول | پیاده‌سازی فعلی شاخه | انطباق هدف | شواهد | تست تعریف‌شده | Runtime |
|---|---|---|---|---|---|
| قیمت پایه و Resource پلن | IMPLEMENTED | COMPLETE | `RoomMealPlan.base_price` nullable و مستقل از نرخ شبانه؛ در درخواست و Resource مدیریتی/عمومی حضور دارد. | Phase08PricingTest و تست‌های قبلی | NOT_RUN |
| نرخ روزانه و تقویم | IMPLEMENTED | PARTIAL | مدل/جدول `room_daily_prices` با یکتایی پلن/تاریخ، قیمت اصلی/نهایی، نفر اضافه، تقویم عمومی/مدیریتی و API تک‌روز/گروهی | Phase08PricingTest؛ اعتبارسنجی، partial update، null/zero، تاریخ گذشته و rollback | NOT_RUN |
| قیمت کودک و بازه سنی | IMPLEMENTED | PARTIAL | بازه‌های غیرهمپوشان در سطح هتل؛ قیمت روزانه با Snapshot سن و حفظ سوابق در ویرایش/حذف بازه | Phase08PricingTest؛ overlap، مالکیت و snapshot | NOT_RUN |
| Quote اقامت | IMPLEMENTED | PARTIAL | فقط نرخ همان پلن و شب‌های ورود تا پیش از خروج؛ نرخ ناقص total/average را null می‌کند؛ کودک و نفر اضافه به جمع وارد نمی‌شوند | Phase08PricingTest؛ شب ناقص، صفر و حدود تاریخ | NOT_RUN |
| قیمت و فیلتر فهرست هتل | IMPLEMENTED | PARTIAL | قیمت پایه بدون تاریخ و میانگین/مجموع همان پلن با تاریخ؛ فیلتر و مرتب‌سازی SQL پیش از pagination، null-last | Phase08PricingTest؛ انتخاب پلن، known/unknown و قیمت صفر | NOT_RUN |
| Swagger و مستندات قیمت‌گذاری | IMPLEMENTED | PARTIAL | OpenAPI attributes/schema و صفحات route/API به‌روزرسانی شده؛ artifact تولیدشده در این محیط بازتولید نشده است | SwaggerDocumentationTest تعریف‌شده | NOT_RUN |

**ریسک/محدودیت:** Migration افزایشی نوشته شده، اما سازگاری MySQL و اجرای rollback در MySQL اثبات نشده است. اجرای PHP 8.3، PHPUnit، Swagger generator و MySQL از این محیط ممکن نبود؛ این وضعیت به معنی Passed نیست. طرح صف همچنان پیش‌فرض `sync` و جدول jobs همچنان خارج از Phase 08 است.

## Historical Phase 07 Snapshot (2026-12-06)

این بخش وضعیت شاخهٔ `phase/07-rooms-meal-plans` را از Snapshot مبنا جدا می‌کند. Migration نوشته شده اما اجرا نشده است. PHP و Composer در محیط جاری در دسترس نیستند؛ بنابراین PHPUnit، Artisan، Swagger runtime و MySQL اجرا/تأیید نشده‌اند.

| ماژول | پیاده‌سازی فعلی شاخه | انطباق هدف | شواهد و موارد باقی‌مانده | Runtime |
|---|---|---|---|---|
| Rooms | IMPLEMENTED | PARTIAL | `Room` دارای `bed_count`, `is_active`, `sort_order`, `first_priced_at` و Media Library تصویر شاخص است؛ ایجاد اتاق با حداقل یک پلن تراکنشی؛ حذف پس از سابقه قیمت مسدود. Migration MySQL اجرا نشده است. | NOT_RUN |
| Meal Plans | IMPLEMENTED | PARTIAL | PHP String Backed Enum با پنج مقدار مصوب، یکتایی نوع در اتاق، وضعیت/ترتیب و قواعد حداقل پلن/حداقل پلن فعال. نام/توضیح legacy در schema حفظ می‌شود. | NOT_RUN |
| Room amenities | PARTIAL | COMPLETE (API هدف) | رابطه‌ها و endpointهای مدیریتی اتاق حذف شده‌اند؛ امکانات هتل مستقل باقی است؛ جدول و داده pivot قدیمی عمداً حفظ شده‌اند. | NOT_RUN |
| Public room presentation | IMPLEMENTED | PARTIAL | `GET /api/v1/rooms/{room}` و گزینه‌های ترکیبی اتاق/پلن در HotelResource؛ انتشار فقط اتاق/هتل/پلن فعال. قیمت Phase 08 هنوز وجود ندارد. | NOT_RUN |
| Room featured image | IMPLEMENTED | PARTIAL | collection تک‌تصویری `featured_image` و Routeهای آپلود/جایگزینی/حذف با scope هتل و اعتبارسنجی فایل موجود. Storage واقعی تست نشده است. | NOT_RUN |

**Migration و داده:** Migration جدید افزایشی است و پیش از DDL مقادیر ناشناخته و برخوردهای یکتایی را بررسی می‌کند. مقدارهای شناخته‌شده انگلیسی/فارسی نگاشت می‌شوند؛ مقدار ناشناخته یا نوع تکراری Migration را متوقف می‌کند. هیچ row یا pivot برای مهاجرت حذف نمی‌شود. `first_priced_at` نشانگر حفاظتی است و نوشتن قیمت در این فاز وجود ندارد. اجرای واقعی و rollback روی MySQL بررسی نشده‌اند.

**آزمون‌ها:** تست‌های Feature برای ساخت nested، validation/یکتایی، scope، قواعد پلن فعال، انتشار عمومی، Enum، حفاظت سابقه قیمت، rollback با SQLite Trigger و چرخه تصویر شاخص تعریف/به‌روزرسانی شده‌اند. هیچ تستی اجرا نشده؛ شمار Passed/Failed قابل گزارش نیست. Trigger و schema تست SQLite با اجرای PHPUnit تأیید نشده‌اند.

**Phase 06.2 و Phase 08:** Phase 06.2 با ادغام PR #2 تکمیل شده، اما تست runtime آن همچنان راستی‌آزمایی‌نشده و Database Queue همچنان با پیش‌فرض `sync` است. Phase 08 شروع نشده است.

---


این سند سه وضعیت مستقل را گزارش می‌کند: وجود قابلیت در سورس، انطباق ایستای سورس با نیازمندی هدف، و راستی‌آزمایی runtime. وجود کلاس یا route به‌تنهایی اثبات رفتار اجراشده نیست. CURRENT-PROJECT-AUDIT.md snapshot تاریخی Commit مبناست؛ نتیجه‌های گزارش‌های قدیمی‌تر نیز در انتهای این فایل آرشیو شده‌اند و وضعیت جاری محسوب نمی‌شوند.

## وضعیت پس از اجرای Phase 06.2 (2026-12-05)

این بخش وضعیت سورس روی شاخهٔ `phase/06.2-security-infrastructure` را از Snapshot مبنا جدا می‌کند. این به‌روزرسانی، آزمون runtime یا تأیید محیط مالک نیست.

| ماژول | پیاده‌سازی فعلی پس از تغییر | انطباق هدف | شواهد و موارد باقی‌مانده | تست‌های تعریف‌شده | Runtime |
|---|---|---|---|---|---|
| Sanctum Token Expiration | IMPLEMENTED | PARTIAL | سقف پیش‌فرض ۴۳۲۰۰ دقیقه، تنظیم `SANCTUM_EXPIRATION` و expires_at صریح اضافه شده؛ مقدار نامعتبر به ۳۰ روز برمی‌گردد. | تست صدور، سقف قدیمی و انقضای صریح تعریف شده | NOT_RUN |
| CORS | IMPLEMENTED | PARTIAL | allowlist از `CORS_ALLOWED_ORIGINS`; در Production بدون مبدأ معتبر fail-closed؛ غیر Production بدون تنظیم wildcard توسعه دارد. تأیید دامنه‌های واقعی مالک باقی است. | تست‌های واحد سیاست origin تعریف شده | NOT_RUN |
| اعتبارسنجی خیابان هتل | IMPLEMENTED | COMPLETE (رفتار اصلاح‌شده) | فیلد حذف‌شده از null صریح جدا شده؛ تغییر شهر با street_id حذف‌شدهٔ نامعتبر خطا می‌دهد و null صریح مجاز است. | تست Feature تعریف شده | NOT_RUN |
| اتمیک‌بودن ایجاد/ویرایش هتل | IMPLEMENTED | PARTIAL | ایجاد/ویرایش و sync امکانات در DB transaction قرار گرفت؛ شکست DB rollback می‌شود. عملیات فایل رسانه‌ای خارج از این Controller/transaction است. | تست‌های شکست pivot برای create/update تعریف شده | NOT_RUN |
| Database Queue | PARTIAL | PARTIAL | پیش‌فرض همچنان `sync` است؛ `after_commit=true` تنظیم شد. Migration جدول `jobs` اضافه نشده و فعال‌سازی database driver نیازمند مجوز تغییر schema است. | تست runtime اجرا نشده | UNKNOWN |
| Credential مدیر و روش bootstrap | OUT_OF_SCOPE | OUT_OF_SCOPE | عمداً دست‌نخورده؛ ریسک تاریخی credential ثابت حل‌شده تلقی نمی‌شود. | تست/اصلاحی در این محدوده نیست | NOT_RUN |
| تغییر رمز / بازیابی / Refresh Token | OUT_OF_SCOPE | OUT_OF_SCOPE | طبق آخرین دستور مالک، هیچ endpoint یا flow اضافه نشده است؛ AUTH-003/004 با AUTH-015 superseded هستند. | آزمونی برای قابلیت خارج از محدوده تعریف نشده | NOT_RUN |

### شمارش‌های پس از تغییر

- Routeهای نام‌گذاری‌شده: 98؛ route یا قرارداد endpoint جدیدی اضافه یا تغییر داده نشد.
- Migrationها: 18؛ schema و Migration تغییر نکردند.
- Modelها: 14؛ تعداد بدون تغییر.
- تست‌های تعریف‌شده: 88 متد آزمون بر مبنای شمارش Snapshot (75) به‌علاوه 13 متد جدید؛ هیچ‌کدام در این محیط اجرا نشدند. شمارش دقیق به اجرای PHPUnit در checkout کامل نیاز دارد.
- Runtime محلی: PHP و Composer در محیط حاضر نبودند؛ Artisan، PHPUnit و MySQL اجرا نشدند.

## Baseline Implementation Snapshot

| شاخص | مقدار مبنا و شاهد |
|---|---|
| Repository / Branch / Commit | ahmaddehestani/hotel-api / master / a7fbbdbda63c6be90f2cd3ac3499f50713173c66 |
| تاریخ ممیزی | 2026-12-05، تاریخ ثبت ممیزی در این گفتگو؛ خود فایل ممیزی تاریخ مستقل در سرصفحه ندارد |
| PHP هدف | 8.3؛ نسخهٔ runtime در محیط ممیزی در دسترس نبود |
| Laravel در composer.lock | 13.45.0؛ مقدار نصب‌شده در محیط ممیزی UNKNOWN |
| دیتابیس هدف | MySQL؛ اتصال، نسخهٔ سرور، schema زنده و migrationهای اعمال‌شده UNKNOWN |
| بسته‌های اصلی قفل‌شده | Sanctum 4.5.0؛ Spatie Permission 8.5.2؛ Spatie Media Library 11.23.15؛ Spatie Query Builder 7.3.5؛ L5-Swagger 12.0.1؛ swagger-php 7.11.0؛ PHPUnit 12.5.45 |
| Routeهای نام‌گذاری‌شده | 98: تعداد 12 route عمومی/سلامت و 86 route مدیریتی؛ login از گروه احراز‌شده مستثنا و 85 route دیگر زیر auth:sanctum و role:admin هستند |
| عملیات OpenAPI | 145 جفت method/path در JSON ایستا، با احتساب HEAD؛ تطبیق ایستا با routeها گزارش شده، نه اجرای HTTP |
| Migrationها | 18 فایل PHP در database/migrations در درخت Commit مبنا |
| Modelها | 14 فایل PHP در app/Models |
| Form Requestها | 28 فایل PHP در app/Http/Requests بر اساس درخت Git Commit مبنا؛ متن ممیزی عدد 29 را گزارش کرده است. این اختلاف حل‌نشده حفظ می‌شود و شمارش سورس 28 است |
| API Resourceها | 27 فایل PHP در app/Http/Resources |
| تست‌های تعریف‌شده | 75 متد آزمون: 74 Feature در 14 فایل و یک Unit نمونه؛ همچنین 19 فایل PHP در tests. تعریف تست معادل اجرای موفق نیست |
| صفحات مستقل مستندات API | 98 فایل route در docs/routes، یکی برای هر route نام‌گذاری‌شده |
| Swagger / OpenAPI | L5-Swagger و Attributeهای OpenAPI 3.1 در سورس/lock وجود دارند؛ JSON، UI و Feature Test در محیط ممیزی اجرا نشدند |
| اجرای PHP در محیط ممیزی | اجرا نشد؛ PHP و Composer در PATH آن محیط نبودند. PHP هدف 8.3 در runtime واقعی تأیید نشد |
| اجرای MySQL و schema | هیچ اتصال یا query دیتابیس انجام نشد؛ وضعیت اتصال و migrationهای اعمال‌شده UNKNOWN |
| اجرای PHPUnit در محیط ممیزی | تستی اجرا نشد؛ Passed/Failed/Skipped/Assertions این ممیزی UNKNOWN |
| روش شمارش | درخت GitHub در Commit مبنا شامل 408 blob و 57 ورودی directory بود؛ شمارش فایل‌ها از blobها و شمارش‌های عملیاتی از CURRENT-PROJECT-AUDIT.md است |

### بسته‌های مهم و تفکیک نسخه‌ها

نسخه‌های بالا نسخه‌های قفل‌شده در composer.lock هستند، نه ادعای نصب یا اجرا در محیط مالک. نسخه هدف PHP در composer.json برابر ^8.3 و config.platform.php برابر 8.3.0 گزارش شده است. ممیزی ایستا سازگاری constraintهای lock را با PHP 8.3 بررسی کرد، اما runtime PHP 8.3، composer install/check-platform-reqs، Artisan، HTTP و اجرای برنامه را در محیط ممیزی تأیید نکرد.

### تعریف وضعیت‌ها

**Current Implementation Status در ماتریس تاریخی زیر** بر کد موجود در Commit مبنای ممیزی دلالت دارد:

- IMPLEMENTED: مسیر اصلی قابلیت در سورس وجود دارد؛ این برچسب کیفیت نهایی یا اجرای موفق را ثابت نمی‌کند.
- PARTIAL: بخشی از قابلیت کدنویسی شده ولی مسیر یا الزام مهمی ناقص است.
- NOT_IMPLEMENTED: قابلیت اجرایی در سورس وجود ندارد.
- DOCUMENTED_ONLY: کد اجرایی پیدا نشده و قابلیت فقط به‌صورت نیاز/برنامه در مستندات آمده است.
- UNKNOWN: شواهد سورس برای تعیین وضعیت کافی نیست.

**Target Requirements Compliance** نسبت به تصمیمات APPROVED در HOTEL-API-MASTER-SPEC.md و DECISIONS.md است:

- COMPLETE: شواهد ایستای کد، محدودهٔ مصوب را پوشش می‌دهد.
- PARTIAL: بخشی از نیاز مصوب پوشش داده شده است.
- NOT_MET: نیاز اصلی غایب یا با تصمیم مصوب متعارض است.
- UNKNOWN: نیاز یا شواهد کافی برای نتیجه وجود ندارد.

**Runtime Verification** فقط نتیجه اجرای واقعی را نشان می‌دهد:

- VERIFIED: رفتار در محیط متناسب اجرا و تأیید شده است.
- PARTIALLY_VERIFIED: اجرای بخشی از مسیرها انجام شده ولی دامنه کامل یا محیط هدف پوشش ندارد.
- NOT_RUN: در ممیزی مبنا قابلیت اجرا نشده است.
- UNKNOWN: وضعیت runtime/دیتابیس/production قابل تعیین نبوده است.

در ماتریس، استناد به فایل و وجود تست «شاهد سورس» است. هیچ‌یک به‌تنهایی VERIFIED نیست. خروجی runtime تاریخی در آرشیو انتهای سند است و به این Snapshot تعمیم داده نمی‌شود.

## Historical Baseline Module Matrix (Commit a7fbbdbda63c6be90f2cd3ac3499f50713173c66)

این ماتریس Snapshot ممیزی مبنا است و وضعیت Phase 06.2 تا Phase 10 را نشان نمی‌دهد؛ برای وضعیت‌های فعلی به خلاصهٔ ابتدای فایل و Snapshotهای فازها مراجعه کنید.

| Module | Current Implementation Status | Target Requirements Compliance | Existing Code Evidence | Missing Requirements | Test Coverage | Runtime Verification | Planned Phase |
|---|---|---|---|---|---|---|---|
| Core API Architecture | PARTIAL | PARTIAL | routes/api/v1.php؛ ApiBaseController؛ 28 Request فایل‌شماری‌شده؛ 27 Resource؛ Controllerهای V1 | Controllerهای فعلی عمدتاً Eloquent مستقیم‌اند؛ Service دامنه‌ای فقط برای نشست‌ها دیده شده؛ Service برای منطق پیچیدهٔ جدید هدف است، نه مجوز بازنویسی CRUD سالم | ApiExceptionResponseTest و تست‌های Feature؛ تعریف شده، اجرا نشده | NOT_RUN | نگهداری در همه فازها؛ بازبینی نهایی Phase 19 |
| Authentication and Admin Sessions | PARTIAL | PARTIAL | app/Http/Controllers/Api/V1/Admin/AuthController.php؛ app/Services/UserSessionService.php؛ config/sanctum.php؛ personal_access_tokens migration؛ 6 route احراز/نشست | expiration سراسری null است؛ عمر ۳۰روزه، تغییر رمز با رمز فعلی و ابطال همه توکن‌ها در سورس نیست | AdminAuthenticationTest و AdminUserSessionManagementTest | NOT_RUN | Phase 06.2 |
| User Management | IMPLEMENTED | COMPLETE | app/Http/Controllers/Api/V1/Admin/UserController.php؛ app/Http/Requests/AdminUserRequest.php؛ app/Http/Resources/AdminUserResource.php؛ 4 route مدیریتی | محدودهٔ مصوب موجود: حساب عادی فقط از مدیریت، بدون role assignment؛ حذف/غیرفعال‌سازی خارج از تصمیم مصوب این ماژول است | AdminUserSessionManagementTest | NOT_RUN | حفظ وضعیت؛ الزامات امنیتی مرتبط Phase 06.2 |
| Admin Bootstrap and Seeder | PARTIAL | NOT_MET | app/Console/Commands/CreateAdminCommand.php؛ database/seeders/AdminUserSeeder.php؛ DatabaseSeeder.php | مسیر تعاملی admin:create هست؛ AdminUserSeeder دارای credential ثابت است و نباید در محیط عملیاتی با آن seed شود | تست اختصاصی فرمان در audit یافت نشد | NOT_RUN | Phase 06.2 |
| Role and Permission | IMPLEMENTED | PARTIAL | app/Models/User.php؛ alias نقش در app/Http/Kernel.php؛ migrationهای Spatie | API مدیریت عمدتاً role را بررسی می‌کند و permission ریزدانه ندارد؛ تعداد حساب admin در DB زنده UNKNOWN؛ نقش جدید خارج از محدوده است | تست احراز؛ تست اختصاصی Role/Permission یافت نشد | UNKNOWN | Phase 06.2 فقط برای hardening مجاز؛ حفظ ساختار |
| Cities, Provinces and Streets | IMPLEMENTED | PARTIAL | app/Models/Province.php، app/Models/City.php، app/Models/Street.php؛ migrations 2026_12_02_000001 تا 000002 و جغرافیای قبلی؛ Public/Admin Controllers و Requests | کد Phase 06 وجود دارد؛ نگاشت رکوردهای قدیمی به استان و اعمال migration روی MySQL معلوم نیست؛ اشکال street_id در ماژول هتل ثبت شده | GeographyApiTest؛ GeographyHotelMasterDataApiTest | NOT_RUN | Phase 06 کد موجود؛ بررسی نگاشت/محیط در 06.2 |
| Hotel Types | IMPLEMENTED | PARTIAL | app/Models/HotelType.php؛ app/Http/Controllers/Api/V1/HotelTypeController.php و Admin/HotelTypeController.php؛ app/Http/Requests/HotelTypeRequest.php؛ migration 2026_12_02_000003 | داده اولیه نام/slug انواع را مالک تعیین می‌کند؛ migration واقعی و مقدارهای جاری DB UNKNOWN | GeographyHotelMasterDataApiTest | NOT_RUN | Phase 06 کد موجود؛ داده‌گذاری/راستی‌آزمایی طبق مالک |
| Hotel Management | IMPLEMENTED | PARTIAL | app/Models/Hotel.php؛ app/Http/Controllers/Api/V1/Admin/HotelController.php؛ app/Http/Requests/HotelRequest.php؛ app/Http/Resources/HotelResource.php و AdminHotelResource.php؛ migrations hotels و 2026_12_02_000004 | فیلتر ستاره در route فعلی نیست؛ فیلتر قیمت و نرخ تقویمی غایب؛ street_id هنگام تغییر شهر ممکن است null صریح را نادرست رد کند؛ برخی عملیات چندمرحله‌ای transaction ندارند | HotelApiTest؛ GeographyHotelMasterDataApiTest | NOT_RUN | Phase 06 کد موجود؛ قیمت/تقویم Phase 08؛ integrity/security 06.2 |
| Hotel Media | IMPLEMENTED | PARTIAL | app/Http/Controllers/Api/V1/Admin/PresentationMediaController.php؛ app/Rules/ValidMediaUpload.php؛ Media Library؛ featured_image و intro_video در Modelها/routeها | اعتبارسنجی محتوای واقعی و ساختار انجام می‌شود اما decode کامل/codec video اثبات نشده؛ limits ثابت گالری hotel حفظ؛ رفتار production/storage نامعلوم | HotelGalleryUploadSecurityTest تعریف شده؛ audit تاریخی skippedها را جدا ثبت می‌کند | NOT_RUN | Phase 06.2 و Phase 19 برای بررسی ایزوله |
| Hotel Amenities | IMPLEMENTED | COMPLETE | app/Models/Amenity.php؛ app/Models/AmenityCategory.php؛ amenity_hotel؛ app/Http/Controllers/Api/V1/Admin/HotelAmenityController.php؛ routeها/Resourceها | امکانات هتل باید از امکانات اتاق مستقل بماند؛ داده DB اعمال‌شده UNKNOWN | AmenityApiTest | NOT_RUN | نگهداری؛ بدون فاز توسعه مستقل مصوب |
| Legacy Room Amenities | IMPLEMENTED | NOT_MET | database/migrations/2026_11_29_000005_create_amenity_pivot_tables.php؛ app/Http/Controllers/Api/V1/Admin/HotelAmenityController.php؛ app/Http/Requests/RoomRequest.php | نیاز نهایی امکانات اختصاصی اتاق را حذف کرده؛ pivot و endpointهای موجود با هدف تعارض دارند؛ پیش از حذف باید داده و دامنهٔ اصلاح مجاز بررسی شود | AmenityApiTest | NOT_RUN | Phase 07؛ بررسی داده/تغییر schema فقط با مجوز همان فاز |
| Gallery Management | IMPLEMENTED | PARTIAL | app/Models/GalleryCategory.php؛ app/Models/GalleryMedia.php؛ app/Http/Controllers/Api/V1/Admin/HotelGalleryController.php؛ migration 2026_11_29_000006 | ساختار موجود باید حفظ شود؛ دسته‌بندی در schema سراسری است ولی مسیر hotel-scoped به نظر می‌رسد و ستون hotel_id ندارد؛ مالکیت باید روشن/سازگار شود | HotelGalleryUploadSecurityTest؛ تست reorder/category coverage محدود | NOT_RUN | Phase 06.2 برای ریسک امنیتی؛ ادامه فقط با بررسی مالکیت دسته |
| Hotel Policies | IMPLEMENTED | COMPLETE | app/Models/HotelPolicy.php؛ app/Http/Controllers/Api/V1/Admin/HotelPolicyController.php؛ app/Http/Requests/HotelPolicyRequest.php؛ migration 2026_11_29_000007 | در محدودهٔ مصوب نقص عملکردی عمده‌ای در ممیزی ایستا گزارش نشده؛ اجرای DB/HTTP نامعلوم | HotelPolicyApiTest تعریف شده | NOT_RUN | حفظ؛ regression در Phase 19 |
| Rooms | IMPLEMENTED | PARTIAL | app/Models/Room.php؛ app/Http/Controllers/Api/V1/Admin/HotelRoomController.php؛ app/Http/Requests/RoomRequest.php؛ app/Http/Resources/RoomResource.php؛ migration 2026_11_29_000004 | bed_count اختیاری و وضعیت/ترتیب لازم اضافه نشده؛ جزئیات عمومی مستقل با ID، عدم hard delete بعد از قیمت؛ امکانات اتاق باید حذف شوند؛ ظرفیت فقط مشخصه نمایشی است | HotelRoomApiTest؛ تست‌های دیگر به scope اتاق اشاره دارند | NOT_RUN | Phase 07؛ وابسته به Phase 06.2 و بررسی داده |
| Meal Plans | IMPLEMENTED | PARTIAL | app/Models/RoomMealPlan.php؛ app/Http/Controllers/Api/V1/Admin/RoomMealPlanController.php؛ app/Http/Requests/RoomMealPlanRequest.php؛ migration 2026_11_29_000004؛ فیلتر meal_plan | مقدار فعلی name/description متنی است، نه PHP backed enum؛ description اختصاصی حذف هدف است؛ تعداد نوع/ترتیب/وضعیت و منع تکرار نوع بر اساس Enum باید پیاده شود؛ قیمت هر ترکیب نیست | HotelRoomApiTest | NOT_RUN | Phase 07؛ وابسته به room و enum/mapping مصوب |
| Base Display Price | DOCUMENTED_ONLY | NOT_MET | RoomMealPlan در سورس مبنا ستون/قیمت پایه ندارد | قیمت پایهٔ اختیاری مستقل هر پلن صرفاً نمایشی است و نباید نرخ روزانه را جایگزین کند | تست اختصاصی ندارد | NOT_RUN | Phase 08 پس از Phase 07 |
| Daily Pricing and Calendar | DOCUMENTED_ONLY | NOT_MET | در migrations/modelهای baseline جدول نرخ روزانه نیست؛ درخواست/route قیمت دیده نشد | نرخ روزانهٔ اتاق+پلن، تاریخ میلادی، تومان صحیح، تقویم عمومی، تخفیف، quote بازه و قواعد نبود نرخ باید ساخته شود | تست اختصاصی ندارد | NOT_RUN | Phase 08؛ وابسته به Phase 07 و mapping داده |
| Child Age Ranges | DOCUMENTED_ONLY | NOT_MET | Model/table/route مربوط در baseline نیست | بازه‌های سنی در سطح هتل، سن کامل، مرزهای inclusive و عدم هم‌پوشانی | تست اختصاصی ندارد | NOT_RUN | Phase 08 |
| Child and Extra Person Prices | DOCUMENTED_ONLY | NOT_MET | ستون، Model، API و محاسبهٔ این قیمت‌ها در baseline نیست | ثبت و نمایش به ازای نفر/شب؛ هرگز در total اقامت دخالت نکند؛ جزئیات snapshot تاریخی هنوز فنی است | تست اختصاصی ندارد | NOT_RUN | Phase 08 پس از تأیید طرح فاز |
| Hotel Reviews | PARTIAL | PARTIAL | app/Models/HotelReview.php؛ app/Http/Controllers/Api/V1/HotelReviewController.php و Admin/HotelReviewController.php؛ app/Http/Requests/StoreHotelReviewRequest.php؛ migration 2026_11_29_000007 | فقط boolean is_approved؛ public POST به route وصل نیست؛ فیلد موبایل/ایمیل و status سه‌گانه نیست؛ موبایل/ایمیل نباید عمومی شود؛ مدیریت moderation لازم است | HotelReviewApiTest؛ ثبت عمومی پوشش ندارد | NOT_RUN | Phase 09؛ وابسته به 06.2 |
| Article Reviews | DOCUMENTED_ONLY | NOT_MET | هیچ ArticleReview model/table/route در baseline tree وجود ندارد | ثبت مهمان بدون عضویت، همان سه وضعیت و قواعد مشترک نظرات، PII فقط مدیریت، پاسخ مدیر | تستی یافت نشد | NOT_RUN | Phase 12؛ وابسته به Phase 09، 10 و 11 |
| FAQ Infrastructure | IMPLEMENTED | PARTIAL | `FaqScope`, سه Model و Migration FAQ؛ API بانک مادر، تخصیص و custom؛ اتصال عمومی Hotel/City/Province/site | اتصال مالک‌های Article و Landing پس از ایجاد مدل‌ها؛ محتوای اولیهٔ بانک مادر از مالک دریافت نشده | `FaqApiTest` (تعریف شده؛ اجرا نشده) | NOT_RUN | Phase 10 تکمیل شد؛ Phase 11/12 برای ownerهای Article/Landing |
| Landing Pages | DOCUMENTED_ONLY | NOT_MET | Landing Model/Controller/Resource/Migration در baseline tree نیست | دسته‌بندی مستقل، انتشار، SEO/FAQ، انتخاب دستی هتل، ارتباط با مقاله و home | تستی یافت نشد | NOT_RUN | Phase 11؛ وابسته به FAQ Phase 10 |
| Landing Categories | DOCUMENTED_ONLY | NOT_MET | Category domain/migration/API لندینگ در baseline نیست | دسته‌بندی مستقل از article/attraction و مدیریت slug/ترتیب طبق نیازهای مصوب | تستی یافت نشد | NOT_RUN | Phase 11 |
| Articles | DOCUMENTED_ONLY | NOT_MET | Article Model/Controller/Resource/Migration در baseline tree نیست | محتوای HTML امن، تصویر/GIF معتبر، نویسنده، انتشار، FAQ/SEO، روابط دستی hotel/landing، جستجو | تستی یافت نشد | NOT_RUN | Phase 12؛ وابسته به Phase 09، 10 و 11 |
| Article Categories | DOCUMENTED_ONLY | NOT_MET | ArticleCategory domain/table/route در baseline نیست | دسته‌بندی مستقل؛ مقاله یک category دارد و Tag ندارد | تستی یافت نشد | NOT_RUN | Phase 12 |
| Tourist Attractions | DOCUMENTED_ONLY | NOT_MET | Attraction Model/Controller/Resource/Migration در baseline نیست | شهر و دسته مستقل، انتشار، محتوا/رسانه، رابطهٔ دستی به هتل با فاصله روی رابطه؛ بدون FAQ/نظر | تستی یافت نشد | NOT_RUN | Phase 13 |
| Attraction Categories | DOCUMENTED_ONLY | NOT_MET | Category domain/migration/API جاذبه در baseline نیست | دسته‌بندی مستقل از article و landing | تستی یافت نشد | NOT_RUN | Phase 13 |
| SEO Metadata | DOCUMENTED_ONLY | NOT_MET | Model/table/Resource/API مستقل SEO در baseline نیست | SEO برای هتل، article، landing، attraction، شهر، استان و صفحات ثابت؛ fallback، OG و noindex/follow طبق تصمیم مصوب | تستی یافت نشد | NOT_RUN | Phase 14؛ وابسته به محتوا Phase 11–13 |
| Slug and URL Redirects | PARTIAL | PARTIAL | slugهای unique و route binding بر slug در Hotel/City/Province؛ migrations و public routes موجود | نگهداری slug قدیمی و 301 مستقیم، منع chain/loop و مقصد نهایی وجود ندارد؛ HTTP 301 را Frontend اجرا می‌کند | HotelApiTest و Geography tests تعریف شده | NOT_RUN | Phase 14؛ وابسته به SEO |
| Banners | DOCUMENTED_ONLY | NOT_MET | Model/table/route/media collection بنر در baseline وجود ندارد | بنر تصویری با placement، بازهٔ نمایش، ترتیب، وضعیت، لینک داخلی/HTTP(S) | تستی یافت نشد | NOT_RUN | Phase 15 |
| Story Groups and Items | DOCUMENTED_ONLY | NOT_MET | Story Model/table/route در baseline وجود ندارد؛ ویدیوی معرفی هتل قابلیت جداست | گروه/کاور و آیتم تصویر یا ویدیو برای homepage، زمان‌بندی و لینک؛ مدت و سقف رسانه نیاز به تصمیم فنی | تستی یافت نشد | NOT_RUN | Phase 15؛ وابسته به زیرساخت رسانه |
| Contact Messages | DOCUMENTED_ONLY | NOT_MET | Message model/table/admin/public route در baseline وجود ندارد | فرم نام/موبایل/موضوع/متن، ایمیل اختیاری؛ مدیریت خوانده‌شده/نشده و حذف؛ بدون نمایش عمومی/ارسال پاسخ | تستی یافت نشد | NOT_RUN | Phase 16 |
| Site Settings | DOCUMENTED_ONLY | NOT_MET | site settings domain/API/model در baseline وجود ندارد؛ config/ زیرساخت است و جایگزین site settings نیست | تنظیم محتوایی سایت از جمله لوگو/اطلاعات تماس/فوتر؛ secret سرور در API ممنوع؛ cache invalidation | تستی یافت نشد | NOT_RUN | Phase 16 |
| Article Daily Views | DOCUMENTED_ONLY | NOT_MET | جدول/route/job/event آمار article در baseline نیست | فقط بازدید روزانه مقاله، آمار تجمیعی مدیریتی؛ بدون unique visitor، IP خام یا tracking | تستی یافت نشد | NOT_RUN | Phase 16؛ وابسته به Articles Phase 12 |
| Homepage API | PARTIAL | PARTIAL | featured city fields، is_hunt hotel و list/detail API در City/Hotel | endpoint تجمیعی banners/stories/cities/hotels/articles/landings/FAQ/SEO و انتخاب دستی article/landing ندارد | GeographyHotelMasterDataApiTest؛ HotelApiTest برای اجزای فعلی | NOT_RUN | Phase 17؛ وابسته به 08 و 10–16 |
| Search and Autocomplete | PARTIAL | PARTIAL | PublicHotelIndexRequest؛ PublicCityIndexRequest؛ q روی فهرست‌ها؛ searchهای محلی | Autocomplete محدود به نام هتل و شهر و API ترکیبی ندارد؛ search global هم در scope نیست | HotelApiTest؛ GeographyApiTest | NOT_RUN | Phase 17؛ وابسته به ماژول‌های موجود |
| Sitemap and Robots | PARTIAL | PARTIAL | public/robots.txt scaffold ایستا | Sitemap خودکار و lastmod/حذف noindex یا unpublished ندارد؛ robots باید دامنه و sitemap تولیدی را معرفی کند | تست مرتبط یافت نشد | NOT_RUN | Phase 18؛ وابسته به 14، 16 و 17 |
| Swagger and OpenAPI | IMPLEMENTED | PARTIAL | app/OpenApi/؛ config/l5-swagger.php؛ Attributeهای route؛ 98 صفحه route docs؛ 145 operation ایستا | 26 صفحهٔ route نمونه JSON دارند؛ generation و serializer/runtime و تمام نمونه‌ها تأیید نشده؛ دسترسی Production نیاز به کنترل دارد | SwaggerDocumentationTest تعریف شده؛ در baseline audit اجرا نشد | NOT_RUN | Phase 06.2 برای دسترسی/ابزار؛ Phase 19 برای validation نهایی |
| Test Infrastructure | IMPLEMENTED | PARTIAL | phpunit.xml؛ tests/TestCase.php؛ CreatesProjectTestSchema.php؛ 19 test PHP files | 75 متد تعریف‌شده پوشش کامل نیازهای جدید/MySQL را ندارند؛ schema دستی SQLite از Migrationهای MySQL فاصله می‌گیرد؛ هیچ تستی در audit اجرا نشد | 74 Feature + 1 Unit تعریف شده؛ Passed/Failed/Skipped/Assertions در audit UNKNOWN | NOT_RUN | Phase 06.2 برای بررسی ایزولاسیون؛ Phase 19 برای اجرای مجاز |
| Production Security and Queue | PARTIAL | PARTIAL | config/queue.php default sync و database connection؛ failed_jobs migration؛ config/sanctum.php؛ route middleware | جدول jobs در 18 Migration نیست؛ Queue runtime database فعال نیست؛ Token 30روزه، password change/revoke، Production hardening ناقص | تست Auth/Exception/Swagger/Upload تعریف شده؛ بدون اجرای baseline | UNKNOWN | Phase 06.2؛ Phase 19 readiness |
| CORS and Deployment Configuration | PARTIAL | PARTIAL | config/cors.php؛ config/l5-swagger.php؛ config/app.php | سورس CORS برای api/* به همه origin/method/header اجازه می‌دهد؛ whitelist Production، TLS، proxy، env مؤثر UNKNOWN؛ Swagger opt-in production به‌تنهایی الزام admin ندارد | تست config/runtime deployment یافت نشد | UNKNOWN | Phase 06.2 |
| API Error Handling and Pagination | IMPLEMENTED | COMPLETE | app/Exceptions/Handler.php؛ app/Http/Middleware/Authenticate.php؛ app/Http/Controllers/Api/V1/ApiBaseController.php؛ tests/Feature/ApiExceptionResponseTest.php | تست‌ها در baseline اجرا نشده‌اند؛ به جز تطبیق ایستای گزارش‌شده، runtime نتیجه UNKNOWN | ApiExceptionResponseTest تعریف شده | NOT_RUN | regression در Phase 19 |
| Health Endpoint | IMPLEMENTED | COMPLETE | routes/api/v1.php GET /health؛ پاسخ status ساده | readiness دیتابیس را نمی‌سنجد؛ نیاز فعلی Health ساده است | ApiExceptionResponseTest شامل endpoint/خطا؛ تست اختصاصی سلامت ندارد | NOT_RUN | Phase 19 فقط در صورت نیاز نهایی |
| Media Library and Upload Security | IMPLEMENTED | PARTIAL | media migration؛ Media Library؛ ValidMediaUpload.php؛ AdminGalleryUploadRequest.php | آزمون و decode کامل ویدیو و آزمون روی storage/HTTP واقعی انجام نشد؛ هیچ محدودیت تصویر/ویدیو گالری مصوب تغییر نمی‌کند | HotelGalleryUploadSecurityTest تعریف شده | NOT_RUN | Phase 06.2 و Phase 19 |

## تفسیر ماتریس و وابستگی فازها

- Phase 06 و Phase 06.1 بخشی از کد جغرافیا، نوع هتل، داده پایه هتل و Swagger را در Commit مبنا دارند؛ این موارد NOT_IMPLEMENTED نیستند. UNKNOWN بودن اعمال Migration یا اجرای runtime فقط وضعیت عملیاتی است.
- Phase 07 اتاق/Meal Plan را به نیاز نهایی نزدیک می‌کند و به بررسی داده‌های قبلی و زیرساخت Phase 06.2 وابسته است. حذف امکانات اتاق بدون بررسی داده/مجوز schema انجام نمی‌شود.
- Phase 08 به ساختار اتاق و Meal Plan Phase 07 وابسته است. قیمت پایه، نرخ روزانه، تقویم، child age و extra/child display price همه کد جدیدند.
- Phase 09 نظر هتل را تکمیل می‌کند؛ Phase 12 نظر مقاله را با همان قواعد مشترک اضافه می‌کند.
- Phase 10 پیش از اتصال FAQ به هتل/مقاله/لندینگ/شهر/استان انجام می‌شود؛ Phase 11 landingها، Phase 12 articleها و Phase 13 attractions.
- Phase 14 بعد از ایجاد انواع محتوایی Phase 11–13، SEO و redirects را می‌سازد. Phase 15 بنر/استوری، Phase 16 تنظیمات/تماس/آمار، Phase 17 homepage/autocomplete، Phase 18 sitemap/robots است.
- Phase 19 تست نهایی و production readiness پس از پیاده‌سازی همه فازهاست. ترتیب roadmap به معنی شروع آن‌ها در این مرحله نیست.

## یافته‌های قطعی و ریسک‌های ثبت‌شده

| نوع | مورد | شواهد مبنا و اثر |
|---|---|---|
| قطعی امنیتی | Seeder مدیر دارای credential ثابت است | database/seeders/AdminUserSeeder.php:24؛ مقدار محرمانه در این سند تکرار نمی‌شود؛ اجرای Seeder و اثر عملی در محیط واقعی UNKNOWN |
| قطعی امنیتی | Token مدیریتی expiry سراسری ندارد | config/sanctum.php مقدار expiration=null و AuthController توکن عادی صادر می‌کند؛ هدف مالک ۳۰ روز است |
| قطعی نقص اعتبارسنجی | street_id هنگام تغییر شهر | app/Http/Requests/HotelRequest.php با ورودی street_id=null ممکن است پاک‌کردن صریح خیابان را رد کند |
| احتمالی، یکپارچگی | عملیات چندمرحله‌ای Hotel | app/Http/Controllers/Api/V1/Admin/HotelController.php؛ ذخیره Hotel و همگام‌سازی amenities چند عملیات‌اند و در شکست می‌توانند partial state بگذارند؛ اجرای شکست بررسی نشده |
| قطعی ناسازگاری محدوده | امکانات اتاق در سورس وجود دارد | amenity_room، routeهای attach/detach و sync در RoomRequest موجودند ولی تصمیم هدف حذف امکانات اتاق است |
| قطعی طراحی/مالکیت | دسته گالری global در route hotel-scoped | GalleryCategory migration ستون hotel_id ندارد؛ controller روی GalleryCategory::query() کار می‌کند؛ عملیات یک هتل می‌تواند روی دسته مشترک اثر بگذارد |
| قطعی زیرساخت | Queue پیش‌فرض sync است و jobs migration نیست | config/queue.php و فهرست ۱۸ Migration؛ اجرای database queue مستند نشده |
| قطعی محدودیت آزمون | تست‌های SQLite schema دستی دارند | phpunit.xml و Tests/Concerns/CreatesProjectTestSchema.php؛ اعتبار Migration/DDL واقعی MySQL اثبات نمی‌شود |
| احتمالی رسانه | بررسی ساختار ویدیو جای decode کامل codec نیست | app/Rules/ValidMediaUpload.php؛ تست runtime و فایل واقعی در ممیزی baseline اجرا نشد |
| معماری | Controllerها عموماً مستقیم Eloquent دارند | REFERENCE-STYLE.md همین الگوی موجود را ثبت می‌کند؛ Repository پایه در مسیر اصلی استفاده نشده و Service دامنه‌ای جز UserSessionService گزارش نشده است |

## اختلاف شمارش و منبع عددها

- درخت Commit مبنا دقیقاً 408 فایل blob دارد. از آن 18 migration، 14 Model، 28 فایل Request، 27 Resource، 19 فایل PHP تست و 98 route documentation page شمرده شد.
- CURRENT-PROJECT-AUDIT.md تعداد Form Requestها را 29 نوشته است. فهرست فایل‌های درخت Commit مبنا 28 مورد را نشان می‌دهد؛ در این گزارش هر دو مقدار و منبع اختلاف حفظ شده‌اند.
- شمار تست از نام‌گذاری متدهای test در سورس و تفکیک گزارش ممیزی 74 Feature + یک Unit است. گزارش IMPLEMENTATION-STATUS قبلی نتیجه اجرای 63 تست را نقل می‌کند؛ آن نتیجه متعلق به اجرای تاریخی دیگری است و جایگزین 75 تست تعریف‌شده یا نتیجه اجرای این ممیزی نیست.
- 98 نام route با 145 جفت method/path در OpenAPI یکی نیستند؛ HEAD و چند verb برای یک route دلیل مقایسه متفاوت است. هیچ‌کدام تعداد تست یا نتیجه runtime نیستند.

## Historical Reports and Historical Phase Notes

**آرشیو نسخهٔ پیشین IMPLEMENTATION-STATUS.md:** متن کامل زیر برای حفظ تاریخچه بدون حذف نگهداری شده است. تمام برچسب‌ها، آمار اجرا (از جمله PHP 8.4.22 و 63 تست)، وضعیت‌های PARTIAL/COMPLETE، اقدامات roadmap و ادعاهای runtime در این بخش فقط گزارش‌های تاریخی همان مرحله‌اند. اگر با Snapshot مبنا، نیازمندی‌های نهایی یا جدول بالا تعارض دارند، Snapshot و ماتریس جاری مبنا هستند؛ نتایج قدیمی به این Commit تعمیم داده نمی‌شوند.

# وضعیت پیاده‌سازی فعلی

## Phase 07-F1 — بازبینی حذف (PARTIAL / UNVERIFIED)

کنترل حذف مدل برای رسانهٔ مالک مستقل، route حذف صریح، بررسی وابستگی pivot و cleanup قفل‌دار batch اضافه شده‌اند؛ تست‌ها و رفتار MySQL/Storage اجرا نشده‌اند. حفاظت SQL مستقیم، مستندات همهٔ مسیرهای تغییرکرده و سناریوهای تست باقی مانده‌اند؛ برای وضعیت دقیق به `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` مراجعه شود.

## Phase 07-F1 — یکپارچه‌سازی API (ناقص)

خواندن جزئیات عمومی و گالری مدیریتی، بارگذاری جدید و تغییر و حذف ارتباط به جدول واسط متصل شده‌اند و دو مسیر اتصال/ویرایش ارتباط اضافه شده‌اند. **PARTIAL / UNVERIFIED:** حذف صریح رسانهٔ بلااستفاده، حفاظت سراسری حذف مستقیم، مستندات Swagger و تست‌های یکپارچهٔ جدید هنوز کامل نیستند؛ اجرای migration و استفادهٔ عملیاتی توصیه نمی‌شود. گزارش در `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` است.

## Phase 07-F1 — تکمیل مالک مستقل (ناقص)

**PARTIAL / UNVERIFIED:** مدل `SharedMediaOwner`، migration انتقال مالکیت و اتصال داخلی با قفل اضافه شده‌اند. APIهای گالری همچنان از مالک هتل می‌خوانند؛ بنابراین migration مالک مستقل تا تکمیل یکپارچه‌سازی API نباید اجرا شود. حذف مستقیم رسانه و حفاظت حذف هتل تکمیل نشده‌اند. جزئیات و چک‌لیست در `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` است.

## Phase 07-F1 — مالکیت رسانه

**PARTIAL / UNVERIFIED:** سرویس داخلی برای ویرایش و جداسازی ارتباط واسط با transaction و قفل رکورد رسانه اضافه شده و دو تست نوشته شده‌اند. سرویس هنوز به routeها وصل نیست. مالک مستقل، انتقال مالکیت رسانه‌های قدیمی، اتصال امن و حذف صریح رسانهٔ بلااستفاده هنوز پیاده‌سازی نشده‌اند؛ مسیر حذف قبلی همچنان Media Library و فایل را حذف می‌کند. این مرحله آمادهٔ استفاده نیست؛ جزئیات در `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` است.

## Phase 07-E — ارتباط هتل و جاذبه

مسیرهای مدیریتی فهرست، اتصال، ویرایش و جداسازی و خروجی عمومی با روابط Eloquent، Form Request و Resource به سورس اضافه شده‌اند. مستندات مستقل و Attributes Swagger و تست‌های Feature و Unit نوشته شده‌اند. **وضعیت runtime و migration: UNVERIFIED**؛ هیچ تست، PHP یا migration اجرا نشده است. گزارش جزئی در `PHASE-07E-HOTEL-ATTRACTION-RELATIONSHIPS.md` است.

## Phase 07-D — مدیریت جاذبه

CRUD مدیریتی نوع جاذبه و جاذبه، فیلترها، Resourceها و Form Requestها در سورس اضافه شده‌اند؛ تست Feature نوشته شده اما اجرا نشده و Migrationهای Phase 07-B نیز اجرا نشده‌اند. Attributes OpenAPI برای ۱۶ عملیات این بخش اضافه شده‌اند؛ تولید JSON و انطباق runtime همچنان **UNVERIFIED** است. Routeهای مستقل Markdown در `docs/routes/` ایجاد شده‌اند.

## Phase 07 — تکمیل گالری هتل، جاذبه‌ها و هستهٔ هتل (بازبینی جاری)

| قابلیت | وضعیت | سورس/Route | اقدام/محدودیت |
|---|---|---|---|
| بارگذاری قبلی گالری هتل | COMPLETE | `HotelGalleryController`, `AdminGalleryUploadRequest`, `ValidMediaUpload`; `POST /api/v1/admin/hotels/{hotel}/gallery/media` | قرارداد ورودی تکی `file` حفظ شده است. |
| بارگذاری دسته‌ای تصویر | PARTIAL — پیاده‌سازی سورس انجام شد، runtime تأییدنشده | همان route با `files[]`؛ تست در `HotelGalleryUploadSecurityTest` | قبل از ذخیره همهٔ فایل‌های batch اعتبارسنجی می‌شوند؛ اجرای تست مجاز/انجام نشده است. ویدیو فقط در ورودی سازگار قبلی `file` پذیرفته می‌شود. |
| تغییر دستهٔ رسانه | PARTIAL — پیاده‌سازی سورس انجام شد، runtime تأییدنشده | `PATCH /api/v1/admin/hotels/{hotel}/gallery/media/{media}/category` | دستهٔ موجود یا `null`؛ رسانه باید متعلق به همان هتل باشد. route doc و OpenAPI attribute افزوده شده‌اند؛ تست نوشته و اجرا نشده است. |
| فعال/غیرفعال‌کردن رسانه و دسته‌بندی گالری | NOT_IMPLEMENTED | `media` و `gallery_categories` فعلاً ستون `is_active` ندارند | نیازمند migration؛ در این مرحله ساخته نشده است. |
| گروه‌بندی عمومی گالری بر اساس دسته و خروجی بدون‌دسته | PARTIAL | `HotelController@show`, `HotelResource`, `GalleryMediaResource` | خروجی فعلی flat است و فعال‌بودن رسانه/دسته را نمی‌تواند فیلتر کند؛ پس از تثبیت schema با Resource گروهی تکمیل شود. |
| اتصال Media Library موجود به چند هتل و جداسازی بدون حذف asset | NOT_IMPLEMENTED | جدول `media` رابطهٔ morph تک‌مالکیِ non-null دارد؛ حذف فعلی MediaLibrary فایل و رکورد را حذف می‌کند | باید association table روی همان Media Library طراحی شود و داده‌های فعلی backfill شوند؛ هیچ سیستم فایل/مدیای موازی ایجاد نشده است. |
| جاذبه‌ها و اتصال به هتل | NOT_IMPLEMENTED | Model، migration، route، request، resource و تست موجود نیست | منتظر تثبیت طرح migration و تصمیم واحد فاصله است. تصویر شاخص می‌تواند از Media Library موجود استفاده کند. |
| نوع‌های استاندارد و سفارشی قوانین هتل | PARTIAL | `HotelPolicy`/`hotel_policies` فعلی فقط `title`, `body`, `sort_order` دارند | CRUD و ترتیب فعلی کار می‌کند، اما نوع ساختاریافته برای سیاست‌های استاندارد در schema وجود ندارد؛ طرح migration پیش از پیاده‌سازی لازم است. |
| امکانات فعال و گروه‌بندی در جزئیات عمومی هتل | PARTIAL | `Amenity`, `AmenityCategory`, `HotelResource`; CRUD و pivots موجود | ستون فعال‌بودن در جدول امکانات و دسته‌ها وجود ندارد؛ API عمومی فعلی flat است. نیازمند migration و Resource گروهی است. |
| انتشار هتل و eager loading جزئیات | PARTIAL | `HotelController@show` فقط هتل فعال/منتشرشده را نشان می‌دهد و رابطه‌های فعلی را eager-load می‌کند | رفتار اصلی حفظ شده؛ eager load هدفمندِ فعال/دارای رسانه تا اضافه‌شدن statusهای schema قابل انجام نیست. |
| Cache هدفمند جزئیات هتل | OUT_OF_SCOPE فعلی | در سورس استفاده‌ای از cache برای جزئیات هتل پیدا نشد؛ تست از driver آرایه‌ای استفاده می‌کند | طبق تصمیم قبلی به Phase 16 موکول است؛ Cache tags یا flush سراسری اضافه نشد. |

تست‌های جدید: بارگذاری چندتصویری معتبر، رد اتمیک batch نامعتبر، و تغییر دستهٔ رسانه نوشته شده‌اند اما اجرا نشده‌اند. هیچ PHP، Composer، Artisan، تست یا Migration اجرا نشده است. گزارش جزئی و طرح پیشنهادی schema در `PHASE-07-HOTEL-GALLERY-ATTRACTIONS.md` است.

## Phase 06.1 — Swagger & OpenAPI

| قابلیت | وضعیت | پیاده‌سازی/فایل | بررسی و اقدام باقی‌مانده |
|---|---|---|---|
| وابستگی Swagger | COMPLETE (manifest/lock/vendor) | `composer.json`, `composer.lock`, `vendor/darkaonline/l5-swagger` | نصب‌شده: L5-Swagger 12.0.1، swagger-php 7.11.0، Laravel 13.45.0؛ PHP constraint `^8.3` و Laravel `^13.0` حفظ شده‌اند. |
| Swagger UI و JSON | PARTIAL | `config/l5-swagger.php`, middleware `SwaggerDocumentationAccess` | نشانی‌ها `/api/documentation` و `/docs`; تولید JSON و دسترسی HTTP هنوز در runtime تست نشده‌اند. |
| OpenAPI route coverage | PARTIAL — تطبیق ایستا انجام شد | `app/OpenApi/ApiDocumentation.php`, `tests/Feature/SwaggerDocumentationTest.php` | ۹۸ نام route و ۱۴۵ عملیات موجود در Attributes شمرده شد؛ تست، برابری دوطرفهٔ method/path با Laravel Route Collection را بررسی می‌کند اما در Codex اجرا نشده، پس نتیجهٔ زنده UNVERIFIED است. |
| Request schemas | PARTIAL — mapping سورس تکمیل شد | `app/OpenApi/ApiRequestSchemas.php`, `app/OpenApi/ApiDocumentation.php` | schemaهای create/update با فیلدهای Request، required/nullable و route-injected ID جدا شده‌اند؛ Query و multipart نیز بر مبنای Requestها بررسی شده‌اند. تولید نهایی و صحت serializer نسخهٔ swagger-php در runtime تأیید نشده است. `StoreHotelReviewRequest` عمداً مستند نشده چون route عمومی ثبت نظر هنوز وجود ندارد. |
| Resource/response schemas | PARTIAL — mapping سورس تکمیل شد | `app/OpenApi/ApiResourceSchemas.php`, `app/OpenApi/ApiResponseSchemas.php`, `app/OpenApi/ApiPaginationSchemas.php` | پاسخ‌های موفق به Resource/envelope متناظر، شامل paginator، array، empty، health و login متصل شدند؛ required scalarها و روابط شرطی `whenLoaded` جدا هستند. فقط ۲۶ صفحه از routeها نمونهٔ JSON دارند؛ هم‌خوانی نمونه‌ها و serializer runtime تأیید نشده است. |
| Auth و تفکیک دسترسی | PARTIAL | Security Scheme `sanctumBearer`; middleware routeها | تعریف HTTP Bearer است و JWT نیست؛ عملیات عمومی بدون Security و مدیریت با Bearer مستند شده‌اند. Middleware تولید بر اساس env پیاده شده، اما تست اجرا نشده است. |
| تست Swagger | NOT_RUN | `tests/Feature/SwaggerDocumentationTest.php` | تست‌های UI، JSON 3.1، مقایسهٔ دوطرفهٔ Route Collection، Security، schemaهای ورودی/خروجی، pagination، multipart و عدم افشای secrets تکمیل شده‌اند؛ هیچ‌کدام در این محیط اجرا نشده‌اند. |

نسخه‌های lock‌شده از فایل dependency بررسی شده‌اند؛ هیچ دستور PHP، Composer، Artisan یا تست در این Phase اجرا نشده است. Migration یا دیتابیس تغییر نکرده‌اند. فایل JSON تولیدشده پیشین ممکن است قدیمی باشد و باید مجدداً ساخته شود. گزارش جزئی در `PHASE-06.1-SWAGGER-IMPLEMENTATION.md` است.

## به‌روزرسانی اجرایی Phase 06

این بخش وضعیت جاری سورس را ثبت می‌کند و اظهارات قدیمی‌تر همین گزارش دربارهٔ استان، نوع هتل، فیلدهای جدید هتل، تصاویر شاخص، ویدیوی معرفی، خروجی عمومی و نبود تست‌های این موارد را جایگزین می‌کند.

| قابلیت | وضعیت سورس | فایل/Route | Model/Service | تست و مستندات | نقص/اقدام |
|---|---|---|---|---|---|
| استان‌ها و ارتباط شهر | PARTIAL | Model/Request/Resource/Controller و migrationهای افزایشی؛ `GET /provinces`, `GET /provinces/{slug}/cities`, Admin CRUD | `Province`؛ Service جداگانه ندارد | Feature test و route docs مستقل اضافه شده | migration اجرا نشده؛ نگاشت شهرهای موجود نیازمند فایل مصوب مالک است؛ province_id قدیمی nullable می‌ماند. |
| شهر و Featured | PARTIAL | CRUD موجود گسترش یافته؛ جزئیات عمومی، دو فیلتر Featured و upload/delete تصویر شاخص | `City`، رابطهٔ استان و Spatie Media | تست Featured و detail؛ route docs به‌روز | migration اجرا نشده؛ شهرهای قدیمی هنوز قابل اتصال به استان نیستند تا نگاشت تأیید شود. |
| انواع هتل | PARTIAL | Public list و Admin CRUD در `/hotel-types` | `HotelType`; Service جدا ندارد | تست حذف/غیرفعال‌سازی و نمایش؛ Markdown مستقل | نیازمند داده‌گذاری پس از دریافت فهرست مجاز مالک؛ migration اجرا نشده. |
| مشخصات پایهٔ هتل | PARTIAL | Admin Hotel CRUD و Public List/Detail | `Hotel` و `HotelRequest` | تست اعتبارسنجی/نمایش؛ Resourceهای عمومی و مدیریتی جدا | ستون‌های افزایشی هنوز روی DB اعمال نشده‌اند؛ نوع هتل موجود برای دادهٔ قبلی خالی است تا mapping مصوب برسد. |
| تصویر شاخص و ویدیوی معرفی | PARTIAL | ۸ route امن تحت Admin؛ collections تک‌فایلی `featured_image` و `intro_video` | مدل‌های Province/City/Hotel از Media Library | route docs مستقل؛ از `ValidMediaUpload` Phase 01 استفاده می‌شود | فایل واقعی ویدیو در تست‌ها همچنان skipped به علت نبود ffmpeg و OGG audio fixture. MySQL و Storage production تأیید نشده. |
| فهرست عمومی هتل | PARTIAL | `GET /api/v1/hotels`, `GET /api/v1/hotels/{slug}` | Eloquent eager loading و Laravel Resources | تست‌های فعلی و نمونه‌ها در API.md | sort/filter جدید در سورس هست؛ تا اجرای migrationهای جدید روی DB فعال نمی‌شود. قیمت تقویمی هنوز نیست. |

Migrationهای تازه `2026_12_02_000001` تا `000004` افزایشی‌اند؛ هیچ Migrationی اجرا نشده است. دیتابیس MySQL اصلی/آزمایشی دست‌نخورده است. سازگاری migrationها با MySQL واقعی و PHP هدف 8.3 همچنان UNVERIFIED است؛ تست SQLite حافظه‌ای فقط رفتار کد و schema دستی harness را بررسی می‌کند.

سورس Phase 06، مسیرهای عمومی و مدیریتی را در مجموع به ۹۸ route `/api/v1` می‌رساند. ۲۲ صفحهٔ route مستقل برای endpointهای تازه افزوده شده و صفحات شهر/هتل که قراردادشان عوض شده به‌روز شده‌اند. وضعیت جدید Swagger/OpenAPI در بخش Phase 06.1 ثبت شده است؛ Postman ایجاد نشده است.

## خلاصهٔ ممیزی

مخزن بررسی‌شده `basicStructure` است. در پوشهٔ کاری تغییرات commit‌نشده و فایل‌های جدید زیادی از مراحل قبلی وجود دارد؛ این ممیزی وضعیت فعلی working tree را توصیف می‌کند و آن را با baseline پاک مقایسه نمی‌کند. هیچ‌یک از تغییرات موجود در این مرحله بازنویسی نشده‌اند.

- PHP اجرایی: `8.4.22`
- نسخهٔ نصب‌شدهٔ Laravel: `13.44.1` (قید Composer: `^13.0`)
- نسخهٔ هدف پروژه PHP `8.3` است؛ Composer روی `8.3.0` حل می‌کند و `composer.lock` با این هدف بازسازی شده است. `composer prohibits php 8.3.0 --locked --tree` هیچ blockerی نیافت و Audit موفق بود؛ اجرای واقعی با PHP 8.3 هنوز **UNVERIFIED** است، چون runtime در این محیط موجود نیست.
- `ext-gd` به نیازمندی‌های PHP پروژه افزوده شده است؛ اعتبارسنجی محتوای تصاویر Phase 01 به GD نیاز دارد.
- نسخه‌های مرتبط نصب‌شده: Sanctum `4.5.0`، Spatie Permission `8.5.1`، Media Library `11.23.14`
- تنظیمات پیش‌فرض مشاهده‌شده: Cache=`file` و Storage=`local`; Queue در سورس اتصال `database` دارد اما default=`sync` است. این با معماری مصوب Database Queue کاملاً منطبق نیست.
- MySQL فناوری هدف است؛ `.env` محلی وجود ندارد. وضعیت اتصال، اعمال migrationها و schema واقعی پایگاه داده از این ممیزی قابل تأیید نیست.
- `00-audit-existing.md` و فایل راهنمای ریشهٔ `AGENTS.md` در پروژه پیدا نشدند. `README.md` متن پیش‌فرض Laravel است؛ `docs/API.md` مستند پروژه‌ای موجود است.
- Phase 03 تست‌ها را فقط روی SQLite حافظه‌ای و schema آزمایشی ساخته‌شده در حافظه اجرا کرد؛ migrationها و دیتابیس MySQL دست‌نخورده ماندند. جزئیات در `PHASE-03-TESTING-ENVIRONMENT.md` است.

## معماری و اجزای موجود

### API عمومی

پیشوند نسخه `/api/v1` است. routeهای عمومی آماده:

| مسیر | وضعیت و رفتار |
|---|---|
| `GET /health` | پاسخ سلامت ساده |
| `GET /cities` | فهرست صفحه‌بندی‌شده و جست‌وجوی نام شهر |
| `GET /cities/{city:slug}/streets` | خیابان‌های همان شهر با جست‌وجوی محلی |
| `GET /amenity-categories` | فهرست دسته‌بندی امکانات با جست‌وجوی نام |
| `GET /amenities` | امکانات با جست‌وجوی نام و فیلتر دسته |
| `GET /hotels` | هتل فعال و منتشرشده؛ جست‌وجو در نام/توضیح، شهر، `is_hunt` و نام دقیق پلن وعده |
| `GET /hotels/{hotel:slug}` | جزئیات عمومی، شامل شهر/خیابان، امکانات، اتاق‌ها و ظرفیت، پلن‌ها، رسانه، قوانین و امتیاز تأییدشده‌ها |
| `GET /hotels/{hotel:slug}/reviews` | فقط نظرهای تأییدشدهٔ هتل منتشرشده |

فهرست‌ها با `page` و `per_page` صفحه‌بندی می‌شوند. جست‌وجوی هر endpoint عمومی در همان نوع داده محدود است. فیلتر شهر، `is_hunt` و وعده پشتیبانی می‌شوند. فیلتر خیابان/منطقه/تخت طبق تصمیم قطعی لازم نیست؛ نوع/ستاره و قیمت تقویمی هنوز در schema/API نیستند.

### API مدیریت

route:list فعلی، ۸۶ route مدیریتی زیر `/api/v1/admin` و ۱۲ route عمومی/سلامت زیر `/api/v1` (جمعاً ۹۸) نشان می‌دهد. Login فقط `throttle:5,1` دارد؛ ۸۵ route مدیریتی دیگر با `auth:sanctum` و نقش `admin` محافظت شده‌اند. برای تمام ۹۸ route صفحهٔ مستقل Markdown در `docs/routes/` وجود دارد.

- ورود، خروج و کاربر جاری مدیر؛ ورود با throttle.
- CRUD شهر، خیابان، دسته‌بندی امکانات و امکان.
- فهرست، جزئیات، ایجاد و ویرایش هتل؛ تغییر `is_hunt`، `is_active` و `is_published` فقط در Resource/Request مدیریتی.
- CRUD اتاق، ظرفیت پایه/اضافه، پلن وعده و قوانین؛ اتصال و جداسازی امکانات هتل و اتاق.
- CRUD دسته‌بندی گالری، فهرست/بارگذاری/ترتیب/حذف رسانهٔ هتل.
- فهرست صفحه‌بندی‌شدهٔ نظرها، تغییر تأیید و پاسخ مدیر.
- route عمومی ثبت نظر فعلاً وجود ندارد؛ ثبت نظر بدون عضویت الزام قطعی است و باید در مرحلهٔ نظرات اضافه شود.

گروه‌های route پایه از `Route::apiResource` استفاده می‌کنند؛ routeهای وابسته به هتل صریح نوشته شده‌اند. کنترلرهای فرزند اتاق/پلن/قانون/نظر/رسانه عموماً رکورد را از رابطهٔ والد محدود می‌کنند.

### کنترلر، Service، Model، Resource و Request

- کنترلرهای عمومی و مدیریتی مستقیم queryهای Eloquent را اجرا می‌کنند؛ Service دامنه‌ای فعالی در `app/Services` وجود ندارد.
- Repository عمومی وجود دارد، اما در کنترلرهای فعلی مصرف نشده و Provider آن binding فعال مشخصی ندارد.
- مدل‌های دامنهٔ موجود: `City`, `Street`, `AmenityCategory`, `Amenity`, `Hotel`, `Room`, `RoomMealPlan`, `GalleryCategory`, `GalleryMedia`, `HotelPolicy`, `HotelReview`, و `User`.
- رابطه‌های اصلی مطابق کلیدهای خارجی migration تعریف شده‌اند. `Hotel::average_rating` از رابطهٔ نظرهای تأییدشده میانگین می‌گیرد؛ API نیز aggregate را فقط از همان رابطه بارگذاری می‌کند.
- Form Requestها برای اعتبارسنجی ورودی موجودند. `authorize()` غالباً true است، پس کنترل دسترسی به route middleware وابسته است.
- Resourceهای عمومی از مدیریتی جدا شده‌اند، به‌ویژه هتل و نظر. Resource عمومی هتل وضعیت انتشار را افشا نمی‌کند.
- مدیریت رسانه از Media Library و disk عمومی استفاده می‌کند؛ پس از اصلاح این مرحله، Form Request نوع واقعی محتوا/ساختار، تطبیق پسوند و سقف JPG/JPEG/PNG/WebP تا ۴ MiB و MP4/WebM/OGG ویدیویی تا ۲۰ MiB را بررسی می‌کند.
- معماری مصوب Service Layer است، اما سرویس‌های دامنه ساخته نشده‌اند و کنترلرهای موجود مستقیم Eloquent را اجرا می‌کنند؛ برای قابلیت‌های بعدی باید Service Layer پیاده شود. Cache پیش‌فرض File و disk پیش‌فرض Local مطابق مصوبه‌اند؛ Database Queue فقط connection تعریف‌شده دارد و فعال پیش‌فرض نیست.

## ساختار schema قابل استنباط از migrationها

این موارد تعریف‌شده در سورس migration هستند، نه تأیید وضعیت DB اجراشده:

| جدول‌ها | داده و روابط مهم |
|---|---|
| `cities`, `streets` | خیابان متعلق به شهر؛ یکتایی نام خیابان در شهر و قید مرکب برای جلوگیری از نسبت‌دادن خیابان شهر دیگر به هتل |
| `amenity_categories`, `amenities` | امکان متعلق به دسته؛ دسته در صورت استفاده قابل حذف نیست |
| `hotels` | شهر اجباری، خیابان اختیاری، نام/slug/توضیح و `is_hunt`; migration جداگانه `is_active` و `is_published` را اضافه می‌کند |
| `rooms`, `room_meal_plans` | اتاق متعلق به هتل با ظرفیت پایه و اضافه؛ پلن وعده متعلق به اتاق و یکتا بر اساس نام در همان اتاق |
| `amenity_hotel`, `amenity_room` | pivotهای چندبه‌چند با کلید مرکب و حذف آبشاری |
| `gallery_categories`, `media` | دسته‌بندی سراسری با slug یکتا؛ `media` جدول polymorphic پروژه است و FK دسته nullable دارد |
| `hotel_policies` | قانون هتل با `sort_order` |
| `hotel_reviews` | هتل، نویسنده، rating عددی، متن، boolean تأیید، پاسخ و زمان پاسخ؛ وضعیت نظر فقط دودویی است |
| `users`, `personal_access_tokens`, جداول Spatie | حساب‌های کاربر و توکن Sanctum؛ نقش/مجوز و pivotهای نقش/permission |

جدول قیمت تقویمی، رزرو، پرداخت، حساب مهمان یا جداول مقاله/جاذبه/لندینگ/بنر وجود ندارد. migrationها index و FKهای اصلی را تعریف می‌کنند. بازهٔ rating در Form Request محدود به ۱ تا ۵ می‌شود، اما migration فقط unsigned tiny integer دارد و constraint پایگاه داده برای حداکثر ۵ تعریف نکرده است.

## احراز هویت و مجوزهای موجود

- Sanctum برای personal access token استفاده می‌شود؛ ورود مدیر ایمیل/گذرواژه می‌گیرد، Bearer token می‌دهد و خروج فقط توکن جاری را حذف می‌کند.
- `config/sanctum.php` مقدار expiration را `null` دارد؛ توکن‌ها زمان انقضای سراسری تنظیم‌شده ندارند.
- `User` شامل `HasApiTokens` و `HasRoles` است. Spatie جداول نقش و مجوز را دارد، اما دسترسی routeها فعلاً تنها `role:admin` است؛ permissionهای ریزدانه در routeها/کنترلرها استفاده نمی‌شوند.
- فرمان `admin:create` ساخت نخستین مدیر را تعاملی و با ورودی مخفی گذرواژه انجام می‌دهد؛ نقش `admin` را با guard `web` می‌سازد.
- ثبت‌نام عمومی مدیر/مهمان وجود ندارد.

## ماتریس تطبیق نیازمندی‌ها با سورس

مبنای ماتریس، نیازهایی است که در گفت‌وگوی حاضر و تصمیم‌های اصلاحی اخیر ثبت شده‌اند، همراه با وضعیت سورس در زمان ممیزی. فایل `00-audit-existing.md` در مخزن موجود نیست؛ این محدودیت به عنوان مبنای گزارش ثبت شده است.

وضعیت‌ها دربارهٔ پیاده‌سازی قابل مشاهده در سورس‌اند، نه موفقیت اجرا روی MySQL. Phase 03 تست‌های Feature پایه را اضافه کرد؛ Phase 04-A اعتبارسنجی update را اصلاح کرد؛ Phase 04-B Exceptionهای API را JSON و خروجی خطا را ایمن/یکپارچه کرد؛ Phase 05 مدیریت محدود کاربران و نشست‌های Sanctum را افزود. آخرین اجرای کامل روی PHP 8.4.22 و SQLite حافظه‌ای: ۶۳ تست، ۶۰ موفق، صفر ناموفق، ۳ skipped و ۸۳۰ assertion. سه تست ویدیویی Phase 01 به‌دلیل نبود fixture واقعی همچنان skipped هستند. اجرای واقعی PHP 8.3 و MySQL همچنان UNVERIFIED است؛ جزئیات در `PHASE-05-USERS-AUTH-SESSIONS.md` آمده‌اند.

| قابلیت | وضعیت | سورس مرتبط | Routeهای فعلی | Model / Service | مستندات | تست | مشکل موجود و اقدام موردنیاز |
|---|---|---|---|---|---|---|---|
| سازگاری PHP 8.3 و `composer.lock` | UNVERIFIED | `composer.json`, `composer.lock`, `PHASE-02B-PHP-COMPATIBILITY-RESULT.md` | همهٔ routeها؛ رفتار route به PHP runtime وابسته است | موضوعیت ندارد | گزارش Phase 02-B | کل suite روی PHP 8.4.22: ۱۷ موفق، ۳ skipped، ۱۳۷ assertion؛ اجرای PHP 8.3 واقعی در دسترس نبود | `config.platform.php=8.3.0` و `ext-gd=*` ثبت شد؛ lock هدفمند بازسازی شد. `composer validate --strict`, `composer audit --locked` و `composer prohibits php 8.3.0 --locked --tree` موفق‌اند و blocker سازگاری باقی نمانده است. `check-platform-reqs` روی PHP واقعی 8.4.22 موفق است و PHP 8.3 را اثبات نمی‌کند؛ اجرای واقعی و تکمیل ۳ تست ویدیویی skipped بعداً لازم است. |
| Cache/File و Local Storage | COMPLETE | `config/cache.php`, `config/filesystems.php` | همهٔ routeها؛ آپلود رسانه زیر `/admin/hotels/{hotel}/gallery/media` | موضوعیت ندارد | این گزارش و `docs/API.md` | اجرای محیط production بررسی نشد | defaultهای سورس File و Local هستند و با تصمیم مصوب سازگارند؛ رفتار env تولید هنوز UNVERIFIED است. |
| Database Queue | PARTIAL | `config/queue.php`, migrations فعلی | route مستقیم ندارد؛ برای Jobهای آینده | Jobهای دامنه مشاهده نشد؛ Service ندارد | در مستند جاری قبلاً توصیف نشده | تست queue ندارد | connection دیتابیس تعریف شده اما default `sync` است؛ جدول `jobs` در migrationهای فهرست‌شده دیده نشد. فعال‌سازی/تغییر schema فقط پس از تأیید مالک DB انجام شود. |
| Service Layer مصوب | NOT_IMPLEMENTED | کنترلرهای `app/Http/Controllers/Api/V1/**`; `app/Services` وجود ندارد | همهٔ endpointهای دامنه‌ای در Controller | Modelها موجودند؛ Service دامنه‌ای وجود ندارد. Repository پایه هست ولی APIها از آن استفاده نمی‌کنند. | `REFERENCE-STYLE.md` الگوی موجود را ثبت می‌کند؛ DECISIONS معماری مصوب را ثبت می‌کند | تست Service ندارد | توسعهٔ بعدی باید منطق کاربردی را از Controller به Service منتقل کند، بدون بازنویسی بی‌دلیل قابلیت‌های موجود. |
| اتصال و schema واقعی MySQL | UNVERIFIED | `config/database.php`, `database/migrations/*`; `.env` محلی وجود ندارد | همهٔ APIهای دیتابیس‌محور | Modelها موجودند؛ Service ندارد | `docs/API.md` روش تنظیم و اجرای migrate را دارد | اتصال یا تست DB انجام نشد | فقط schema تعریف‌شده در migration قابل بررسی است. وجود DB، نسخهٔ schema و migrationهای اعمال‌شده را در محیط مجاز بررسی کنید؛ رمز را وارد گزارش نکنید. |
| سلامت سرویس | COMPLETE | `routes/api/v1.php` | `GET /api/v1/health` | ندارد/لازم نیست | در `docs/API.md` آمده | تست اختصاصی ندارد | پاسخ سادهٔ در دسترس بودن وجود دارد؛ health وابستگی به DB را نمی‌سنجد. اگر مقصود readiness دیتابیس هم هست، آن را تصمیم جدا بدانید. |
| قرارداد پاسخ موفق و صفحه‌بندی | COMPLETE | `app/Http/Controllers/Api/V1/ApiBaseController.php`, `app/Http/Resources/*` | استفاده‌شده در routeهای عمومی/مدیریتی | موضوعیت ندارد؛ Service ندارد | `docs/API-CONVENTIONS.md`, `docs/API.md`, صفحات مستقل Route | `ApiExceptionResponseTest` ساختار Resource single/list، 201/200، حذف 200 و paginator را آزمود | پاسخ موفق و pagination موجود حفظ شده‌اند؛ همهٔ داده‌های دامنه از Resource/Resource Collection می‌آیند. |
| Exceptionها و قالب خطای API | COMPLETE | `app/Exceptions/Handler.php`, `app/Http/Middleware/Authenticate.php` | همهٔ مسیرهای `/api/*`؛ احراز هویت و خطاهای Route/Model/Validation/Permission/Throttle | موضوعیت ندارد | `docs/API-CONVENTIONS.md`, `docs/API.md`, صفحات Route | `ApiExceptionResponseTest`: 401/403/404/405/409/422/429/400/413/415/500/503، headerها و عدم افشا | JSON حتی بدون Accept؛ 422 شامل `message/errors`، خطای دیگر `message`; headerهای 405/429 حفظ می‌شوند و 5xx عمومی‌اند. QueryException بی‌دلیل 409 نمی‌شود. CORS تغییر نکرد. |
| مستند مستقل Markdown برای همهٔ routeهای موجود | COMPLETE | `docs/routes/README.md`, `docs/routes/*.md` | هر یک از ۹۸ route API یک صفحهٔ Markdown دارد | موضوعیت ندارد | صفحهٔ Route + قرارداد مشترک API | Phase 06: صفحات جدید route و تغییرات شهر/هتل تطبیق شدند | Markdown حفظ می‌شود و با OpenAPI تکمیل می‌شود؛ Migrationهای Phase 06 ساخته شده ولی اجرا نشده‌اند. |
| احراز هویت مدیر (ورود/خروج/من) | COMPLETE | `app/Http/Controllers/Api/V1/Admin/AuthController.php`, `app/Http/Requests/AdminLoginRequest.php`, `app/Models/User.php`, `app/Http/Middleware/Authenticate.php` | `POST /api/v1/admin/auth/login`, `POST .../logout`, `GET .../me` | `User`; Service ندارد | `docs/API.md`, `docs/API-CONVENTIONS.md`, route docs | `AdminAuthenticationTest`, `ApiExceptionResponseTest` | جریان Bearer token Sanctum، rate limit و خروج توکن جاری حفظ شده‌اند. تغییر گذرواژه endpoint ندارد؛ expiration سراسری `null` است و سیاست عمر توکن برای production به تصمیم مالک نیاز دارد. |
| مدیریت کاربران توسط مدیر | COMPLETE (محدودهٔ تأییدشده) | `app/Http/Controllers/Api/V1/Admin/UserController.php`, `app/Http/Requests/AdminUserIndexRequest.php`, `app/Http/Requests/AdminUserRequest.php`, `app/Http/Resources/AdminUserResource.php`, `app/Models/User.php` | `GET/POST /api/v1/admin/users`, `GET/PATCH /api/v1/admin/users/{user}`؛ role admin | User موجود؛ CRUD سبک با Eloquent مطابق الگوی کنترلر فعلی؛ Service دامنه‌ای جدید لازم نشد | چهار صفحهٔ مستقل `docs/routes/api-v1-admin-users-*.md`, `docs/API.md`, `docs/API-CONVENTIONS.md` | `AdminUserSessionManagementTest`: جست‌وجو، صفحه‌بندی، create/update، unique، hash، payload حساس و منع role/password | جست‌وجو فقط name/email؛ ایجاد کاربر عادی با گذرواژهٔ تأییدشده حداقل ۱۲ نویسه؛ ویرایش فقط نام/ایمیل. هیچ role/permission قابل انتساب نیست. حذف/غیرفعال‌سازی/تغییر رمز مدیر خارج از پیاده‌سازی و نیازمند تصمیم مالک است. |
| نشست‌های Sanctum | COMPLETE | `app/Http/Controllers/Api/V1/Admin/AuthController.php`, `app/Services/UserSessionService.php`, `app/Http/Resources/SessionResource.php`, جدول موجود `personal_access_tokens` | `GET /api/v1/admin/auth/sessions`, `DELETE /api/v1/admin/auth/sessions/{session}`, `POST /api/v1/admin/auth/logout-all`؛ گروه `auth:sanctum` + `role:admin` | Service عملیات محدود به User جاری روی PersonalAccessToken را اجرا می‌کند؛ جدول موازی ندارد | سه صفحهٔ مستقل `docs/routes/api-v1-admin-auth-*` و `docs/API.md`, `docs/API-CONVENTIONS.md` | `AdminUserSessionManagementTest`: Bearer واقعی، نشست جاری، ابطال، مالکیت و عدم نمایش نشست دیگران، خروج همه، توکن نامعتبر و منقضی | فقط نشست‌های مالک احرازشده قابل فهرست/ابطال‌اند؛ Resource token/hash را نشان نمی‌دهد. logout-all توکن جاری را هم حذف می‌کند. انقضای کلی تنظیم نشده؛ expiry صریح token رد می‌شود. فرمان Sanctum برای prune هست اما زمان‌بندی نشده. |
| bootstrap اولین مدیر | COMPLETE | `app/Console/Commands/CreateAdminCommand.php` | فرمان Artisan `admin:create`، نه HTTP | `User`, Spatie `Role`; Service ندارد | در `docs/API.md` راهنما دارد | تست فرمان ندارد | گذرواژه تعاملی و مخفی است؛ نقش با guard `web` ساخته می‌شود. اجرای هم‌زمان چند bootstrap و رویهٔ عملیاتی محیط واقعی بررسی شود. |
| نقش و مجوز مدیر | PARTIAL | `app/Http/Kernel.php`, `app/Models/User.php`, `config/permission.php`, migration Spatie | کل گروه `/api/v1/admin/*` با `auth:sanctum`, `role:admin`؛ ورود استثنای throttle دارد | `User` دارای `HasRoles`; Service ندارد | نقش `admin` در `docs/API.md` و route docs آمده | تست مجوز ندارد | ساختار موجود حفظ می‌شود. هیچ تغییر Role/Permission یا جداول مرتبط بدون تأیید مالک انجام نشود؛ permissionهای ریزدانه در routeها مصرف نمی‌شوند. |
| شهرها و خیابان‌ها، API عمومی و CRUD مدیریت | COMPLETE | `City`, `Street`; `CityController`, `StreetController`; Requests/Resources متناظر؛ migrations 000001 | عمومی: `GET /cities`, `GET /cities/{city:slug}/streets`; مدیریت: `/admin/cities`, `/admin/streets` با CRUD | Modelها و روابط موجود؛ Service ندارد | routeها و ورودی‌ها در `docs/API.md` هستند | تست دامنه ندارد | قید مرکب شهر/خیابان در schema و اعتبارسنجی وجود دارد؛ روی DB واقعی تأیید نشده است. |
| دسته‌بندی امکانات | COMPLETE | `AmenityCategory`, کنترلرهای عمومی و Admin، `AmenityCategoryRequest/Resource`; migration 000002 | `GET /amenity-categories`; مدیریت CRUD `/admin/amenity-categories` | Model/رابطه موجود؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | حذف دستهٔ دارای امکان با 409 رد می‌شود. |
| امکانات و اتصال به دسته | COMPLETE | `Amenity`, کنترلرهای عمومی و Admin، `AmenityRequest/Resource`; migration 000002 | `GET /amenities`; مدیریت CRUD `/admin/amenities` | Model/روابط موجود؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | اتصال به هتل/اتاق در ردیف جدا آمده است؛ حذف امکان از pivotها به FKها متکی است. |
| مدیریت فیلدهای پایهٔ هتل | PARTIAL | Model/Request/Resource/Controller و migration افزایشی Phase 06 | `GET/POST /admin/hotels`, `GET/PUT/PATCH /admin/hotels/{hotel}` | `Hotel`; Service دامنه‌ای جدا ندارد | docs/API.md و route docs مدیریت هتل به‌روز | `GeographyHotelMasterDataApiTest`, `HotelApiTest` | ستون‌های نوع، هویت، ساختمان، زمان، متن و ترتیب در سورس/Request/Resource هستند؛ DB migration هنوز اجرا نشده. is_hunt مصوباً هتل ویژه است. |
| انتشار عمومی هتل | COMPLETE | `HotelController`, `HotelResource`, `HotelRequest`, `Hotel` | `GET /hotels`, `GET /hotels/{slug}`, `GET /hotels/{slug}/reviews`; مدیریت وضعیت در `PUT/PATCH /admin/hotels/{hotel}` | `Hotel`; Service ندارد | در `docs/API.md` | تست انتشار ندارد | فهرست/جزئیات/نظر عمومی شرط `is_active=true AND is_published=true` دارند؛ رفتار از روی کد تأیید شد، نه تست اجرایی. |
| جست‌وجوی عنوان/متن هتل | COMPLETE | `HotelController`, `PublicHotelIndexRequest` | `GET /api/v1/hotels?q=...` | `Hotel`; Service ندارد | docs/API.md و route docs فهرست عمومی | `HotelApiTest` | جست‌وجو در name/full_name/description/short_description همان هتل انجام می‌شود. |
| فیلتر نام، شهر، نوع و هتل ویژه | PARTIAL | `HotelController`, `PublicHotelIndexRequest`, `Hotel` | `GET /api/v1/hotels?q=...&city_id=...&hotel_type_id=...&is_hunt=...` | `Hotel`; Service ندارد | docs/API.md و route docs | `HotelApiTest`, `GeographyHotelMasterDataApiTest` | نوع و is_hunt قابل فیلترند؛ فیلتر ستاره در این فاز عمداً پیاده نشده است. |
| معنای `is_hunt` در برابر «هتل ویژه» | COMPLETE | `Hotel`, `HotelRequest`, Admin/Public Resources | update مدیریت و خروجی عمومی هتل | فیلد موجود؛ Service ندارد | DECISIONS.md و docs/API.md تصمیم را ثبت می‌کنند | تست رفتار Boolean در `HotelApiTest` | مالک تأیید کرد is_hunt همان هتل ویژه است؛ فیلد دوم ساخته نشده است. |
| فیلتر وعدهٔ غذایی | COMPLETE | `HotelController`, `Room`, `RoomMealPlan`, `PublicHotelIndexRequest` | `GET /api/v1/hotels?meal_plan=...` | `Hotel → rooms → mealPlans`; Service ندارد | در `docs/API.md` | تست فیلتر ندارد | تطبیق نام پلن دقیق است و فیلتر از وجود پلن در یکی از اتاق‌ها استفاده می‌کند؛ تأیید شود این تطبیق دقیق قرارداد مطلوب است. |
| مدیریت نوع هتل و فیلتر نوع/ستاره | PARTIAL | `HotelType`, Controllerها، Request/Resource و migrations Phase 06 | `GET /hotel-types`; Admin CRUD `/admin/hotel-types`; فیلتر `hotel_type_id` | `HotelType`; Service ندارد | API.md و route docs مستقل | `GeographyHotelMasterDataApiTest` | نوع فعال عمومی و نوع غیرفعال پنهان/غیرقابل‌انتساب است؛ فیلتر ستاره در مرحلهٔ فیلترهای آینده قرار دارد؛ migrations اجرا نشده‌اند. |
| فیلتر هتل بر اساس خیابان | OUT_OF_SCOPE | `Hotel`, `Street` | پارامتر فیلتر ندارد | مدل خیابان موجود است؛ Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | فیلتر خیابان صریحاً لازم نیست؛ اضافه نشود. رابطهٔ هتل و خیابان در دادهٔ پایه باقی است. |
| فیلتر هتل بر اساس منطقه/محدوده | OUT_OF_SCOPE | فیلد/Model منطقه در هتل وجود ندارد | پارامتر فیلتر ندارد | Model/Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | صریحاً لازم نیست؛ مختصات/نقشه یا فیلتر منطقه اضافه نشود. |
| فیلتر هتل بر اساس تعداد تخت | OUT_OF_SCOPE | `Room` فعلاً ظرفیت دارد، نه تخت | پارامتر فیلتر ندارد | Model تخت فعلاً ندارد؛ Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | فیلتر هتل بر مبنای تخت لازم نیست؛ قابلیت «مشخصات تخت اتاق» جداگانه NOT_IMPLEMENTED است. |
| فیلتر و نمایش بازهٔ قیمت | NOT_IMPLEMENTED | Model/جدول قیمت روزانه وجود ندارد | Route/پارامتر ندارد | Model/Service ندارد | در `docs/API.md` وابسته به قیمت‌گذاری معرفی شده | تست ندارد | ابتدا واحد پول، تقویم و قواعد نرخ روزانه/وعده تعیین و پیاده شود؛ بعد range filter و پاسخ قیمت اضافه شود. |
| جزئیات عمومی هتل و Resource | PARTIAL | `HotelController`, `HotelResource`, `RoomResource`, `HotelPolicyResource`, `GalleryMediaResource` | `GET /api/v1/hotels/{slug}` | روابط Model موجود؛ Service ندارد | نمونه و فیلدها در `docs/API.md` | تست Resource ندارد | داده‌های موجود برمی‌گردند؛ فیلدهای هتلِ غایب در نیازهای فیلتر/محتوا قابل نمایش نیستند. خروجی عمومی از فیلدهای وضعیت مدیریتی جداست. |
| اتاق و ظرفیت پایه/اضافه | COMPLETE | `HotelRoomController`, `RoomRequest/Resource`, `Hotel`, `Room`; migration 000004 | مدیریت CRUD `/admin/hotels/{hotel}/rooms[/{room}]`; عمومی توکار در جزئیات هتل | `Hotel → Room`; Service ندارد | در `docs/API.md` و route docs اتاق | تست اختصاصی ندارد | ظرفیت پایه و اضافه موجود است و هیچ price calculation بر اساس تعداد نفرات اجرا نمی‌شود؛ قابلیت پرداخت/رزرو خارج از scope است. |
| مشخصات تعداد و نوع تخت اتاق | NOT_IMPLEMENTED | `Room`, `RoomRequest`, `RoomResource`, migration 000004 (ستون تخت ندارد) | در حال حاضر در CRUD `/admin/hotels/{hotel}/rooms[/{room}]` ورودی/خروجی تخت ندارد | Model/Service ندارد | در مستند جاری قبلاً ثبت نشده؛ اکنون roadmap/report شده | تست ندارد | تعداد و نوع تخت باید به مشخصات مدیریتی اتاق و Resource نمایش اتاق افزوده شود؛ این داده برای فیلتر هتل استفاده نمی‌شود. هر schema change منوط به تأیید مالک است. |
| اتصال/جداسازی امکانات هتل و اتاق | COMPLETE | `HotelAmenityController`, `HotelController`, `HotelRequest`, `RoomRequest`, `Amenity`, pivot migration 000005 | `POST/DELETE /admin/hotels/{hotel}/amenities/{amenity}` و `.../rooms/{room}/amenities/{amenity}` | BelongsToMany و pivotها؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | routeها زیر هتل و نقش‌دارند؛ اتاق به هتل scope می‌شود. |
| پلن وعدهٔ غذایی اتاق | COMPLETE | `RoomMealPlanController`, `RoomMealPlanRequest`, Admin/Public Resources, `RoomMealPlan`; migration 000004 | CRUD `/admin/hotels/{hotel}/rooms/{room}/meal-plans[/{mealPlan}]`; خروجی عمومی در جزئیات هتل | `Room → RoomMealPlan`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | نام هر پلن در همان اتاق یکتا است؛ قیمت پلن فعلاً ندارد و خارج از schema فعلی نرخ است. |
| قیمت پایهٔ صرفاً نمایشی | NOT_IMPLEMENTED | ستون/Model قیمت پایه یافت نشد | Route ندارد | Model/Service ندارد | در `docs/API.md` پیشین نبود؛ در این گزارش تصمیم ثبت شد | تست ندارد | قیمت پایه فقط برای نمایش است و نباید نرخ روزانه را پر یا جایگزین کند؛ مشخص شود پایه به ازای اتاق/شب/پلن چگونه نمایش داده می‌شود. |
| قیمت کودک و نفر اضافه (مدیریت/نمایش) | NOT_IMPLEMENTED | ستون/Model قیمت کودک یا نفر اضافه وجود ندارد | Route ندارد | Model/Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | قیمت‌ها باید جداگانه مدیریت و به فرانت‌اند نمایش داده شوند؛ اما در محاسبهٔ نرخ براساس تعداد نفرات دخالت داده نشوند. قالب/واحد نمایش تعیین شود. |
| قیمت روزانه/تقویمی و بازهٔ قیمت | NOT_IMPLEMENTED | فایل/Model/Migration متناظر وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` غیاب نرخ تقویمی آمده؛ این گزارش قواعد مستقل قیمت را اضافه می‌کند | تست ندارد | نرخ روزانه منبع قیمت اقامت است؛ قیمت پایه جایگزین آن نیست. تقویم/واحد/پلن/تاریخ‌های بدون نرخ و API مدیریت/نمایش را مشخص کنید؛ پس از تأیید مالک schema تغییر کند. |
| قوانین هتل و ترتیب نمایش | COMPLETE | `HotelPolicyController`, `HotelPolicyRequest`, Admin/Public Policy Resources, `HotelPolicy`; migration 000007 | CRUD `/admin/hotels/{hotel}/policies[/{policy}]`; عمومی در جزئیات هتل | `Hotel → HotelPolicy`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | ترتیب با `sort_order` انجام می‌شود؛ CRUD محدود به هتل والد است. |
| دسته‌بندی گالری موجود | PARTIAL | `HotelGalleryController`, `GalleryCategoryRequest/Resource`, `GalleryCategory`; migration 000006 | مدیریت: `/admin/hotels/{hotel}/gallery/categories[/{category}]` | `GalleryCategory → media`; Service ندارد | `docs/API.md` و route docs گالری | تست ندارد | همین سیستم باید حفظ و کامل شود؛ سیستم موازی نسازید. schema دسته را سراسری تعریف کرده و route هتل‌محور دسته را به هتل محدود نمی‌کند؛ تصمیم مالکیت را با محصول تطبیق دهید و GET فهرست را صفحه‌بندی کنید. |
| بارگذاری رسانهٔ هتل، فرمت و حجم | PARTIAL | `HotelGalleryController`, `AdminGalleryUploadRequest`, `App\Rules\ValidMediaUpload`, `GalleryMedia`, config Media Library, `Hotel`; migrationهای `media` و 000006 | `POST /api/v1/admin/hotels/{hotel}/gallery/media` با middleware فعلی | MorphMany و Media Library موجود؛ قاعدهٔ قابل‌استفادهٔ مجدد اضافه شد | `docs/API.md` و صفحهٔ مستقل route upload | `HotelGalleryUploadSecurityTest`: ۱۵ passed، ۳ skipped، ۱۳۵ assertion روی SQLite حافظه‌ای | انتخاب سقف از پسوند حذف، نوع واقعی با finfo، image decode، ساختار video، تطبیق پسوند، سقف بایتی، رد فایل خالی/فاقد ساختار مجاز/اجرایی و UUID filename اعمال شده‌اند. تست تصاویر واقعی و کنترل auth/storage موفق شد. سه سناریوی نیازمند نمونه/ابزار واقعی ویدیو (ویدیوی معتبر، ویدیوی بالای سقف، OGG صوتی) skipped شدند. ویدیو با decoder کامل رمزگشایی نمی‌شود؛ راستی‌آزمایی فایل‌های واقعی پیش از production لازم است. |
| فهرست، ترتیب و حذف رسانه | COMPLETE | `HotelGalleryController`, `GalleryMediaResource`, `Hotel::galleryMedia()` | `GET/DELETE /admin/hotels/{hotel}/gallery/media[/{media}]`, `PUT .../gallery/media/order` | Media Library و رابطهٔ polymorphic؛ Service ندارد | در `docs/API.md` | تست ندارد | فهرست صفحه‌بندی و ترتیب/حذف به رسانهٔ همان هتل محدود می‌شود؛ ترتیب یکپارچه میان collectionهاست و باید با UX گالری تطبیق داده شود. |
| ویدیوی صفحهٔ هتل | PARTIAL | همان Controller/Request/Model به‌علاوه `App\Rules\ValidMediaUpload` | بارگذاری فقط از `POST /api/v1/admin/hotels/{hotel}/gallery/media`؛ collection ویدیو و تصویر بر پایهٔ نوع تشخیص‌داده‌شده انتخاب می‌شود | همان رابطهٔ `Hotel` و `GalleryMedia`; اعتبارسنجی عمومی رسانه قابل‌استفادهٔ مجدد است | `docs/API.md` و صفحهٔ route upload | تست واقعی container در محیط جاری skipped | MIME/ساختار container و track ویدیو بررسی و OGG بدون Theora رد می‌شود؛ ولی نمونهٔ واقعی MP4/WebM/Ogg audio برای اجرای موفق سناریوها فراهم نبود. تأیید fixture واقعی قبل از production باقی است. |
| امتیاز میانگین و فهرست عمومی نظرها | COMPLETE | `HotelReview`, `Hotel::approvedReviews()/average_rating`, Public/Admin Review controllers, Resources; migration 000007 | `GET /api/v1/hotels/{slug}/reviews` | `Hotel → HotelReview`; Service ندارد | در `docs/API.md` و route docs | تست میانگین/انتشار ندارد | فقط نظرهای approved در خروجی عمومی‌اند و میانگین بر همین رابطه است. DB constraint امتیاز را به ۱..۵ محدود نمی‌کند؛ Request این بازه را اعتبارسنجی می‌کند. ثبت نظر عمومی جداگانه هنوز NOT_IMPLEMENTED است. |
| فهرست و تأیید/عدم‌تأیید و پاسخ نظر در مدیریت | PARTIAL | `HotelReviewController` Admin, `AdminHotelReviewIndexRequest`, `UpdateHotelReviewRequest`, Admin Resource | `GET/PATCH /admin/hotels/{hotel}/reviews[/{review}]` | `HotelReview`; Service ندارد | در `docs/API.md` و route docs | تست moderation ندارد | فهرست، boolean تأیید و پاسخ مدیر پیاده است؛ schema وضعیت رد مستقل ندارد. وضعیت جدید بدون نیاز/تأیید ایجاد نشود. |
| ثبت نظر عمومی بدون عضویت | NOT_IMPLEMENTED | `StoreHotelReviewRequest` موجود ولی به route/controller وصل نیست؛ `HotelReview` | Route ندارد | Model دارد؛ Service ندارد | `docs/API.md` route را در فهرست آینده علامت زده؛ صفحهٔ route مستقل پس از پیاده‌سازی ایجاد شود | تست ندارد | نیاز قطعی است: API عمومی بدون احراز هویت/عضویت ایجاد نظر کند، نظر برای انتشار نیازمند تأیید بماند و امتیاز فقط از تأییدشده‌ها باشد. فیلدها و ضداسپم قبل از پیاده‌سازی مشخص شوند. |
| ورود مهمان، رزرو آنلاین و پرداخت | OUT_OF_SCOPE | Model/Controller/Migration دامنه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` بیرون از برنامه ذکر شده | تست ندارد | تصمیم فعلی سایت را نمایش قیمت و تماس می‌داند؛ قابلیت‌ها اضافه نشوند مگر محدوده رسماً عوض شود. |
| شماره تماس/سایت/شبکه اجتماعی/نقشهٔ صفحهٔ هتل | OUT_OF_SCOPE | فیلدهای متناظر در `Hotel`/migration نیستند | Route ندارد | Model/Service ندارد | در `DECISIONS.md` صریحاً لازم نیست | تست ندارد | این فیلدها و نمایش نقشه لازم نیستند؛ اضافه نشوند. ماژول تماس با ما یک نیاز مستقل و NOT_IMPLEMENTED است. |
| Audit Log مدیریتی | OUT_OF_SCOPE | Model/جدول/سرویس ممیزی دامنه‌ای یافت نشد | Route ندارد | Model/Service ندارد | در `DECISIONS.md` صریحاً رد/غیرلازم است | تست ندارد | به عنوان feature یا تغییر schema پیشنهاد/اضافه نشود. |
| بنر | NOT_IMPLEMENTED | فایل دامنه‌ای متناظر در `app/` و migrationها نیست | Route ندارد | Model/Service ندارد | در بخش routeهای آیندهٔ `docs/API.md` آمده | تست ندارد | نوع placement، زمان‌بندی، لینک مقصد، ترتیب و وضعیت انتشار را قبل از طراحی تعیین کنید. |
| لندینگ | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | در `docs/API.md` آینده | تست ندارد | فیلدها/slug/SEO و قرارداد صفحه مشخص نشده؛ نیازمندی محتوا را تکمیل کنید. |
| مقاله | NOT_IMPLEMENTED | Model/Controller/Migration/Resource ندارد | Route ندارد | Model/Service ندارد | فقط در بخش آیندهٔ `docs/API.md` آمده | تست ندارد | مدیریت محتوا، انتشار و SEO لازم است؛ انتخاب چند هتل و چند لندینگ برای هر مقاله نیز در رابطه و API/Resource ارائه شود. |
| ارتباط مقاله با چند هتل منتخب | NOT_IMPLEMENTED | pivot/Model/Resource رابطه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | نیاز در API.md و DECISIONS.md | تست ندارد | مقاله باید چند هتل را انتخاب و در انتهای مقاله به فرانت‌اند ارائه کند؛ is_hunt جداگانه همان هتل ویژهٔ عمومی است و جای رابطهٔ مقاله را نمی‌گیرد. |
| ارتباط مقاله با چند لندینگ منتخب | NOT_IMPLEMENTED | pivot/Model/Resource رابطه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | نیاز در `docs/API.md` و `DECISIONS.md` ثبت شده؛ route مستقل پس از پیاده‌سازی | تست ندارد | لندینگ‌های انتخابی باید همراه محتوای مقاله در API در دسترس فرانت‌اند باشند تا داخل محتوا نمایش داده شوند. |
| GIF اختصاصی مقاله | UNVERIFIED | Model/Controller/Migration/Request ندارد | Route ندارد | Model/Service ندارد | در `DECISIONS.md` تأییدنشده ثبت شده | تست ندارد | هنوز تأیید محصول نیست؛ تا تصمیم صریح به roadmap الزام‌آور تبدیل نشود و از محدودیت ویدیوی هتل تفکیک بماند. |
| جاذبه‌ها | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | در `docs/API.md` آینده | تست ندارد | فیلدهای مکانی و رابطه با شهر/هتل، انتشار و جست‌وجوی محلی تعریف شوند. |
| استان‌ها | NOT_IMPLEMENTED | `Province`/migration/Controller ندارد | Route ندارد | Model/Service ندارد | در این گزارش roadmap؛ `docs/API.md` باید آینده را ذکر کند | تست ندارد | مدیریت استان و رابطهٔ شهر با استان طبق نیازمندی؛ هر تغییر schema منوط به تأیید مالک است. |
| FAQ هتل (مادر ثابت و سؤال اختصاصی هتل) | NOT_IMPLEMENTED | Model/Controller/Migration/Resource ندارد | Route ندارد | Model/Service ندارد | مستند فعلی قبلاً ثبت نشده؛ اکنون گزارش شده | تست ندارد | دقیقاً دو نوع داده لازم است: سؤال مادر ثابت و سؤال اختصاصی هر هتل. ترتیب/فعال‌بودن/پاسخ مشخص شود؛ سؤال مادر متغیر، placeholder و template engine نسازید. |
| FAQ پویا، سؤال مادر متغیر، placeholder و Template Engine | OUT_OF_SCOPE | پیاده‌سازی ندارد و موردنیاز نیست | Route ندارد | Model/Service ندارد | در `DECISIONS.md` صریحاً غیرلازم است | تست ندارد | فقط سؤال مادر ثابت و سؤال اختصاصی هر هتل در محدوده‌اند؛ موتور یا متغیرسازی ایجاد نشود. |
| SEO برای محتوا | NOT_IMPLEMENTED | فیلدهای SEO در Model/Migration/Resourceهای محتوا وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` قبلی فهرست نشده؛ در roadmap جدید آمده | تست ندارد | قرارداد title/description/canonical/robots و خروجی هر نوع محتوا را تعریف کنید. |
| Banner | NOT_IMPLEMENTED | Model/Controller/Migration ندارد | Route ندارد | Model/Service ندارد | بخش آینده در `docs/API.md`؛ نیاز در این گزارش تکمیل می‌شود | تست ندارد | مدیریت banner لازم است؛ placement، ترتیب، بازهٔ نمایش، رسانه و مقصد مشخص شود. |
| استوری تصویری/ویدیویی صفحهٔ اصلی | NOT_IMPLEMENTED | Model/Controller/Migration ندارد | Route ندارد | Model/Service ندارد | مستند فعلی ندارد؛ در roadmap درج می‌شود | تست ندارد | مدیریت استوری صفحهٔ اصلی به‌صورت ماژول مجزا؛ ساختار رسانه، ترتیب و مدت/زمان نمایش مشخص شود. |
| تماس با ما (ماژول مستقل سایت) | NOT_IMPLEMENTED | Model/Controller/Migration ندارد | Route ندارد | Model/Service ندارد | مستند فعلی ندارد؛ در roadmap درج می‌شود | تست ندارد | دریافت/مدیریت پیام تماس با ما لازم است؛ این با نمایش شماره تماس هتل فرق دارد. سیاست نگهداری و مدیریت پیام تعیین شود. |
| آمار بازدید | NOT_IMPLEMENTED | Model/Event/Job/Controller ندارد | Route ندارد | Model/Service ندارد | مستند فعلی ندارد؛ در roadmap درج می‌شود | تست ندارد | تعریف بازدید یکتا/غیریکتا، صفحه/موجودیت، بازهٔ گزارش و privacy لازم است. |
| Autocomplete | NOT_IMPLEMENTED | endpoint یا query اختصاصی مشاهده نشد | Route ندارد | Modelها منبع داده‌اند؛ Service ندارد | مستند route ندارد | تست ندارد | موجودیت‌ها (شهر/هتل/مقاله/جاذبه)، حداقل طول، سقف نتیجه، ترتیب و قواعد انتشار تعریف شوند. |
| API صفحهٔ اصلی | NOT_IMPLEMENTED | Controller/Resource تجمیعی ندارد | Route ندارد | Modelهای لازم برای بخش‌های محتوا هنوز نیست؛ Service ندارد | route مستند ندارد؛ در roadmap/`docs/API.md` افزوده شده | تست ندارد | نیازمندی خروجی تجمیعی بخش‌های صفحهٔ اصلی (بنر/استوری/منتخب‌ها و محتوا) و cache را مشخص کنید. |
| robots.txt | PARTIAL | `public/robots.txt` فایل scaffold موجود است | فایل استاتیک عمومی، route API نیست | Model/Service ندارد | رفتار آن مستند نشده | تست ندارد | فایل موجود است اما بررسی/اثبات نشد که مطابق دامنه و sitemap production است؛ محتوا و انتشار باید بازبینی شود. |
| sitemap خودکار | NOT_IMPLEMENTED | generator/job/route مشاهده نشد | Route ندارد | Model/Service ندارد | در `docs/API.md` فقط در فهرست آینده اشاره شده | تست ندارد | منبع URLهای عمومی، حذف محتوای غیرفعال، فرکانس بازسازی، مسیر XML و cache را تعیین کنید. |
| تک‌زبانه‌بودن | COMPLETE | مدل‌ها و migrationهای دامنه فیلد locale/translation ندارند | route ترجمه ندارد | مدل ترجمه/Service ندارد | `docs/API.md` فارسی است؛ DECISIONS تصمیم تک‌زبانه را ثبت کرده | تست لازم/موجود نیست | schema فعلی تک‌زبانه است؛ فایل‌های ترجمهٔ validation/framework به‌تنهایی محتوای چندزبانه محسوب نمی‌شوند. |
| OpenAPI/Swagger | PARTIAL تا اجرای runtime | `config/l5-swagger.php`, `app/OpenApi/*`, `tests/Feature/SwaggerDocumentationTest.php` | ۹۸ نام route و ۱۴۵ operation در منبع ایستا؛ تطبیق واقعی Route Collection با تست Feature نوشته شده اما اجرا نشده | تست تکمیل‌شده، NOT_RUN | OpenAPI 3.1، Bearer Sanctum، Request/Resourceهای نوع‌دار و pagination دقیق | در محیط PHP پروژه باید generation و Feature Test اجرا شوند؛ JSON تولیدشده قبلی بازتولید شود. تصمیم قبلی منع OpenAPI لغو شده است. |
| فرانت‌اند و داشبورد | OUT_OF_SCOPE | viewهای موجود فقط scaffold؛ UI مدیریتی ساخته نشده | صفحهٔ داشبورد route ندارد | Modelهای backend مستقل‌اند؛ Service ندارد | راهنمای API و route docs برای frontend هست | تست UI ندارد | فرانت‌اند را شخص دیگری می‌سازد و محدودهٔ این مرحله فقط backend/API است؛ UI ساخته نشود. |

## ریسک‌ها و ناسازگاری‌های سراسری

- **بارگذاری فایل:** آسیب‌پذیری انتخاب سقف از پسوند اصلاح شد؛ نوع واقعی/ساختار، تطبیق پسوند و حجم بررسی می‌شوند و نام ذخیره UUID است. تست‌های تصویر و دسترسی/عدم ذخیره موفق‌اند؛ تأیید فایل‌های ویدیویی واقعی باقی است چون fixture/ffmpeg در محیط حاضر نبود.
- **مالکیت دستهٔ گالری:** route ظاهر هتل‌محور دارد اما دیتابیس و queryهای دسته‌بندی سراسری‌اند؛ عملیات یک هتل روی دستهٔ مشترک اثر دارد.
- **مستندات و قرارداد:** `docs/API.md` routeهای عمده را مستند می‌کند، اما خروجی خطای دستی و framework یکسان نیست؛ فهرست دسته‌های گالری نیز برخلاف بیشتر فهرست‌ها صفحه‌بندی نمی‌شود.
- **امنیت استقرار:** Sanctum expiration نامحدود است؛ CORS همهٔ originها را مجاز می‌کند؛ مجوز فقط نقش admin است. ساختار Role/Permission و DB بدون تأیید مالک تغییر نمی‌کنند؛ Audit Log در محدوده نیست.
- **اثبات اجرا:** وجود migration و route اثبات نمی‌کند که DB آماده است یا رفتار endpoint درست کار می‌کند. `.env` محلی نیست و تست دامنه وجود ندارد.

## یافتهٔ ساختار تست

`phpunit.xml` محیط آزمون را روی SQLite `:memory:`, Cache/Session آرایه‌ای و `DATABASE_URL` خالی می‌گذارد. `Tests\TestCase` این شرایط را assert می‌کند، Storage محلی/عمومی را به ریشهٔ موقت یکتا محدود و HTTP بیرونی، ایمیل، اعلان و Queue را fake می‌کند. تست‌های دامنه schema را فقط در حافظه می‌سازند و migration اجرا نمی‌کنند. Phase 04-A خطای `requiredForCreate()` را اصلاح کرد؛ Phase 04-B افزود ۷ تست/۱۳۹ assertion؛ Phase 05 افزود ۸ تست/۹۸ assertion برای کاربران و نشست‌ها. اجرای کامل فعلی روی PHP 8.4.22: ۶۳ تست، ۶۰ موفق، ۰ ناموفق، ۳ skipped و ۸۳۰ assertion. اجرای کامل از فایل خالی و موقت `.env.testing` انجام شد تا warningهای ناشی از نبود `.env` حذف شوند؛ فایل موقت پاک شد و باقی نمانده است. سه تست ویدیویی واقعی MP4/WebM و رد OGG صوتی همچنان skipped هستند. MySQL و PHP 8.3 با این نتیجه تأیید نمی‌شوند.

## وابستگی ماژول‌ها

`City` → `Street` و `Hotel`; `AmenityCategory` → `Amenity` → pivotهای `Hotel`/`Room`; `Hotel` → `Room` → `RoomMealPlan`; `Hotel` → `HotelPolicy`/`HotelReview`/رسانهٔ polymorphic; `GalleryCategory` → `media`. احراز هویت `User` به Sanctum و نقش آن به Spatie متکی است. APIهای عمومی به Resourceهای عمومی و APIهای مدیریت به middleware `auth:sanctum` + `role:admin` متکی‌اند. قیمت‌گذاری و محتوای سایت هنوز وابستگی داده‌ای ندارند چون ماژول‌هایشان ساخته نشده است.

## نقشهٔ راه پیشنهادی بر اساس وابستگی‌های واقعی

1. **تکمیل راستی‌آزمایی Media Upload**: اصلاح نوع/ساختار واقعی، سقف حجم، پسوند و نام امن انجام شد؛ قبل از production سه سناریوی ویدیوی واقعی skipped را با fixtureهای MP4/WebM و OGG صوتی اجرا و نتیجه ثبت کنید. آزمون مرز تصویری ۴ MiB انجام و موفق شد.
2. **راستی‌آزمایی روی PHP 8.3**: Composer و lock با هدف `8.3.0` بازحل شده‌اند و audit/platform blockerی نشان نمی‌دهد؛ روی runtime واقعی PHP 8.3 نصب تمیز، `check-platform-reqs` و کل suite را اجرا کنید. در همین محیط runtime 8.3 موجود نبود.
3. **Gate تأیید مالک برای DB و Role/Permission**: پیش از هر migration/schema change، وضعیت دیتابیس واقعی، backup و migration history را مالک تأیید کند؛ Role & Permission فعلی دست‌نخورده بماند. schema جدید تنها پس از تأیید صریح ایجاد شود.
4. **تثبیت قرارداد موجود و معماری**: برای routeهای فعلی صفحهٔ مستقل Markdown موجود است؛ نگهداری مستند هر route جدید را هم در روند توسعه الزامی کنید. قالب خطا/صفحه‌بندی/CORS/token expiration و الزام Service Layer را پیش از گسترش تثبیت کنید. Database Queue هنوز default فعال نیست.
5. **تکمیل هستهٔ اتاق و هویت هتل**: افزودن تعداد و نوع تخت به مشخصات مدیریت/نمایش اتاق؛ بررسی معنای `is_hunt` در برابر «ویژه» بدون فیلد موازی. فیلتر خیابان/منطقه/تخت و اطلاعات مستقیم تماس/وب/شبکه/نقشهٔ هتل ساخته نشوند.
6. **قیمت‌گذاری**: ابتدا مدل و API قیمت تقویمی؛ سپس قیمت پایه صرفاً نمایشی و قیمت کودک/نفر اضافه برای مدیریت/نمایش. نرخ روزانه نباید با base price جایگزین شود و قیمت نفرات نباید در محاسبه براساس شمار افراد دخالت کند. بازهٔ قیمت بعد از نرخ روزانه قابل تکمیل است.
7. **نظرات عمومی**: API ثبت نظر بدون عضویت، اعتبارسنجی/ضداسپم و وضعیت تأیید؛ این مرحله به احراز هویت مهمان وابسته نشود. خروجی عمومی و میانگین فقط از تأییدشده‌ها بماند.
8. **دادهٔ پایهٔ منطقه/نوع**: مدل و مدیریت استان‌ها و انواع هتل، با ارتباط شهر-استان و فهرست نوع‌ها طبق تصمیم مالک DB؛ فیلتر منطقه/خیابان/تخت موردنیاز نیست.
9. **FAQ**: دو نوع مادر ثابت و سؤال اختصاصی هر هتل؛ بدون placeholder، دادهٔ مادر متغیر یا template engine.
10. **محتوا و ارتباطات**: مدیریت لندینگ، مقاله، جاذبه و SEO؛ برای مقاله چند هتل و چند لندینگ و خروجی‌های جایگاه/محتوای موردنیاز فرانت‌اند.
11. **صفحهٔ اصلی و ارتباط با مخاطب**: banner، استوری تصویری/ویدیویی صفحهٔ اصلی، API تجمیعی صفحهٔ اصلی، تماس با ما، آمار بازدید و Autocomplete.
12. **خزیدن موتورهای جست‌وجو**: Sitemap خودکار و نهایی‌کردن `robots.txt` پس از مشخص‌شدن URLهای عمومی و وضعیت انتشار.
13. **تأیید کیفیت و rollout**: پس از مجوز اجرا، تست دامنه/API/security/upload، سپس اجرای migration فقط روی DB تأییدشده و اتصال فرانت‌اند مستقل از روی Markdown.

## Phase 21 — Hotel Geographic Coordinates

- مختصات قبلاً در Migrationهای موجود تعریف نشده بودند. دو ستون nullable با دقت ۸ رقم اعشار در Migration افزایشی تعریف شده‌اند.
- HotelRequest جفت نهایی را اعتبارسنجی می‌کند؛ ذخیره با قفل موجود سرویس Slug نیز جفت را بررسی می‌کند. خروجی جزئیات عمومی و مدیریت عدد یا null است. مقادیر موجود در PATCH حفظ می‌شوند.
- تست‌های Feature و Schema تست به‌روز شده‌اند. PHPUnit، MySQL، Migration و Swagger runtime: NOT_RUN.
- گزارش: [PHASE-21-HOTEL-COORDINATES.md](PHASE-21-HOTEL-COORDINATES.md).

## Phase 22 — Hotel Intro Video Poster

- مجموعهٔ مستقل `intro_video_poster` در Media Library موجود؛ جایگزینی با قفل مالک و حذف رکورد قدیمی در همان تراکنش، سپس پاک‌سازی فایل قبلی.
- دو مسیر POST/DELETE مدیریت با اعتبارسنجی تصویری موجود. فیلد nullable با MediaResource در جزئیات عمومی و خروجی‌های مدیریت، با eager loading.
- بدون Migration یا Dependency جدید. PHPUnit و Swagger runtime: NOT_RUN.
- گزارش: [PHASE-22-HOTEL-VIDEO-POSTER.md](PHASE-22-HOTEL-VIDEO-POSTER.md).

## Phase 22.1 — چرخه عمر پوستر ویدیو

- عملیات ثبت و حذف ویدیو و پوستر از قفل مشترک ردیف هتل استفاده می‌کنند. پوستر بدون ویدیو در API null است و آپلود آن 422 می‌دهد.
- پاک‌سازی رکوردهای قبلی تراکنشی و پاک‌سازی فایل‌ها best effort پس از commit است. بدون Migration؛ runtime و Swagger generation: NOT_RUN.

## Phase 23 — Hotel Food Menu & Admin Authentication

- food_menu nullable TEXT و Request/Resourceهای هتل؛ دو Migration افزایشی برای متن و نشانگر یکتای ادمین اصلی.
- مسیر POST users حذف و کد داخلی حفظ شده؛ تنها حساب Seeder با نشانگر و نقش admin دسترسی دارد؛ تغییر رمز و ابطال توکن تراکنشی است. قراردادهای تاریخی متعارض بالا با این بخش جایگزین شده‌اند.
- PHPUnit، MySQL/SQLite migration execution و Swagger generation: NOT_RUN؛ فایل Swagger فعال به‌صورت ایستا برای Phase 23 اصلاح شده، بازتولید کامل لازم است.

## Phase 24 — وعده‌های غذایی و زبان فارسی API

- مقادیر معتبر: `breakfast` (با صبحانه)، `breakfast_lunch` (با صبحانه و ناهار)، `full_board` (با سه وعده غذایی)، `room_only` (بدون وعده غذایی)، `half_board` (نیم‌برد)، `all_inclusive` (آل اینکلوسیو).
- تنها مقدار جدید `breakfast_lunch` است. انواع قبلی، شناسه‌ها، ارتباط اتاق و وعده و تمام قیمت‌ها حفظ شده‌اند. ستون موجود رشته‌ای است؛ Migration یا Backfill لازم نیست.
- پیام‌های تولیدشده توسط API به فارسی ارائه می‌شوند، مستقل از Accept-Language. کلیدهای JSON، مقدارهای Enum، شناسه‌ها، URL، وضعیت HTTP و فیلدهای خطا بدون تغییر هستند. محتوای ثبت‌شده کاربران ترجمه نمی‌شود.

- تست‌ها و Swagger runtime: NOT_RUN؛ فایل Swagger فعال به‌صورت ایستا اصلاح شده است.
