# گزارش Phase 12 — Articles and Article Reviews

## خلاصه

ماژول مقالات و دسته‌بندی مستقل، API عمومی و مدیریتی، محتوای HTML امن، رسانه‌های مقاله، انتخاب دستی Hotel و Landing، اتصال FAQ و نظرات مستقل مقاله پیاده‌سازی شد. این گزارش وضعیت Phase 12 را ثبت می‌کند. PR شمارهٔ ۹ با روش squash در master ادغام شد؛ merge commit برابر `7b866539edfefc0574c0f7e1863e192bf0d3f7ec` است. اجرای runtime در محیط موجود ممکن نبود.

## مبنا و محدوده

- مخزن: `ahmaddehestani/hotel-api`
- شاخه: `phase/12-articles-reviews`
- مبنای توسعه: master پس از Phase 11 و اصلاح مستندات، `fbd0cad150d3134295632882bb3dd691288bedeb`
- Phase 09 برای Review، Phase 10 برای FAQ و Phase 11 برای Landing استفاده شدند.
- Phase 13 آغاز نشده است.
- PR شمارهٔ ۹ با squash در master ادغام شد؛ merge commit: `7b866539edfefc0574c0f7e1863e192bf0d3f7ec`.
- دیتابیس Production تغییر نکرده است.

## Schema و مدل‌ها

Migration `2026_12_06_000004_create_article_tables.php` شش جدول می‌سازد:

- `article_categories`: دسته‌بندی مستقل با slug یکتا، وضعیت و ترتیب.
- `articles`: دسته و نویسندهٔ FK با حذف restrict؛ title، slug یکتا، excerpt/content، فعال/زمان انتشار و انتخاب homepage.
- `article_slug_histories`: تاریخچهٔ slug با unique سراسری و حذف cascade با مقاله.
- `article_hotel` و `article_landing`: روابط دستی یکتا و مرتب با حذف روابط وابسته هنگام حذف Hotel، Landing یا Article.
- `article_reviews`: نظر مستقل با وضعیت سه‌گانه، پاسخ مدیر و indexهای moderation.

حذف دسته یا نویسندهٔ مرتبط محدود می‌شود تا مقالهٔ موجود یتیم نشود. حذف Article از راه Eloquent، رسانه، FAQهای اختصاصی/تخصیص‌ها و رابطه‌ها را پاک می‌کند؛ Hotel، Landing، دسته و User حذف نمی‌شوند. Migration فقط نوشته شده و روی MySQL یا Production اجرا نشده است.

مدل‌های `Article`, `ArticleCategory`, `ArticleSlugHistory` و `ArticleReview` روابط، scope انتشار و آمار نظرات approved را پیاده می‌کنند. تغییر slug، مقدار قبلی را در همان transaction ثبت می‌کند؛ Redirect در Phase 14 است.

## API

عمومی:

- `GET /api/v1/article-categories`
- `GET /api/v1/articles` با pagination، category و جستجوی مستقل `title`/`excerpt`؛ `q` روی هر دو فیلد جستجو می‌کند.
- `GET /api/v1/articles/{slug}` شامل author محدود به id/name، category، هتل‌ها و لندینگ‌های عمومی منتخب، FAQ فعال، تصویر و آمار approved.
- `GET /api/v1/articles/{slug}/reviews` فقط approved؛ `POST` عمومی برای ثبت نظر pending.

مدیریتی زیر Sanctum و role `admin`:

- CRUD دسته و Article.
- جایگزینی مرتب و اتمیک Hotel و Landing منتخب.
- بارگذاری/حذف تصویر شاخص و بارگذاری/حذف رسانهٔ درون‌محتوا؛ حذف media فقط در collection همان Article مجاز است.
- FAQ از endpointهای owner موجود با scope `article` استفاده می‌کند.
- فهرست سراسری و nested نظرات، moderation، پاسخ plain text و حذف.

موبایل و email فقط در Resource مدیریتی ArticleReview هستند. ورودی مدیر امکان تغییر mobile/email را ندارد. مدیر نمی‌تواند نظر مهمان ایجاد کند.

## HTML و رسانه

HTML از Purify موجود با allowlist مقاله پاک‌سازی می‌شود. در مدل و در خروجی عمومی، image فقط با URL رسانه‌ای حفظ می‌شود که متعلق به collection `content` همان Article باشد؛ scheme و attribute خطرناک ابتدا توسط Purify پاک می‌شوند. اگر `DOMDocument` موجود نباشد، imageها به‌صورت fail-closed حذف می‌شوند.

تصویر شاخص JPEG/PNG/WebP و media درون‌محتوا JPEG/PNG/WebP/GIF را از نظر بایت‌های واقعی اعتبارسنجی می‌کنند. سقف GIF برابر ۴ MiB است؛ این سقف انتخاب فنی Phase 12 و هم‌تراز سقف تصویر موجود است، نه تصمیم تجاری جدید. محدودیت runtime و فرمت‌های تصویر در محیط واقعی اجرا نشده‌اند.

## روابط و FAQ

- hotel منتخب مستقل از `is_hunt` ذخیره می‌شود؛ مدیریت موارد غیرفعال را می‌بیند و پاسخ عمومی فقط hotel فعال و منتشرشده را برمی‌گرداند.
- Landing منتخب به ترتیب دستی ذخیره می‌شود؛ پاسخ عمومی فقط Landing قابل‌انتشار با category فعال را برمی‌گرداند.
- owner whitelist و FAQ از مدل/Service مشترک Phase 10 استفاده می‌کنند؛ جدول FAQ جدیدی ساخته نشده است.
- Homepage API، embed/template و Article Views در این فاز ساخته نشده‌اند.

## نظرات و ضدتکرار

ArticleReview جدول مستقلی دارد اما همان enum/status و `ReviewSubmissionService` مشترک Phase 09 را مصرف می‌کند. review جدید pending است؛ فقط approved در فهرست عمومی و در average/count استفاده می‌شود. average بدون نظر approved برابر null و count برابر صفر است. موبایل/ایمیل در API عمومی برگردانده نمی‌شوند.

claim موبایل با HMAC و `reviewable_type=article` مستقل از Hotel است؛ claim پس از حذف review تا انقضای TTL می‌ماند. محدودیت IP مشترک موجود است و IP خام ذخیره نمی‌شود.

## تست و اعتبارسنجی

- `ArticleApiTest`: ۱۴ تست تعریف‌شده برای انتشار، جستجو، نویسنده، دسته و slug history، ترتیب و visibility روابط، FAQ و رسانه.
- `ArticleReviewApiTest`: ۹ تست تعریف‌شده برای submission/validation، PII، moderation، آمار، dedupe و scope مستقل، rate limit و مالکیت nested.
- `SwaggerDocumentationTest`: برای schema و تطبیق routeها به‌روزرسانی شد؛ انتظار ایستا ۱۷۷ route نام‌گذاری‌شده و ۲۶۲ عملیات OpenAPI شامل HEAD و PUT/PATCH است.
- `git diff --check`: PASSED.
- PHPUnit، Artisan، Swagger generation و Route Collection runtime: **NOT_RUN**؛ PHP، Composer و `vendor/` در محیط موجود نبودند.
- Migration MySQL واقعی و بررسی schema واقعی: **NOT_RUN**.
- هیچ تستی به MySQL اصلی، دیتابیس Production یا Storage واقعی وصل نشده است؛ PHPUnit اصلاً اجرا نشد.

## محدودیت‌ها و موارد باقی‌مانده

- Migration و constraintها باید روی MySQL ایزوله بررسی شوند.
- رفتار واقعی Purify، DOMDocument، GIF و Spatie Media Library در runtime تأیید نشده است.
- OpenAPI attribute و تطبیق کامل آن با Route Collection در runtime اجرا نشده است؛ artifact تولیدشده عمداً بازنویسی نشده است.
- پاسخ 301 و مدل SEO به Phase 14، Article views به Phase 16 و Homepage aggregation به Phase 17 تعلق دارند.
- `DOMDocument` در نبود extension به‌صورت امن تصویرهای HTML را حذف می‌کند؛ حضور extension در PHP تولید باید در فاز آمادگی Production بررسی شود.

## فایل‌های تغییرکرده

مهاجرت، مدل‌ها، Requests، Resources، Controllers، ArticleContentSanitizer و ArticleService، FAQ scope، ReviewSubmissionService، اعتبارسنجی رسانه، routeها، OpenAPI، تست schema و Feature/Swagger، DECISIONS، IMPLEMENTATION-STATUS، ROADMAP و مستندات API و ۲۷ صفحهٔ مستقل route تغییر کرده‌اند.

این گزارش Phase 12 را مستقل از نتایج runtime ثبت می‌کند. هیچ Migration روی دیتابیس Production اجرا نشده است.
