# گزارش Phase 07 — Rooms and Meal Plans

## خلاصه

Room و RoomMealPlan با نیازمندی نهایی همسو شدند. وعده‌ها با PHP String Backed Enum ثابت تعریف شدند؛ ایجاد اتاق با حداقل یک پلن به شکل Transaction انجام می‌شود؛ وضعیت/ترتیب مستقل، تعداد تخت اختیاری، تصویر شاخص اتاق و جزئیات عمومی اتاق افزوده شدند. هر ترکیب اتاق و پلن در خروجی عمومی گزینهٔ مستقلی است، بدون تکثیر رکورد Room. امکانات اختصاصی اتاق از API حذف شد و جدول pivot/dataset قدیمی حفظ شد.

شاخهٔ کاری `phase/07-rooms-meal-plans` بر مبنای master با Commit `94f4d25fc00a7c100436449d2a5e195e79e041ff` است. PHP و Composer در محیط حاضر در دسترس نیستند؛ هیچ تست، Migration یا تولید Swagger اجرا نشده است.

## Schema و نگاشت legacy

Migration افزایشی `2026_12_06_000001_upgrade_rooms_and_meal_plans_for_phase_07.php` ستون‌های `rooms.bed_count`, `rooms.is_active`, `rooms.sort_order`, `rooms.first_priced_at`, `room_meal_plans.meal_plan_type`, `room_meal_plans.is_active` و `room_meal_plans.sort_order` را اضافه می‌کند. داده‌های قدیمی فعال در نظر گرفته می‌شوند و ترتیب اولیه بر مبنای ID پایدار است. قید یکتایی نام اتاق در هر هتل و نوع وعده در هر اتاق اضافه می‌شود.

Enum شامل `room_only`, `breakfast`, `half_board`, `full_board`, `all_inclusive` است. مقدارهای شناخته‌شدهٔ انگلیسی و فارسی پیش از DDL بررسی و نگاشت می‌شوند. مقدار ناشناخته، نام اتاق تکراری در هتل، یا چند پلن legacy که به یک نوع در یک اتاق نگاشت شوند، Migration را متوقف می‌کنند؛ داده‌ای حذف/تبدیل خودکار نمی‌شود. فیلدهای قدیمی `name`, `description` پلن و pivot امکانات اتاق باقی می‌مانند. FK اتاق به هتل از cascade به restrict تغییر می‌کند تا حذف cascade نتواند اتاقی با سابقه نرخ را حذف کند.

`first_priced_at` در این فاز مقداردهی نمی‌شود؛ Phase 08 هنگام ثبت نخستین قیمت باید آن را مقدار دهد و هیچ‌گاه پاک نکند. API حذف اتاق در صورت وجود marker رد می‌شود. قیمت‌گذاری یا قیمت پایه ساخته نشده است.

### بازبینی نهایی ایمنی MySQL

Migration برای DDL غیراتمیک MySQL بازبینی شد. preflight برخورد نام اتاق، نوع وعده تکراری، مقدار ناشناخته و مقدار Enum نامعتبر را پیش از اولین DDL بررسی می‌کند. DDL داخل تراکنش قرار نگرفته؛ تراکنش فقط عملیات backfill داده را دربر می‌گیرد. backfill نوع وعده فقط ردیف‌های NULL را پر می‌کند و مقدار موجود را بازنویسی نمی‌کند. ستون‌های ترتیب موجود هرگز بازنویسی نمی‌شوند؛ مقداردهی اولیه فقط هنگام ایجاد ستون انجام می‌شود. این رفتار در retry، داده/ترتیب منتقل‌شده را حفظ می‌کند؛ اگر DDL ستون ترتیب ایجاد شده باشد ولی backfill آن اجرا نشده باشد، مقدار پیش‌فرض صفر حفظ می‌شود و ترتیب نمایشی با ID به‌عنوان tie-breaker پایدار می‌ماند. وضعیت واقعی Index و Foreign Key از Schema introspection خوانده می‌شود تا retry پس از شکست بین عملیات DDL، عملیات ایجاد/حذف را تکرار نکند. Rollback نیز حذف Index و تنظیم FK را به‌صورت idempotent انجام می‌دهد و ستون‌های داده‌دار را نگه می‌دارد.

این بازبینی ایستا است؛ اجرای Migration، rollback، و retry روی MySQL انجام نشده و سازگاری runtime تأییدشده نیست.

## API

- عمومی: `GET /api/v1/rooms/{room}` فقط اتاق فعال در هتل فعال/منتشرشده با پلن فعال را برمی‌گرداند.
- عمومی هتل: گزینه‌های اتاق و پلن فعال با `room_id` و `room_meal_plan_id` مستقل برگردانده می‌شوند.
- مدیریت: ایجاد اتاق نیازمند `meal_plans[]` غیرخالی؛ CRUD پلن‌ها با enum ثابت و وضعیت/ترتیب.
- مدیریت: `GET /api/v1/admin/meal-plan-types` برای دریافت گزینه‌های Enum.
- تصویر: `POST/DELETE /api/v1/admin/hotels/{hotel}/rooms/{room}/featured-image` از collection تک‌تصویری Media Library استفاده می‌کند.
- حذف: Routeهای attach/detach امکانات اتاق و `amenity_ids` از Request/Resource حذف شدند؛ امکانات هتل حفظ شدند.
- اتاق فعال حداقل یک پلن فعال می‌خواهد؛ حذف آخرین پلن و حذف اتاق دارای `first_priced_at` رد می‌شوند.

## آزمون و راستی‌آزمایی

تست‌های Feature تعریف/اصلاح شدند تا ساخت nested و rollback با SQLite Trigger، قواعد validation/یکتایی/scope، حداقل پلن، خروجی عمومی، Enum، حفاظت سابقه قیمت و آپلود/جایگزینی/حذف تصویر را پوشش دهند.

| وضعیت | نتیجه |
|---|---|
| PASSED | بازبینی ایستای کد و مستندات انجام شد؛ `git diff --check` پس از اصلاح نهایی با کد خروجی صفر و بدون خطا گذشت. |
| NOT_RUN | هیچ PHPUnit، Artisan، Migration، تولید Swagger، تست MySQL یا تست Storage واقعی اجرا نشد؛ PHP و Composer در محیط در دسترس نبودند. |
| BLOCKED | اجرای PHP/Composer و اعتبارسنجی خودکار OpenAPI؛ runtime در محیط موجود نیست. |

فایل `storage/api-docs/api-docs.json` بازتولید نشده و همچنان خروجی Snapshot قبلی است. SQLite Trigger فقط در تست تعریف شده و رفتار rollback با PHPUnit تأیید نشده است. تست SQLite جای سازگاری Migration MySQL را نمی‌گیرد.

## اسناد و تصمیم‌های به‌روزشده

`AGENTS.md` سیاست اختیار توسعه در فازهای مصوب را ثبت می‌کند. `DECISIONS.md` شامل `ROOM-010` برای مقدارهای Enum و `ARCH-016` برای اختیار فنی و محدودیت‌های آن است. `IMPLEMENTATION-STATUS.md` وضعیت Phase 07 را جدا از Snapshot ممیزی تاریخی اضافه می‌کند. `ROADMAP.md` Phase 06.2 را ادغام‌شده/تکمیل و Phase 07 را آماده بازبینی ثبت می‌کند؛ Phase 08 در انتظار است. `docs/API.md`, `docs/routes/`, `docs/SWAGGER.md` و Attributeهای OpenAPI به‌روزرسانی شده‌اند.

## ریسک‌ها و محدودیت‌ها

- داده واقعی legacy و schema واقعی MySQL بررسی نشده‌اند؛ Migration پیش از تغییر schema مقادیر ناشناخته/برخوردهای یکتایی را fail-fast می‌کند.
- تست PHPUnit، تولید Swagger و اجرای Migration/rollback/retry روی MySQL انجام نشده‌اند؛ بازبینی تغییرات ایمنی Migration صرفاً ایستا است.
- `storage/api-docs/api-docs.json` قدیمی است تا پس از دسترسی به PHP بازتولید شود.
- تست رسانه از Storage موقت پروژه استفاده می‌کند؛ Storage واقعی بررسی نشده است.
- Phase 06.2 ادغام شده، اما نتیجه تست‌های آن runtime تأییدنشده و Queue همچنان sync است.
- Phase 08 شروع نشده؛ منطق نرخ و ثبت `first_priced_at` در آن فاز است.

پس از تکمیل بازبینی ایستا و ثبت سیاست دائمی مالک در `AGENTS.md` و `DECISIONS.md`، PR شمارهٔ ۳ به `master` ادغام می‌شود. تست‌ها، Migration، MySQL و تولید Swagger به‌دلیل نبود ابزار runtime اجرا نشده‌اند و `NOT_RUN` محسوب می‌شوند.
