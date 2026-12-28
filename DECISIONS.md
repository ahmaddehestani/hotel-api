# تصمیم‌های پروژه Hotel API

این سند مرجع تصمیم‌های مصوب محصول، تصمیم‌های فنی صریحاً پذیرفته‌شده، پیشنهادهای تأییدنشده و موارد باز است. وضعیت پیاده‌سازی از این سند استنباط نمی‌شود؛ برای آن به سورس و IMPLEMENTATION-STATUS.md رجوع کنید. CURRENT-PROJECT-AUDIT.md فقط snapshot تاریخی نسخه مبنا است.

## ۱. راهنمای اعتبار تصمیمات و تقدم منابع

- آخرین دستور صریح مالک بر تصمیمات قبلی مقدم است؛ پس از آن تصمیمات نهایی مالک در HOTEL-API-MASTER-SPEC.md و تصمیمات معتبر این سند ملاک‌اند. مستندات قدیمی‌تر فقط سابقه‌اند.
- بخش‌های A تا N سند جامع، نیازمندی‌های تجاری نهایی را ثبت می‌کنند. بخش‌های «طرح فنی نهایی پیشنهادی دیتابیس»، «قرارداد پیشنهادی API»، پیشنهادهای فنی در A تا N و معیارهای پذیرش، به‌تنهایی مجوز اجرا یا تصمیم قطعی درباره نام جدول، ستون، مسیر، Cache، Service یا جزئیات پیاده‌سازی نیستند.
- APPROVED یعنی مالک آن الزام یا تصمیم را صریحاً پذیرفته است. SUPERSEDED یعنی سابقه‌ای که تصمیم جایگزین‌شده دیگر قانون جاری نیست. PROPOSED یعنی پیشنهاد فنی مفید اما تأییدنشده. OPEN یعنی پیش از تصمیم یا اجرای وابسته، اطلاعات/تصمیم بیشتری لازم است.
- هرجا بخش‌های جامع هم نیاز قطعی و هم گزینه فنی دارند، نیاز قطعی APPROVED و انتخاب فنی PROPOSED یا OPEN ثبت شده است.
- این سند نیازمندی مطلوب را ثبت می‌کند؛ برای تأیید پیاده‌سازی باید سورس واقعی بررسی شود. گزارش ممیزی، وضعیت تاریخی نسخه مبنا را توصیف می‌کند و سند نیازمندی محصول نیست.
- سیاست دائمی توسعه/Commit/Push/PR و Merge خودکار طبق ARCH-017 است و محدودیت‌های قدیمیِ نیاز به تأیید جداگانه یا ممنوعیت Merge خودکار را جایگزین می‌کند. مجوز Merge، اجازهٔ تغییر مستقیم master یا اجرای Migration روی Production نیست.

## ۲. معماری و فناوری

- **ARCH-001 — APPROVED:** محصول یک Laravel API، بدون Frontend یا داشبورد UI در این مخزن، با REST API زیر /api/v1 است. Frontend مستقل مصرف‌کننده API است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-002 — APPROVED:** MySQL پایگاه داده هدف و PHP 8.3 نسخه هدف است؛ نسخه runtime و سرور باید جداگانه بررسی شوند. Composer lock حفظ می‌شود و تغییر وابستگی نیازمند تأیید مالک است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-003 — APPROVED:** Laravel Sanctum برای Bearer Token مدیریت، Spatie Permission برای نقش و مجوز، Spatie Media Library برای رسانه، Spatie Query Builder برای query، PHPUnit برای تست و L5-Swagger / OpenAPI 3.1 با PHP Attributes به‌کار می‌روند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-004 — APPROVED:** ساختار فعلی، namespaceها، نام‌گذاری، Eloquent، ApiBaseController، ApiFormRequest، Form Request، Resource، Middleware، مدیریت Exception، صفحه‌بندی و قراردادهای موجود حفظ شوند. کلاس‌ها PascalCase، متدها و متغیرها camelCase، نام جدول/ستون snake_case، UTF-8/LF و indent چهار فاصله مطابق سبک پروژه باشد. کد سالم صرفاً برای تغییر سبک بازنویسی نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-005 — APPROVED:** داده‌های دامنه در پاسخ با JsonResource، Resource Collection و Resource تو‌در‌تو ارائه شوند؛ Resource عمومی و مدیریتی جدا بمانند، روابط شرطی با whenLoaded بیایند، و Model/Collection مستقیماً پاسخ داده نشود. نمونه JSON مستندات باید با Resource واقعی منطبق باشد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-006 — APPROVED:** Controller هماهنگ‌کننده درخواست، Form Request اعتبارسنج ورودی، Model نگهدارنده داده و رابطه، Service محل منطق تجاری پیچیده جدید در موارد لازم، Resource سازنده خروجی، Exception Handler مدیر خطا و Middleware کنترل‌کننده دسترسی است. مطابق Reference Style، endpointهای سالم فعلی مستقیم از Eloquent استفاده می‌کنند؛ Repository اجباری تازه یا بازنویسی آن‌ها تحمیل نشود و Service برای CRUD ساده ساخته نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-007 — APPROVED:** مستندات پروژه فارسی و commentهای درون کد انگلیسی باشند. برای هر route API صفحه Markdown مستقل نگهداری و هم‌زمان با تغییر API، Swagger و مستند route به‌روز شود. Swagger جایگزین مستند Markdown نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-008 — APPROVED:** قرارداد موفق موجود ApiBaseController و pagination حفظ شود. قرارداد مرجع فعلی داده موفق {data,message} و فهرست صفحه‌بندی‌شده {data,links,meta,message} است؛ ایجاد معمولاً 201 و خواندن/ویرایش/حذف معمولاً 200 است، مگر route موجود قرارداد متفاوتی داشته باشد؛ پیش‌فرض صفحه‌بندی قابل تنظیم ۲۰ و سقف عمومی موجود ۱۰۰ حفظ شود، مگر قرارداد اختصاصی route خلاف آن باشد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-009 — APPROVED:** Exceptionهای /api حتی بدون Accept باید JSON باشند. اعتبارسنجی 422 شامل message و errors و سایر خطاها پیام عمومی داشته باشند؛ status و header لازم حفظ و جزئیات داخلی/SQL/stack trace افشا نشود. error_code موازی بدون تصمیم جدید افزوده نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-010 — APPROVED:** هر تغییر schema، Migration، نقش/مجوز یا وابستگی فقط در محدوده صریحاً تأییدشده مجاز است. Migration روی دیتابیس اصلی بدون اجازه جداگانه ممنوع و تست‌ها باید از دیتابیس اصلی ایزوله باشند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-011 — APPROVED:** زبان محصول تک‌زبانه است؛ فیلد زبان یا محتوای ترجمه‌شده اضافه نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-012 — APPROVED:** ساختار سالم گالری دسته‌بندی‌شده موجود حفظ شود؛ سامانه یا دسته‌بندی موازی برای گالری ساخته نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-013 — APPROVED:** تنظیم هدف زیرساخت Cache برابر File، Storage برابر Local و Queue برابر Database است. این هدف، ادعای تنظیم یا وجود جدول فعلی نیست؛ Queue و schema لازم فقط در فاز مجاز بررسی شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-014 — APPROVED:** اطلاعات .env، رمز، Token، کلید و secret در کد، مستندات، log یا پاسخ عمومی ثبت نشوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۱ و بخش A؛ AGENTS.md؛ REFERENCE-STYLE.md؛ DECISIONS.md قبلی.
- **ARCH-015 — APPROVED:** Postman Collection در محدوده فعلی نیست.
- **ARCH-016 — SUPERSEDED:** اختیار فنی محدود به تأیید هر فاز و ممنوعیت Merge خودکار، با ARCH-017 جایگزین شد. محدودیت تغییر مستقیم `master` و اجرای Production Migration همچنان برقرار است. **مرجع:** دستور مالک دربارهٔ مجوز دائمی توسعه و Merge خودکار.
- **ARCH-017 — APPROVED:** برای همهٔ فازهای نقشهٔ راه، مالک مجوز دائمی تصمیمات فنی متعارف در محدوده، پیاده‌سازی، Migrationهای لازمِ فاز، تست، Commit و Push روی شاخهٔ کاری، ایجاد PR به `master` و Merge خودکار پس از تکمیل فاز را داده است؛ تأیید جداگانه لازم نیست. فقط خطای جدی حل‌نشده، تعارض تجاری یا خطر حذف غیرقابل‌بازگشت دادهٔ واقعی موجب توقف می‌شود. نبود محیط runtime به‌تنهایی مانع PR/Merge نیست و باید `NOT_RUN` ثبت شود. تغییر مستقیم `master` و اجرای Migration روی Production از این مجوز استنباط نمی‌شوند. **مرجع:** آخرین دستور صریح مالک دربارهٔ مجوز دائمی توسعه و Merge خودکار.

## ۳. احراز هویت، مدیر و امنیت

- **AUTH-001 — APPROVED:** فقط یک مدیر سیستم با نقش admin وجود دارد. عضویت و حساب عمومی، نقش نویسنده یا مدیر محتوای تازه و مدیر دوم ایجاد نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-002 — APPROVED:** Token مدیریتی Sanctum سی روز اعتبار دارد؛ مدت در صورت نیاز قابل تنظیم است. expires_at صریح هر Token همچنان ملاک انقضای آن است؛ پاک‌سازی با فرمان موجود ممکن است اما زمان‌بندی خودکار مصوب نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-003 — SUPERSEDED:** الزام پیشین برای endpoint تغییر گذرواژهٔ مدیر با رمز فعلی و حداقل ۱۲ نویسه، با AUTH-015 جایگزین شد. **مرجع:** DECISIONS.md پیشین و HOTEL-API-MASTER-SPEC.md پیش از اصلاح مالک در ۵ دسامبر ۲۰۲۶.
- **AUTH-004 — SUPERSEDED:** الزام پیشین برای ابطال تمام Tokenهای مدیر در نتیجهٔ تغییر گذرواژه، با AUTH-015 جایگزین شد. **مرجع:** DECISIONS.md پیشین و HOTEL-API-MASTER-SPEC.md پیش از اصلاح مالک در ۵ دسامبر ۲۰۲۶.
- **AUTH-005 — APPROVED:** مدیریت نشست فعلی حفظ شود: مدیر فقط نشست/Tokenهای خود را می‌بیند یا ابطال می‌کند؛ خروج از همه، Token جاری را هم باطل می‌کند؛ Token خام یا hash در Resource نمایش داده نمی‌شود و جدول نشست موازی ساخته نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-006 — APPROVED:** routeهای مدیریتی با auth:sanctum و role:admin محافظت شوند، مگر برای route مشخص تصمیم مصوب دیگری وجود داشته باشد. ساختار Role/Permission موجود بدون تأیید مالک تغییر نکند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-007 — SUPERSEDED (فقط ثبت HTTP؛ سایر محدودیت‌ها حفظ شدند):** مدیریت کاربر عادی فعلی خودسرانه حذف نشود. ایجاد کاربر از API نقش/مجوز admin به او نمی‌دهد؛ endpoint یا field مدیریت نقش اضافه نشود. گذرواژه حداقل ۱۲ نویسه با تأیید ثبت می‌شود و hash cast User حفظ می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-008 — APPROVED:** Audit Log مدیریتی لازم نیست و نباید به‌عنوان قابلیت یا Migration پیشنهاد/اضافه شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-009 — APPROVED:** Backup خودکار یا ماژول Backup لازم نیست و نباید ساخته شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-010 — APPROVED:** HTTPS، APP_DEBUG=false در Production، CORS محدود به دامنه‌های مجاز، Swagger محدود، rate limit، کنترل مالکیت والد، validation، عدم افشای stack/SQL/Token/PII، Composer audit و اجرای worker/scheduler لازم Production الزامات امنیتی‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-011 — APPROVED:** آپلود بر اساس بایت‌های واقعی، نوع و ساختار/decode محتوا اعتبارسنجی شود؛ MIME ادعایی کلاینت کافی نیست، پسوند با محتوا سازگار و نام ذخیره امن باشد. HTML عمومی با sanitizer معتبر allowlist پاک‌سازی شود؛ وابستگی تازه به تأیید نیاز دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-012 — APPROVED:** محدودیت فرمت و حجم گالری رسانه هتل که در Phase 06 تأیید شده حفظ شود: تصویر jpg/jpeg/png/webp تا ۴ MiB و ویدیو mp4/webm/ogg-video تا ۲۰ MiB. این محدودیت به GIF مقاله یا ویدیوی استوری تعمیم داده نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-013 — APPROVED:** حداقل گذرواژه ۱۲ نویسه برای ایجاد کاربر عادی و hash cast مدل User که در تصمیم Phase 05 ثبت شده، حفظ شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-014 — APPROVED:** سیاست‌های حذف کاربر، فعال/غیرفعال‌سازی حساب، ویرایش مدیران از سوی دیگران و تغییر گذرواژه کاربران توسط مدیر در API جدید ایجاد نشوند مگر تصمیم صریح مالک صادر شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش N؛ DECISIONS.md قبلی، تصمیم‌های Phase 05؛ AGENTS.md.
- **AUTH-015 — SUPERSEDED (تغییر رمز و ابطال توکن؛ ممنوعیت reset/OTP/refresh محفوظ):** بنا بر دستور صریح مالک در Phase 06.2، API یا جریان self-service تغییر گذرواژهٔ مدیر، Password Reset، Forgot Password، OTP و Refresh Token در محصول ایجاد نشوند؛ Tokenها به‌علت تغییر گذرواژه ابطال نشوند. این تصمیم فقط محدودهٔ قابلیت‌های نام‌برده را تعیین می‌کند و روش جاری bootstrap مدیر را تغییر نمی‌دهد. **مرجع:** آخرین دستور مالک Phase 06.2؛ HOTEL-API-MASTER-SPEC.md، بخش N.

## ۴. هتل‌ها، شهرها، استان‌ها و انواع هتل

- **HOTEL-001 — APPROVED:** کشور یا جدول کشور لازم نیست؛ فقط استان و شهر داریم. استان هتل از شهر به‌دست می‌آید و province_id در جدول هتل اضافه نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-002 — APPROVED:** شهر موجود قدیمی می‌تواند استان خالی داشته باشد؛ ایجاد شهر جدید نیازمند استان است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-003 — APPROVED:** نوع هتل جدول مدیریتی مستقل دارد. نوع غیرفعال در فهرست عمومی نمایش داده نمی‌شود و به هتل جدید تخصیص نمی‌یابد؛ نوع مرتبط با هتل حذف سخت نمی‌شود و ابتدا غیرفعال می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-004 — APPROVED:** is_hunt همان نشانگر «هتل ویژه» است و در خروجی عمومی به‌صورت Boolean ارائه می‌شود؛ فیلد موازی ساخته نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-005 — APPROVED:** هتل عمومی فقط در صورت فعال بودن هم is_active و هم is_published نمایش داده می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-006 — APPROVED:** name نام کوتاه اجباری، full_name اختیاری، description متن کامل بدون سقف ۲۰۰۰۰ قبلی، short_description اختیاری تا ۵۰۰ نویسه است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-007 — APPROVED:** star_rating عدد صحیح nullable از ۱ تا ۵ است. دسته یا رده قیمت به هتل اضافه نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-008 — APPROVED:** address از نوع متن و nullable؛ سال ساخت و بازسازی شمسی؛ شمارش طبقات و کل اتاق‌های هتل مستقل از Room؛ ساعات ورود/خروج nullable هستند. سال آینده، بازسازی پیش از ساخت و شمارش ارسالی غیرمثبت نامعتبرند؛ قالب ساعت API برابر HH:mm است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-009 — APPROVED:** تصویر شاخص استان، شهر و هتل مجموعه تک‌فایلی featured_image دارد؛ ویدیوی معرفی فقط برای هتل با intro_video است. این رسانه‌ها عضو گالری دسته‌بندی‌شده نیستند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-010 — APPROVED:** شهر دو شاخص و ترتیب مستقل برای featured_homepage/homepage_sort_order و featured_blog/blog_sort_order دارد. استان، شهر و هتل داده پایه و رسانه شاخص موجود را حفظ می‌کنند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-011 — APPROVED:** فیلترهای هتل شامل شهر، نوع، ستاره، وعده و قیمت‌اند. فیلتر خیابان، محدوده/منطقه و تعداد تخت وجود ندارد؛ جستجوی هر بخش در همان بخش انجام می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-012 — APPROVED:** خیابان به‌عنوان داده موجود حذف نمی‌شود؛ استان از شهر به‌دست می‌آید. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-013 — APPROVED:** شماره تماس مستقیم، سایت رسمی، شبکه اجتماعی و نقشه در اطلاعات صفحه هتل لازم نیستند. اطلاعات تماس کسب‌وکار در ماژول مستقل تماس با ما مدیریت می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.
- **HOTEL-014 — APPROVED:** هتل ویژه در homepage از همان is_hunt استفاده می‌کند؛ دسته‌بندی موازی ویژه اضافه نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بندهای ۲ و ۳؛ DECISIONS.md قبلی، تصمیم‌های نهایی Phase 06.

## ۵. اتاق‌ها و وعده‌های غذایی

- **ROOM-001 — APPROVED:** هر اتاق در هر هتل نام یکتا، توضیح، ظرفیت پایه، ظرفیت اضافه و تعداد تخت اختیاری دارد؛ نوع تخت وجود ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-002 — APPROVED:** اتاق امکانات اختصاصی، متراژ، توضیح کوتاه، ویدیو، بالکن/ویو، FAQ، گالری مستقل یا صفحه مستقل SEO ندارد. امکانات هتل مستقل باقی می‌ماند و اتاق را به ارث نمی‌برد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-003 — APPROVED:** اتاق وضعیت فعال/غیرفعال و ترتیب مستقل در هتل دارد. اتاق دارای سابقه نرخ، حتی اگر نرخ‌ها پاک شده باشند، hard delete نمی‌شود و باید غیرفعال شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-004 — APPROVED:** اتاق public فقط اگر خودش فعال و هتلش فعال و منتشرشده باشد نمایش داده می‌شود. جزئیات عمومی اتاق از طریق ID و بدون slug مستقل قابل دریافت است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-005 — APPROVED:** انواع وعده با PHP backed enum مرکزی تعریف می‌شوند، از API قابل CRUD نیستند و با Migration جدول نوع وعده ساخته نمی‌شوند. وعده «بدون وعده» نیز نوع مستقل است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-006 — APPROVED:** هر اتاق حداقل یک پلن غذایی دارد؛ یک نوع وعده فقط یک بار در یک اتاق تکرار می‌شود. چند پلن غذایی مستقل در همان اتاق مجاز است و هر پلن وضعیت و ترتیب مستقل دارد؛ توضیح اختصاصی پلن لازم نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-007 — APPROVED:** هر ترکیب اتاق و پلن وعده یک گزینه مستقل برای نمایش و قیمت است؛ مشخصات و تصویر اتاق بین پلن‌ها مشترک‌اند و رکورد اتاق برای هر پلن تکرار نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-008 — APPROVED:** قیمت پایه هر پلن اختیاری و صرفاً نمایشی است؛ نرخ تقویمی جایگزین آن نیست. آخرین پلن فعال اتاق بدون رعایت سیاست غیرفعال‌سازی اتاق حذف/غیرفعال نشود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-009 — APPROVED:** فیلتر هتل بر تعداد تخت لازم نیست؛ تعداد تخت فقط مشخصه اختیاری اتاق است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش B؛ DECISIONS.md قبلی.
- **ROOM-010 — APPROVED:** مقادیر PHP String Backed Enum وعده عبارت‌اند از `room_only`, `breakfast`, `half_board`, `full_board`, `all_inclusive` با label فارسی متناظر. مقدار legacy ناشناخته نباید حذف یا خودکار تبدیل شود؛ Migration باید متوقف شود و داده برای تعیین تکلیف گزارش شود. **مرجع:** HOTEL-API-MASTER-SPEC.md بخش B؛ دستور صریح مالک در Phase 07.

## ۶. تقویم و قیمت‌گذاری

- **PRICE-001 — APPROVED:** مبالغ تومان و عدد صحیح‌اند؛ تاریخ‌های ذخیره‌سازی و API میلادی YYYY-MM-DD هستند، تبدیل جلالی در Frontend انجام می‌شود و مرز روز بر اساس Asia/Tehran است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-002 — APPROVED:** هر نرخ برای یک اتاق، یک پلن وعده و یک شب است. نرخ روزانه original_price و final_price دارد و original_price باید بزرگ‌تر یا مساوی final_price و final_price غیرمنفی باشد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-003 — APPROVED:** قیمت پایه هر پلن اختیاری و فقط نمایشی است؛ هیچ‌گاه جایگزین قیمت تقویمی نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-004 — APPROVED:** تخفیف از original_price و final_price محاسبه و به نزدیک‌ترین درصد صحیح گرد می‌شود؛ اگر original_price صفر باشد، discount_percent صفر است. صفر برای قیمت معتبر است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ دستور صریح Phase 08.
- **PRICE-005 — APPROVED:** صفر قیمت معتبر است و با null یا نبود نرخ فرق دارد. قیمت کودک و نفر اضافه اختیاری‌اند، صفر می‌پذیرند، به‌ازای نفر/شب نمایش داده می‌شوند و هیچ‌گاه به جمع مبلغ اقامت اضافه نمی‌شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-006 — APPROVED:** بازه سنی کودک در سطح هتل تعریف می‌شود، بازه‌ها همپوشانی ندارند، سن کامل است و دو سر بازه شامل می‌شوند. ویرایش یا حذف بازه حتی با سابقه نرخ مجاز است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-007 — APPROVED:** ایجاد، ویرایش و حذف نرخ برای تاریخ گذشته ممنوع و برای امروز مجاز است. ثبت تک‌روز و ثبت گروهی روزهای هفته پشتیبانی می‌شود؛ بازه گروهی حداکثر ۳۶۵ روز تقویمی است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-008 — APPROVED:** گروهی‌سازی برای یک اتاق/پلن در هر عملیات است؛ تاریخ پراکنده دلخواه، چند اتاق/پلن همزمان، افزایش/کاهش نسبی و غیرفعال‌کردن نرخ بدون حذف در محدوده نیست؛ حذف گروهی نرخ مجاز است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-009 — APPROVED:** overwrite نرخ مجاز است؛ فقط فیلدهای ارسال‌شده تغییر می‌کنند، مقدار omitted حفظ و null صریح برای مقدار اختیاری پاک‌کننده است. رکورد جدید باید قیمت اصلی معتبر داشته باشد. عملیات اتمیک و همه ردیف‌ها با نتیجه نهایی اعتبارسنجی شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-010 — APPROVED:** محاسبه اقامت با تاریخ ورود/خروج انجام می‌شود؛ checkout در جمع نیست، حداکثر ۶۰ شب، تاریخ گذشته ممنوع و جمع شامل final_price همه شب‌های همان پلن است. اگر حتی یک شب نرخ نداشته باشد total برابر null است؛ fallback به base_price یا تماس از Backend نداریم. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-011 — APPROVED:** تقویم عمومی مستقل پلن و جزئیات شبانه در خروجی استعلام ارائه شود. قیمت متوسط شبانه به تومان نزدیک‌ترین مقدار صحیح است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-012 — APPROVED:** بدون تاریخ، قیمت نمایشی فهرست از کمترین base_price پلن‌های فعال؛ با تاریخ، از یک پلن واحد که همه شب‌های اقامت را پوشش دهد، و معیار مقایسه/فیلتر میانگین شبانه است؛ total همان پلن جدا ارائه می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-013 — APPROVED:** فیلتر وعده و قیمت روی همان پلن اعمال می‌شود. بدون وعده واجد شرایط، هتل حذف؛ هتل فاقد قیمت معلوم برای پلن‌های واجد شرایط، حتی با فیلتر قیمت، با قیمت null باقی می‌ماند. اگر قیمت معلوم وجود داشته باشد، پلن‌های معلوم بیرون بازه حذف می‌شوند و یک پلن بی‌قیمت آن‌ها را واجد شرایط نمی‌کند. Null در sort همیشه آخر است و ترتیب tie پایدار است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-014 — APPROVED:** نرخ روزانه منبع محاسبه اقامت است؛ تخفیف و قیمت کل بازه از نرخ‌های همان پلن محاسبه می‌شوند؛ قیمت کودک/نفر اضافه در محاسبه براساس تعداد مسافر وارد نمی‌شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ DECISIONS.md قبلی.
- **PRICE-015 — APPROVED:** پس از فیلتر وعده/قیمت، ارزان‌ترین پلن منطبق انتخاب می‌شود؛ برای تاریخ اقامت پلن باید تمام شب‌ها را پوشش دهد و میانگین دقیق پیش از گردکردن مقایسه شود. پلن‌های مختلف با هم ترکیب نمی‌شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ دستور صریح Phase 08.
- **PRICE-016 — APPROVED:** بازه min/max میانگین شبانه را پیش از گردکردن نمایش مقایسه می‌کند؛ گردکردن نمایش به نزدیک‌ترین تومان است. تخفیف با قاعدهٔ nearest integer محاسبه و original صفر تخفیف صفر می‌دهد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ دستور صریح Phase 08.
- **PRICE-017 — APPROVED:** نرخ کودک، min_age و max_age را به‌عنوان Snapshot ذخیره می‌کند؛ بازهٔ اصلی را می‌توان بعداً ویرایش یا حذف کرد، بدون تغییر Snapshot. حذف range مقدار FK را null می‌کند و اعداد Snapshot را حفظ می‌کند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش C؛ دستور صریح Phase 08.
- **PRICE-018 — APPROVED (تصمیم فنی Phase 08):** سقف هر مبلغ ۹٬۰۰۰٬۰۰۰٬۰۰۰٬۰۰۰٬۰۰۰ تومان است؛ با integer signed PHP، سقف محاسبهٔ تخفیف ×۱۰۰ و جمع ۶۰ شب در محدودهٔ امن می‌ماند. ستون DB از BIGINT UNSIGNED استفاده می‌کند. **مرجع:** مجوز فنی Phase 08، بندهای ظرفیت و جلوگیری از overflow.

## ۷. نظرات هتل و مقاله

- **REVIEW-001 — APPROVED:** ثبت نظر هتل و مقاله عمومی و بدون عضویت یا رزرو قبلی است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-002 — APPROVED:** ثبت جدید نام، موبایل، متن نظر و امتیاز صحیح 1 تا 5 می‌طلبد؛ ایمیل اختیاری است. موبایل E.164، بدون OTP و بدون ادعای تأیید مالکیت است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-003 — APPROVED:** متن ساده با newline و emoji مجاز است؛ HTML، عنوان، امتیاز جزئی، نقاط قوت/ضعف، عکس، تاریخ اقامت و نوع سفر در محدوده نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-004 — APPROVED:** سه وضعیت pending/approved/rejected وجود دارد و نظر جدید pending است؛ تأیید پیش از انتشار لازم است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-005 — APPROVED:** مدیر هر سه وضعیت را مستقیم تغییر می‌دهد، دلیل رد ثبت نمی‌کند، نام/متن/امتیاز را ویرایش می‌کند اما موبایل/ایمیل را تغییر نمی‌دهد. ایجاد نظر از طرف مدیر و عملیات گروهی وجود ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-006 — APPROVED:** مدیر فهرست سراسری با فیلتر هتل/امتیاز/وضعیت/تاریخ و جستجوی نام/موبایل/متن دارد؛ موبایل دقیق نیز فیلتر می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-007 — APPROVED:** فقط approved عمومی است و میانگین فقط از approvedها از ۵ محاسبه می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-008 — APPROVED:** موبایل و ایمیل فقط در API مدیریت‌اند و در API عمومی هرگز افشا نمی‌شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-009 — APPROVED:** هر موبایل برای هر هتل یا مقاله حداکثر یک نظر در ۲۴ ساعت ثبت می‌کند؛ محدودیت بر اساس وضعیت نظر نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-010 — APPROVED:** نظر مقاله مستقل از نظر هتل ذخیره می‌شود اما قواعد REVIEW مشترک را رعایت می‌کند؛ ادغام اجباری جداول مصوب نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-011 — APPROVED:** مدیر پاسخ نظر را ایجاد/ویرایش/حذف می‌کند؛ پاسخ plain text است. مدیر نظر را hard delete می‌کند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش D؛ DECISIONS.md قبلی.
- **REVIEW-012 — APPROVED:** فهرست عمومی جدیدترین‌اول با ترتیب پایدار، فیلتر rating، مرتب‌سازی `newest`/`rating_asc`/`rating_desc` و صفحهٔ پیش‌فرض ۲۰ با سقف ۵۰ دارد؛ فقط نظرهای approved منتشر می‌شوند. میانگین فقط از approvedها، دو رقم اعشار، و در نبود آن‌ها null است؛ شمار نظرهای approved صفر است. **مرجع:** دستور صریح مالک Phase 09؛ HOTEL-API-MASTER-SPEC.md بخش D.
- **REVIEW-013 — APPROVED:** سقف قابل تنظیم سه ارسال معتبر در ساعت برای هر IP اعمال می‌شود. کلید IP به شکل HMAC و شمارندهٔ اتمیک در ذخیره‌سازی مشترک DB ثبت می‌شود؛ IP خام ذخیره نمی‌شود و رکوردهای منقضی پاک‌سازی زمان‌بندی‌شده دارند. **مرجع:** دستور صریح مالک Phase 09.
- **REVIEW-014 — APPROVED:** claim تکرار موبایل/محتوا در پنجرهٔ ۲۴ساعته با HMAC، قید یکتایی و انقضا در همان تراکنش ایجاد نظر ثبت می‌شود؛ claim پس از حذف نظر باقی می‌ماند و انقضای آن به‌صورت زمان‌بندی‌شده پاک می‌شود. **مرجع:** REVIEW-009 و دستور صریح مالک Phase 09.
- **REVIEW-015 — APPROVED:** سازوکار سبک ضدتکرار برای استفادهٔ مجدد در نظرات مقاله قابل استفاده باشد، بدون ایجاد پلتفرم عمومی review یا ساخت ماژول/جدول Article Review در Phase 09. **مرجع:** دستور صریح مالک Phase 09؛ اجرای مقاله متعلق به Phase 12 است.

## ۸. FAQ

- **FAQ-001 — APPROVED:** شش حوزه مستقل FAQ عبارت‌اند از هتل، مقاله، لندینگ، شهر، استان و عمومی سایت. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش E؛ DECISIONS.md قبلی.
- **FAQ-002 — APPROVED:** هر حوزه بانک مادر ثابت و سؤال اختصاصی دارد؛ جاذبه گردشگری و اتاق FAQ ندارند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش E؛ DECISIONS.md قبلی.
- **FAQ-003 — APPROVED:** سؤال و پاسخ کامل plain text هستند؛ HTML، placeholder، متغیر دلخواه و Template Engine وجود ندارند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش E؛ DECISIONS.md قبلی.
- **FAQ-004 — APPROVED:** مدیر مادرهای هر صفحه را انتخاب می‌کند؛ متن و ترتیب مادر مرکزی‌اند، فعال/غیرفعال‌شدن سراسری است و حذف مادر ارتباط‌هایش را حذف می‌کند. override متن یا ترتیب در صفحه نداریم. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش E؛ DECISIONS.md قبلی.
- **FAQ-005 — APPROVED:** سؤال‌های اختصاصی نامحدود، فعال/غیرفعال و مرتب‌سازی مستقل دارند. خروجی مادرهای فعال به ترتیب مرکزی و سپس اختصاصی‌های فعال به ترتیب خودشان است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش E؛ DECISIONS.md قبلی.
- داده آغازین بانک مادر FAQ در OPEN-003 از مالک دریافت می‌شود؛ رفتار شش‌حوزه‌ای این بخش قطعی است.

### ثبت فنی Phase 10

- **FAQ-006 — APPROVED (اجرای Phase 10 در محدوده تصمیمات FAQ-001 تا FAQ-005):** پیاده‌سازی از جدول‌های `faq_bank_items`, `faq_assignments` و `custom_faqs` با scopeهای Enum ثابت استفاده می‌کند. تخصیص مادر فقط با شناسه‌های متعلق به همان scope و جایگزینی تراکنشی انجام می‌شود؛ مالک‌های موجود Hotel/City/Province whitelist هستند و `site` شناسهٔ منطقی ثابت ۱ دارد. حذف والد با پاک‌سازی رابطه‌ها انجام می‌شود؛ مقاله و لندینگ تا ایجاد مدل‌های خودشان مالک قابل تخصیص نیستند. این ثبت، جزئیات اجرای فاز است و قرارداد پیشنهادی عمومی برای نام‌گذاری API یا schema در Master Spec را به تصمیم تجاری جدید تبدیل نمی‌کند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش E؛ دستور مصوب Phase 10؛ کد Phase 10.


## ۹. مقالات

- **ARTICLE-001 — APPROVED:** مقاله عنوان، slug، excerpt، محتوای HTML امن، تصویر شاخص، نویسنده، یک دسته‌بندی، وضعیت فعال/انتشار، SEO و FAQ دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.
- **ARTICLE-002 — APPROVED:** مقاله Tag ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.
- **ARTICLE-003 — APPROVED:** محتوای مقاله می‌تواند تصویر، لینک و GIF معتبر درون متن داشته باشد و رسانه با Media Library مدیریت شود. محدودیت مستقل GIF در Master Spec تعیین نشده؛ انتخاب اجرایی سقف ۴ MiB در PHASE-12-TECH-003 صرفاً فنی است و محدودیت رسانهٔ هتل به مقاله تعمیم داده نمی‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های F و N؛ PHASE-12-TECH-003.
- **ARTICLE-004 — APPROVED:** برای هر مقاله چند هتل منتخب مستقل از is_hunt قابل انتخاب‌اند و در انتهای مقاله نمایش داده می‌شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.
- **ARTICLE-005 — APPROVED:** برای هر مقاله چند لندینگ منتخب وجود دارد و API رابطه را برای استفاده در محتوای مقاله در اختیار Frontend می‌گذارد؛ محل embed به Frontend واگذار است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.
- **ARTICLE-006 — APPROVED:** نظرات مقاله مستقل از نظرات هتل ذخیره می‌شوند اما قواعد REVIEW مشترک را رعایت می‌کنند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.
- **ARTICLE-007 — APPROVED:** جستجوی مقاله مستقل است و انتخاب/ترتیب مقالات صفحه اصلی دستی است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.
- **ARTICLE-008 — PROPOSED:** قرارداد پایدار ID/slug برای دریافت رابطه و ترتیب دستی در طرح فنی آمده است؛ روش دقیق embed یا API جزئیات فنی‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش F؛ DECISIONS.md قبلی.

## ۱۰. لندینگ‌ها

- **LANDING-001 — APPROVED:** لندینگ عنوان، slug، excerpt، HTML، تصویر شاخص، دسته‌بندی مستقل، فعال/انتشار، SEO و FAQ دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش G؛ DECISIONS.md قبلی.
- **LANDING-002 — APPROVED:** برای لندینگ چند هتل دستی و مرتب‌شده قابل انتخاب است؛ فیلتر پویا ندارد و هتل منتخب اختیاری است. در خروجی فقط هتل عمومی واجد شرایط نمایش داده می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش G؛ DECISIONS.md قبلی.
- **LANDING-003 — APPROVED:** لندینگ می‌تواند دستی در مقاله و صفحه اصلی انتخاب شود و جستجوی مستقل دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش G؛ DECISIONS.md قبلی.
- **LANDING-004 — APPROVED:** نظر و Tag برای لندینگ وجود ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش G؛ DECISIONS.md قبلی.
- **LANDING-005 — PROPOSED:** نداشتن author برای لندینگ در جدول پیشنهادی دیتابیس آمده و تصمیم صریح محصول نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش G؛ DECISIONS.md قبلی.
- موارد محتوایی/انتشاری تصریح‌نشده در نیازمندی، طبق OPEN-005 پیش از طراحی همان فاز از سورس و نیاز Frontend استخراج شوند.

## ۱۱. جاذبه‌های گردشگری

- **ATTRACTION-001 — APPROVED:** جاذبه نام، slug، شهر (استان از رابطه شهر)، دسته‌بندی مستقل، توضیح کوتاه و HTML، آدرس، تصویر شاخص و گالری دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش H؛ DECISIONS.md قبلی.
- **ATTRACTION-002 — APPROVED:** جاذبه وضعیت فعال/انتشار، SEO، جستجوی مستقل و فیلتر شهر/استان/دسته دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش H؛ DECISIONS.md قبلی.
- **ATTRACTION-003 — APPROVED:** مدیر جاذبه‌های نزدیک را دستی به هتل مرتبط می‌کند و فاصله متعلق به رابطه هتل-جاذبه است؛ فاصله از خود جاذبه جداست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش H؛ DECISIONS.md قبلی.
- **ATTRACTION-004 — APPROVED:** فاصله خودکار، مسیریابی، نظر و FAQ جاذبه نداریم. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش H؛ DECISIONS.md قبلی.
- **ATTRACTION-005 — PROPOSED:** ذخیره فاصله به متر صحیح غیرمنفی و نمایش کیلومتر در Frontend پیشنهاد فنی است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش H؛ DECISIONS.md قبلی.
- **ATTRACTION-006 — PROPOSED:** حذف مختصات و نقشه برای جاذبه پیشنهاد سند است؛ H3 در منبع بی‌پاسخ مانده و این گزینه را نباید تأیید مالک معرفی کرد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش H؛ DECISIONS.md قبلی.
- وضعیت مختصات/نقشه attraction در OPEN-010 باز است؛ طرح جدول به‌تنهایی تصمیم محسوب نمی‌شود.

## ۱۲. SEO و Redirect

- **SEO-001 — APPROVED:** SEO مستقل برای هتل، مقاله، لندینگ، جاذبه، شهر، استان و صفحات ثابت شامل خانه، تماس و فهرست‌ها لازم است؛ مدیریت CMS محتوا برای صفحات ثابت لازم نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- **SEO-002 — APPROVED:** فیلدهای مفهومی meta_title، meta_description، canonical_url، is_indexable، is_followable، og_title، og_description و og_image اختیاری‌اند و در صورت نبود مقدار از داده صفحه fallback می‌گیرند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- **SEO-003 — APPROVED:** meta_keywords و محتوای چندزبانه نداریم. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- **SEO-004 — APPROVED:** تغییر slug باید آدرس قبلی را حفظ و به مقصد نهایی 301 هدایت کند؛ chain/loop و برخورد slug با مسیر قدیمی باید جلوگیری شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- **SEO-005 — APPROVED:** Backend داده مقصد redirect را ارائه می‌دهد و Frontend پاسخ HTTP 301 واقعی را اجرا می‌کند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- **SEO-006 — APPROVED:** JSON-LD دستی و rating/اطلاعات ساختگی نداریم؛ Schema.org باید از داده معتبر ساخته شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- **SEO-007 — APPROVED:** Sitemap خودکار با URL فرانت‌اند، lastmod، حذف محتوای unpublished/inactive/noindex و بازسازی/invalidation بعد تغییر لازم است. robots.txt به sitemap اشاره می‌کند و باید روی دامنه Frontend سرو شود؛ noindex جایگزین disallow نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.
- دامنه و محل نهایی sitemap/robots مطابق OPEN-007 مشخص می‌شود.
- **SEO-009 — PROPOSED:** ساختار جدول seo_metadata، static_pages، url_redirects و روش resolve مقصد در بخش فنی پیشنهاد شده، نه مصوب. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش I؛ DECISIONS.md قبلی.

## ۱۳. بنرها و استوری‌ها

- **PROMO-001 — APPROVED:** بنر فقط تصویری است، یک تصویر مشترک موبایل/دسکتاپ دارد، ویدیو نیست و عنوان مدیریتی، placement، لینک اختیاری، ترتیب، وضعیت فعال و شروع/پایان نمایش دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش J؛ DECISIONS.md قبلی.
- **PROMO-002 — APPROVED:** placement برای خانه، فهرست هتل و مقالات و جایگاه‌های مصوب مدیریت می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش J؛ DECISIONS.md قبلی.
- **PROMO-003 — APPROVED:** استوری فقط صفحه اصلی است؛ گروه دارای عنوان، کاور، ترتیب، وضعیت و بازه نمایش است و آیتم‌هایش تصویر یا ویدیو با ترتیب و لینک اختیاری‌اند. انقضای اجباری ۲۴ ساعته ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش J؛ DECISIONS.md قبلی.
- **PROMO-004 — APPROVED:** Media Library مدیریت رسانه را انجام می‌دهد؛ Backend زمان نمایش را کنترل می‌کند و پخش/انیمیشن بر عهده Frontend است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش J؛ DECISIONS.md قبلی.
- **PROMO-005 — APPROVED:** لینک داخلی یا خارجی فقط مسیر داخلی معتبر یا http/https است؛ javascript و data مجاز نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش J؛ DECISIONS.md قبلی.
- **PROMO-006 — PROPOSED:** شروع شامل و پایان غیرشامل، زمان‌های nullable، مدت نمایش تصویر، و schema گروه/آیتم پیشنهاد فنی‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش J؛ DECISIONS.md قبلی.
- حجم و فرمت GIF/ویدیوی استوری در محدودهٔ Phase 15 بررسی می‌شود؛ سقف گالری هتل به آن‌ها تعمیم نمی‌یابد.

## ۱۴. تنظیمات سایت و پیام‌های تماس

- **SITE-001 — APPROVED:** تنظیمات محتوایی شامل نام سایت، لوگو، favicon، یک شماره تماس ثابت، ایمیل، آدرس، ساعات کار، شبکه‌های اجتماعی، متن فوتر، کپی‌رایت و دامنه Frontend است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش K؛ DECISIONS.md قبلی.
- **SITE-002 — APPROVED:** تنظیمات سرور، DB و secret از API قابل مشاهده یا ویرایش نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش K؛ DECISIONS.md قبلی.
- **SITE-003 — APPROVED:** فرم تماس عمومی بدون عضویت، با نام/موبایل/موضوع/متن اجباری و ایمیل اختیاری است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش K؛ DECISIONS.md قبلی.
- **SITE-004 — APPROVED:** پیام ذخیره می‌شود؛ مدیر آن را می‌بیند، خوانده/نشده می‌کند یا حذف می‌کند. حذف خودکار، پاسخ SMS/email یا نمایش عمومی پیام وجود ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش K؛ DECISIONS.md قبلی.
- **SITE-005 — APPROVED:** درباره ما، قوانین و حریم خصوصی به‌عنوان CMS محتوا در این محدوده نیستند؛ SEO صفحات ثابت همچنان هست. Cache تنظیمات پس از تغییر باید invalidation شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش K؛ DECISIONS.md قبلی.
- **SITE-006 — PROPOSED:** singleton site_settings، ستون‌ها، media و الگوی cache invalidation مشخص‌شده در طرح دیتابیس صرفاً پیشنهاد فنی‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش K؛ DECISIONS.md قبلی.
- جزئیات نگهداری پیام و قراردادهای Frontend تصریح‌نشده در OPEN-005 بررسی می‌شود؛ پاک‌سازی خودکار مصوب نیست.

## ۱۵. آمار بازدید

- **VIEWS-001 — APPROVED:** آمار فقط برای مقالات بلاگ، با تعداد کل و تجمیع روزانه دائمی است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش L؛ DECISIONS.md قبلی.
- **VIEWS-002 — APPROVED:** بازدید یکتا، آمار هتل/لندینگ/جاذبه/صفحات دیگر، آمار عمومی، IP خام و رهگیری رفتار/هویت بازدیدکننده نداریم. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش L؛ DECISIONS.md قبلی.
- **VIEWS-003 — APPROVED:** مدیر گزارش روزانه/ماهانه/سالانه را از جمع شمارش‌های روزانه می‌گیرد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش L؛ DECISIONS.md قبلی.
- **VIEWS-004 — PROPOSED:** Frontend با POST مشاهده واقعی صفحه را ثبت کند، نه هر GET یا prefetch؛ شمارش اتمیک و throttle راهکارهای پیشنهادی‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش L؛ DECISIONS.md قبلی.
- **VIEWS-005 — PROPOSED:** جدول article_daily_views با یک ردیف برای مقاله/روز و increment اتمیک طرح دیتابیس است، نه نام schema مصوب. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش L؛ DECISIONS.md قبلی.
- تعریف رویداد «مشاهده واقعی» و throttle احتمالی در OPEN-008 بررسی می‌شود؛ رهگیری بازدیدکننده ممنوع است.

## ۱۶. صفحه اصلی و جستجو

- **HOME-001 — APPROVED:** یک API تجمیعی صفحه اصلی برای banners، stories، featured_cities، featured_hotels، latest_articles، featured_articles، featured_landings، faqs و seo وجود داشته باشد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- **HOME-002 — APPROVED:** مقالات و لندینگ‌های ویژه صفحه اصلی دستی انتخاب و مرتب می‌شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- **HOME-003 — APPROVED:** انتخاب شهر ویژه از فیلدهای موجود featured_homepage/homepage_sort_order؛ هتل ویژه از is_hunt؛ شهر ویژه بلاگ از featured_blog/blog_sort_order انجام می‌شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- **HOME-004 — APPROVED:** Autocomplete فقط برای نام هتل و شهر است؛ جستجوی بقیه بخش‌ها endpoint/منطق مستقل دارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- **HOME-005 — PROPOSED:** حداقل ۲ نویسه، حداکثر ۱۰ نتیجه از هر نوع، تطبیق دقیق/پیشوند قبل substring، یکسان‌سازی ی/ک عربی و فارسی و فاصله‌ها، و query parameter مشخص پیشنهاد فنی‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- **HOME-006 — PROPOSED:** Cache تجمیع با invalidation و TTL متناسب با تغییر زمان بنر/استوری و قیمت پیشنهاد فنی است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- **HOME-007 — PROPOSED:** سقف تعداد خروجی بخش‌های خانه، شکل دقیق Resource، فیلدهای خلاصه و ترتیب پیش‌فرضی که در قرارداد API پیشنهاد شده باید با سورس/Frontend منطبق شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش M؛ DECISIONS.md قبلی.
- محدودیت تعداد/رتبه‌بندی موردنیاز Frontend که در نیاز تصریح نشده در OPEN-005 تطبیق داده می‌شود؛ فقط نام شهر و هتل محدوده قطعی Autocomplete است.

## ۱۷. تصمیمات منفی و خارج از محدوده

- **OUT-001 — APPROVED:** رزرو آنلاین، پرداخت آنلاین، سبد خرید و مدیریت موجودی/ظرفیت قابل فروش. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-002 — APPROVED:** عضویت یا حساب عمومی، OTP و ادعای اثبات مالکیت موبایل. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-003 — APPROVED:** نقش دوم/مدیر محتوا/نویسنده جدید و چندمدیری. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-004 — APPROVED:** امکانات اختصاصی اتاق و انتقال امکانات هتل به اتاق. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-005 — APPROVED:** نوع تخت، فیلتر خیابان/منطقه/تخت، تماس مستقیم/سایت رسمی/شبکه اجتماعی/نقشه در صفحه هتل. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-006 — APPROVED:** Tag مقاله و نظر/FAQ برای لندینگ، جاذبه یا اتاق؛ FAQ جاذبه نیز وجود ندارد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-007 — APPROVED:** FAQ متغیر، placeholder، template engine، override مادر در صفحه. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-008 — APPROVED:** آمار unique visitor، آمار غیرمقاله، نمایش عمومی آمار، ذخیره IP خام و رهگیری کاربر. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-009 — APPROVED:** Audit Log و backup خودکار یا ماژول backup. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-010 — APPROVED:** CMS محتوای درباره‌ما/قوانین/حریم خصوصی، Postman Collection، JSON-LD دستی، meta_keywords و ترجمه محتوایی. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-011 — APPROVED:** فیلتر پویا هتل برای لندینگ، فاصله/مسیر خودکار جاذبه و الزام CAPTCHA/OTP یا محدودیت IP روزانه تصویب نشده‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.
- **OUT-012 — APPROVED:** جدول دسته‌بندی گالری موازی، فیلد موازی is_hunt و نوع تخت ایجاد نشوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بند ۲ و بخش‌های A تا N مرتبط؛ DECISIONS.md قبلی، تصمیمات صریحاً منفی.

## ۱۸. پیشنهادهای فنی تأییدنشده

این موارد پیشنهاد هستند و APPROVED نیستند؛ در اجرای فاز باید با سورس، Reference Style، داده و قرارداد Frontend تطبیق داده شوند و اگر نیاز به تصمیم مالک/تغییر schema دارند، مجوز لازم گرفته شود.

- **PROP-001 — PROPOSED:** نام و شکل جدول‌ها، ستون‌ها، FKها، indexها، uniqueها، typeها، حذف‌ها و timestamps در بخش ۴ سند جامع. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-002 — PROPOSED:** طرح جدول‌ها برای نرخ روزانه، بازه‌های سنی، FAQ، محتوا، SEO، redirect، promotion، site settings، contact، views و jobs. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-003 — PROPOSED:** endpointها، URIها، verbها، request/response و شکل API در بخش ۵ سند جامع؛ route موجود بدون تصمیم تغییر قرارداد حفظ شود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-004 — PROPOSED:** ساختار polymorphic FAQ، morph map و پاک‌سازی relationship در Service. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-005 — PROPOSED:** ثبت اتاق و حداقل یک پلن در transaction یا جلوگیری از انتشار اتاق ناقص. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-006 — PROPOSED:** snapshot سن کودک برای تاریخچه قیمت، غیرفعال‌سازی پلن سابقه‌دار به جای حذف، و first_priced_at. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-007 — PROPOSED:** مسیر media multipart مطابق PresentationMediaController/Media Library موجود. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-008 — PROPOSED:** صفحه‌بندی فهرست نظر ۲۰ با سقف ۵۰، ترتیب جدیدترین، count/average با دو رقم اعشار و null برای میانگین خالی. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-009 — PROPOSED:** throttle نظر سه درخواست در ساعت/IP، ذخیره TTL و کلید HMAC، lock/قید برای جلوگیری همزمان از ارسال تکراری. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-010 — PROPOSED:** فاصله attraction برحسب متر صحیح غیرمنفی و نمایش km در Frontend؛ حذف مختصات/نقشه attraction تا زمان تعیین تکلیف. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-011 — PROPOSED:** زمان آغاز نمایش شامل و پایان غیرشامل، مدت نمایش تصویر story، و زمان‌های nullable. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-012 — PROPOSED:** روش POST برای view، شمارش اتمیک و throttle. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-013 — PROPOSED:** رتبه‌بندی autocomplete، حداقل query، سقف نتیجه، normalize، search pattern، cache و invalidation. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-014 — PROPOSED:** API quote/calendar، نمایش total/average/daily_prices و ترتیب null-last؛ نمونه‌ها قرارداد پیشنهادی‌اند تا مطابق Resource واقعی فاز تأیید شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-015 — PROPOSED:** CRUD endpointهای FAQ، SEO، contact، homepage و سایر ماژول‌ها در جدول پیشنهادی API. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-016 — PROPOSED:** انتخاب Sanitizer و allowlist برای ماژول‌های آینده با توجه به نیاز هر فاز؛ در Phase 11، استفاده از Purify به‌طور مشخص برای Landing با مجوز فنی همان فاز انجام شد و این مورد تصمیم دائمی سراسری برای محتوای دیگر نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-017 — PROPOSED:** قیمت BIGINT UNSIGNED، تاریخ DATE، sort_order unsigned، Cache، طرح jobs و FK cascade/restrict مصداق‌های پیشنهادی در بخش schema هستند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.
- **PROP-018 — PROPOSED:** URL پایه سایت، query design، TTL و برنامه deployment، در حدی که فقط به‌صورت گزینه معماری در سند آمده‌اند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های ۴ تا ۸ و پیشنهادهای فنی A تا N.

## ۱۹. موارد باز واقعی

فهرست زیر فقط مواردی را نگه می‌دارد که تصمیم/داده یا بررسی محدود پیش از مرحله وابسته لازم دارند. نیازمندی‌های تجاری پاسخ‌داده‌شده دوباره باز نشده‌اند.

- **OPEN-001 — OPEN:** دادهٔ واقعی MySQL و migrationهای اعمال‌شده در محیط مالک مستقلاً بررسی نشده‌اند؛ پیش از اجرای Migrationهای جدید، schema واقعی و هر دادهٔ خارج از Snapshot مبنا باید read-only مقایسه شود. هیچ نرخ legacy در schema مبنا تعریف نشده است؛ Migration Phase 08 backfill یا حذف داده انجام نمی‌دهد. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.
- **OPEN-002 — SUPERSEDED:** وضعیت تصمیم throttle در REVIEW-013 روشن شد؛ سقف سه درخواست در ساعت برای IP طبق دستور صریح Phase 09 مصوب است. CAPTCHA/OTP و محدودیت روزانه IP همچنان خارج از محدوده‌اند. **مرجع:** دستور صریح مالک Phase 09.
- **OPEN-003 — OPEN:** مالک داده آغازین و ترتیب بانک مادر FAQ و فهرست نام/slug انواع هتل را فراهم کند؛ ساختارها و حوزه‌های مصوب تغییر نمی‌کنند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.
- **OPEN-005 — OPEN:** مواردی که A تا N درباره فیلدهای جزئی، قرارداد Frontend یا سیاست نگهداری پیام مشخص نکرده‌اند، قبل از طراحی همان ماژول با سورس و نیاز مصرف‌کننده تطبیق داده شوند؛ schema/API پیشنهادی بخش‌های ۴ و ۵ خودبه‌خود مصوب نیست. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.
- **OPEN-007 — OPEN:** دامنه Frontend و whitelist Production برای CORS و محل میزبانی sitemap/robots پس از انتخاب دامنه ثبت شوند. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.
- **OPEN-008 — OPEN:** اگر لازم باشد، رویداد دقیق «بازدید واقعی» و throttle ثبت بازدید مشخص شود؛ رهگیری هویت یا IP خام همچنان خارج محدوده است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.
- **OPEN-010 — OPEN:** سؤال H3 درباره مختصات/نقشه جاذبه در منبع بی‌پاسخ است؛ تا پاسخ مالک، نه افزودن مختصات و نه معرفی حذف آن به‌عنوان تصمیم مصوب مجاز است. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.
- **OPEN-011 — OPEN:** صحت runtime واقعی PHP 8.3، MySQL آزمایشی ایزوله، FFmpeg/FFprobe، Queue/jobs، Composer lock و ابزارهای تست/Swagger راستی‌آزمایی شود؛ این محدودیت محیط/اجراست، نه تصمیم تجاری. **مرجع:** HOTEL-API-MASTER-SPEC.md، بخش‌های B تا N و بند ۸؛ DECISIONS.md قبلی، موارد باز.

## ۲۰. تاریخچه تصمیمات جایگزین‌شده و تصمیمات مختص فازهای گذشته

- **OPEN-006 — SUPERSEDED:** جزئیات Snapshot سن و رفتار FK در PRICE-017 پیاده‌سازی و ثبت شد؛ تصمیم schema جدیدی باز نمانده است.
- **OPEN-009 — SUPERSEDED:** رفتار original صفر و گردکردن درصد در PRICE-004/016 و دستور Phase 08 تثبیت شد.


- **OPEN-004 — SUPERSEDED:** سقف و فرمت GIF مقاله در Phase 12 با انتخاب فنی ۴ MiB در PHASE-12-TECH-003 تعیین شد؛ این مقدار تصمیم تجاری نیست.

### تصمیمات جایگزین‌شده
- **OPEN-002 — SUPERSEDED:** پیشنهاد پیشین throttle اکنون با REVIEW-013 تعیین تکلیف شده است.

- **AUTH-OLD-001 — SUPERSEDED:** تصمیم قبلی مبنی بر sanctum.expiration=null و نگه‌داشتن Token بدون انقضای عمومی تا تعیین نظر مالک، با AUTH-002 جایگزین شد: Token مدیریتی ۳۰ روزه و قابل تنظیم. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **AUTH-OLD-002 — SUPERSEDED:** تصمیم Phase 05 مبنی بر بازماندن سیاست تغییر گذرواژهٔ مدیر تا اعلام نظر مالک، با AUTH-015 تعیین تکلیف شد: endpoint و جریان تغییر گذرواژه لازم نیستند. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیمات Phase 01 و Phase 06؛ آخرین دستور مالک Phase 06.2.
- **ROOM-OLD-001 — SUPERSEDED:** یادداشت قبلی می‌گفت تعداد و نوع تخت برای ثبت/نمایش باشد؛ تصمیم B اکنون فقط تعداد تخت اختیاری را می‌پذیرد و نوع تخت را رد می‌کند. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **REVIEW-OLD-001 — SUPERSEDED:** نظرهای pending و boolean is_approved قدیمی دیگر مدل هدف کامل نیست؛ سه وضعیت pending/approved/rejected و تأیید پیش از انتشار طبق REVIEW-004 جاری است. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **REVIEW-OLD-002 — SUPERSEDED:** سؤال قبلی اینکه وضعیت boolean کافی است یا rejected اضافه شود، با سه وضعیت مصوب حل شده است. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **FAQ-OLD-001 — SUPERSEDED:** محدودکردن FAQ به هتل و دو گونه مادر/اختصاصی، به FAQ شش حوزه‌ای با همان دو گونه گسترش یافت؛ FAQ اتاق و جاذبه همچنان خارج محدوده است. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **ARTICLE-OLD-001 — SUPERSEDED:** عدم تأیید GIF اختصاصی مقاله با تصمیم F که GIF معتبر در محتوای مقاله را مجاز می‌کند جایگزین شد؛ محدودیت رسانه هنوز OPEN است. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **SEO-OLD-001 — SUPERSEDED:** منع قدیمی Swagger/OpenAPI لغو شد؛ استفاده از L5-Swagger و OpenAPI 3.1 مصوب است. مستند route Markdown همچنان الزامی و Postman خارج محدوده است. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **HOTEL-OLD-001 — SUPERSEDED:** «is_hunt و هتل ویژه» که قبلاً مورد باز معرفی می‌شد، با HOTEL-004 و HOTEL-014 بسته شد. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.
- **OUT-OLD-001 — SUPERSEDED:** عبارت قدیمی «فیلد موازی is_hunt پیش از روشن شدن معنا اضافه نشود» اکنون به منع دائمی فیلد موازی تبدیل شده؛ معنای خود is_hunt دیگر مبهم نیست. **مرجع:** DECISIONS.md نسخه پیشین، بخش‌های تصمیم‌های قطعی/موارد باز/تصمیمات Phase 01 و Phase 06؛ HOTEL-API-MASTER-SPEC.md، بخش‌های مرتبط.

### تصمیمات معتبر قبلی که حفظ شده‌اند

- محدودیت‌های API، معماری، Resourceها، JSON errors، مستندسازی routeها، امنیت پاسخ‌ها و حفظ قراردادهای پروژه در ARCH-001 تا ARCH-015 استمرار دارند.
- یک مدیر، ساختار role/permission موجود، عدم role assignment از API، مدیریت نشست Sanctum، hash گذرواژه و حداقل ۱۲ نویسه، حفظ API مدیریت کاربر عادی و توقف برای مجوز حذف/غیرفعال‌سازی در AUTH ثبت شده‌اند.
- فقط هتل فعال و منتشرشده عمومی است؛ is_hunt همان هتل ویژه، فیلترهای مجاز و نبود تماس/نقشه در صفحه هتل در HOTEL ثبت شده‌اند.
- قیمت پایه نمایشی، عدم اثر قیمت کودک/نفر اضافه بر جمع، گالری موجود، عدم FAQ پویا، روابط چند هتل/لندینگ برای مقاله، استوری تصویری/ویدیویی و نبود Audit Log همچنان حفظ‌اند.
- نیازهای roadmap مانند استان، نوع هتل، قیمت تقویمی، مقاله، FAQ، لندینگ، جاذبه، SEO، بنر، تماس، views، autocomplete، homepage، sitemap/robots حذف نشده‌اند؛ قرارگرفتن در roadmap به معنای پیاده‌سازی نیست.
- الزامات دقیق Phase 06 درباره province/city/type/hotel، نام و توضیح، star_rating، تاریخ شمسی، رسانه featured_image/intro_video و اندازه‌های آن حفظ شده‌اند؛ Migration روی دیتابیس از آن مستفاد نمی‌شود.
- سابقه Phase 01: مجوز آن مرحله فقط امنیت آپلود رسانه، تست مربوط و مستندسازی بود؛ Migration، schema، پکیج، Composer، Laravel، نسخه PHP، Role/Permission و دیتابیس اصلی خارج محدوده آن مجوز بودند. این مجوز موقت است و به این فاز یا فازهای بعدی تسری ندارد.
- سند جامع هم گزارش مالک از اجرای Migration فاز 06 و موفقیت Swagger/تست‌های Local را دارد و هم یادداشت Phase 06 مبنی بر اجرا نشدن Migration روی دیتابیس؛ این دو گزاره تاریخی متعارض‌اند و هیچ‌کدام وضعیت امروز را ثابت نمی‌کنند. وضعیت محیط و اجرا در CURRENT-PROJECT-AUDIT.md نیز snapshot تاریخی است، نه نتیجه امروز.


## سوابق اجرایی Phase 11 (تصمیم فنی مختص فاز، نه تصمیم تجاری جدید)

- **PHASE-11-TECH-001 — ثبت اجرا:** Landing و LandingCategory با دسته‌بندی مستقل، انتشار با `is_active`/`published_at`، انتخاب دستی هتل و collection رسانه مطابق نیازهای مصوب ساخته شدند. **وضعیت:** اجرای فاز؛ هیچ نیازمندی تجاری تازه‌ای تصویب نمی‌کند. **مرجع:** HOTEL-API-MASTER-SPEC.md بخش‌های G، E، I و M؛ دستور Phase 11.
- **PHASE-11-TECH-002 — ثبت اجرا:** محتوای HTML با Stevebauman Purify و allowlist محدود پاک‌سازی می‌شود؛ وابستگی `stevebauman/purify` افزوده شد چون sanitizer موجودی در پروژه یافت نشد. **وضعیت:** انتخاب پیاده‌سازی در محدوده مجوز فنی Phase 11؛ وابستگی runtime بدون اجرای Composer تأیید نشده است.
- **PHASE-11-TECH-003 — ثبت اجرا:** slug قبلی در `landing_slug_histories` حفظ می‌شود؛ endpoint ریدایرکت/SEO مشترک اضافه نشده و به Phase 14 واگذار است. FAQ از owner scope موجود `landing` استفاده می‌کند؛ اتصال Article و Homepage API به Phase 12 و 17 موکول است. **وضعیت:** اجرای فاز.


## سوابق اجرایی Phase 12 — تصمیمات فنی مختص فاز، نه تصمیمات تجاری جدید

- **PHASE-12-TECH-001 — ثبت اجرا:** Article، دستهٔ مستقل، تاریخچهٔ slug، روابط مرتب `article_hotel` و `article_landing` و جدول مستقل `article_reviews` پیاده‌سازی شدند؛ انتخاب نام‌ها/ستون‌ها/FK جزئیات فنی این فازند و تصمیم تجاری جدید نیستند. SEO schema و Redirect کامل همچنان برای Phase 14 باقی است. **مرجع:** HOTEL-API-MASTER-SPEC.md بخش F و دستور Phase 12.
- **PHASE-12-TECH-002 — ثبت اجرا:** پاک‌سازی HTML از Purify موجود با allowlist Article استفاده می‌کند. image در HTML فقط وقتی حفظ می‌شود که URL متعلق به collection `content` همان Article باشد؛ برای نبود DOMDocument، حذف امن image انتخاب شده است. **مرجع:** ARTICLE-001/003 و دستور Phase 12.
- **PHASE-12-TECH-003 — ثبت اجرا:** GIF در collection رسانهٔ محتوای Article با اعتبارسنجی محتوای واقعی و سقف فنی ۴ MiB پذیرفته می‌شود؛ مقدار از سقف مشترک تصویر `ValidMediaUpload` گرفته شده است. این انتخاب فنی محدود به اجراست، تصمیم تجاری جدید نیست. **مرجع:** ARTICLE-003؛ دستور Phase 12 درباره انتخاب سقف در نبود مقدار مستقل مصوب.
- **PHASE-12-TECH-004 — ثبت اجرا:** نظرات مقاله در جدول مستقل هستند و از `ReviewSubmissionService` مشترک Phase 09 با `reviewable_type=article` استفاده می‌کنند؛ HMAC، dedupe موبایل و rate limit IP خام ذخیره نمی‌کنند. **مرجع:** REVIEW-001 تا REVIEW-015 و دستور Phase 12.
- **PHASE-12-TECH-005 — ثبت اجرا:** FAQ مقاله از scope و owner whitelist موجود استفاده می‌کند؛ bank و custom FAQ در زیرساخت مشترک باقی می‌مانند. API کامل Homepage، view analytics، SEO/Redirect و embed template اضافه نشدند. **مرجع:** FAQ-001 تا FAQ-006، HOTEL-API-MASTER-SPEC.md بخش‌های F/L/M و دستور Phase 12.


## سوابق اجرایی Phase 13 — جزئیات فنی، نه تصمیم تجاری جدید

- **PHASE-13-TECH-001 — ثبت اجرا:** ساختار `attraction_categories`, `attractions`, `attraction_slug_histories`, و `attraction_hotel` افزایشی تعریف شد؛ `city_id` مرجع شهر و استان از رابطهٔ City استخراج می‌شود. کلیدهای خارجی شهر/دسته restrict و pivotهای مالک cascade هستند. **وضعیت:** جزئیات اجرایی Phase 13؛ migration اجرا نشده است.
- **PHASE-13-TECH-002 — ثبت اجرا:** از Purify allowlist موجود استفاده شد؛ تصاویر درون HTML جاذبه حذف می‌شوند، زیرا جاذبه collection محتوای درون‌متنی ندارد. featured image و gallery از collectionهای مجزای Spatie استفاده می‌کنند و upload به JPEG/PNG/WebP، محتوای واقعی فایل و سقف مشترک `ValidMediaUpload` محدود است.
- **PHASE-13-TECH-003 — ثبت اجرا:** مسیر جایگزینی روابط از `PUT /api/v1/admin/hotels/{hotel}/attractions` انتخاب شد؛ payload کامل شامل `attraction_id` و `distance_meters` است. فاصله از مدیر دریافت می‌شود، به متر صحیح نامنفی نگهداری و همراه sort_order در transaction جایگزین می‌شود. محاسبه/نقشه وجود ندارد.
- **PHASE-13-TECH-004 — ثبت اجرا:** public list از `AttractionListResource` و جزئیات از `AttractionResource` استفاده می‌کنند؛ Hotel detail فقط جاذبه‌های عمومی را در `nearby_attractions` می‌دهد. `OPEN-010` همچنان باز و بدون تغییر است.

### تصمیم مالک — تولید لحظه‌ای Sitemap و Robots

**APPROVED:** Sitemap و Robots با هر درخواست HTTP از داده فعلی تولید می‌شوند و به Snapshot، Scheduler، Queue، Cache یا فایل ذخیره‌شده وابسته نیستند. خروجی بیش از محدودیت یک Sitemap باید خطای کنترل‌شده بدهد؛ Sitemap Index در این مرحله لازم نیست. OPEN-007 برای دامنه و استقرار همچنان باز است. مرجع: دستور صریح مالک در Phase 18.

## Phase 22.1 — چرخه عمر پوستر ویدیوی معرفی (APPROVED)

مطابق دستور صریح مالک پروژه در Phase 22.1، پوستر اختیاری فقط برای هتل دارای ویدیوی معرفی قابل ثبت است. حذف یا جایگزینی موفق ویدیو پوستر قبلی را نیز حذف می‌کند؛ شکست جایگزینی نباید رسانه‌های قبلی را از بین ببرد. تغییر یا حذف پوستر ویدیو را تغییر نمی‌دهد. این تصمیم جایگزین استقلال چرخه عمر در Phase 22 است؛ دو مجموعهٔ Media Library حفظ می‌شوند.

- **AUTH-016 — APPROVED (Phase 23):** فقط حساب اصلی ایجادشده توسط Seeder می‌تواند وارد شود و مدیریت را انجام دهد؛ صرف نقش admin کافی نیست. Route ایجاد کاربر حذف، کد داخلی و Routeهای خواندن/ویرایش حفظ شوند. تغییر گذرواژه خود مدیر اصلی با رمز فعلی، تأیید و ابطال تمامی توکن‌ها مجاز است؛ ثبت‌نام، بازیابی، OTP و تغییر رمز سایر حساب‌ها ممنوع. مرجع: دستور صریح مالک Phase 23.
- **HOTEL-FOOD-MENU — APPROVED (Phase 23):** متن اختیاری و nullable food_menu مستقل از Meal Plan و قیمت‌گذاری در ایجاد، ویرایش و نمایش جزئیات هتل ارائه شود.

## Phase 24 — تصمیم صریح مالک (APPROVED)

## Phase 24 — وعده‌های غذایی و زبان فارسی API

- مقادیر معتبر: `breakfast` (با صبحانه)، `breakfast_lunch` (با صبحانه و ناهار)، `full_board` (با سه وعده غذایی)، `room_only` (بدون وعده غذایی)، `half_board` (نیم‌برد)، `all_inclusive` (آل اینکلوسیو).
- تنها مقدار جدید `breakfast_lunch` است. انواع قبلی، شناسه‌ها، ارتباط اتاق و وعده و تمام قیمت‌ها حفظ شده‌اند. ستون موجود رشته‌ای است؛ Migration یا Backfill لازم نیست.
- پیام‌های تولیدشده توسط API به فارسی ارائه می‌شوند، مستقل از Accept-Language. کلیدهای JSON، مقدارهای Enum، شناسه‌ها، URL، وضعیت HTTP و فیلدهای خطا بدون تغییر هستند. محتوای ثبت‌شده کاربران ترجمه نمی‌شود.
