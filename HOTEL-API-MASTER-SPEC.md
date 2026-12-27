# سند جامع نیازمندی‌ها و معماری Hotel API

نسخه 1.0 — ۱۴ بخش A تا N — 2026-12-05

**وضعیت:** نیازمندی‌های تجاری جمع‌بندی شده؛ طراحی فنی پیشنهادی برای تأیید مالک؛ مجوز اجرا نیست. این سند مستقل برای انتقال زمینه پروژه به هر دستیار هوش مصنوعی تهیه شده است. هیچ پرامپت اجرایی Codex، تغییر سورس یا migration اجرا نشده است.

## ۱. شیوه استفاده و تقدم منابع

- مخزن: https://github.com/ahmaddehestani/hotel-api ، شاخه master. مبنای بررسی ایستا: `hotel-api-master.zip` با شناسه آرشیو `a7fbbdbda63c6be90f2cd3ac3499f50713173c66`، مورخ 2026-12-02. نسخه Local ممکن است جدیدتر باشد.
- تصمیمات صریح مالک در این سند بر تصمیمات متعارض قدیمی اولویت دارند. بخش‌های «طرح فنی» پیشنهاد معمارند، نه گزارش پیاده‌سازی یا مجوز تغییر DB. موارد باز در انتهای سند مشخص شده‌اند.
- پیش از کار، نسخه واقعی Local، `DECISIONS.md`، `IMPLEMENTATION-STATUS.md`، `REFERENCE-STYLE.md`، `docs/API.md`، `docs/API-CONVENTIONS.md` و مستند route مرتبط را بخوانید. اختلاف را گزارش کنید؛ ادعای اجرای تست یا بررسی فایل بدون انجام واقعی ممنوع است.
- سؤال تکراری نپرسید؛ فقط ابهام تجاری مؤثر یا مانع واقعی را مطرح کنید. تصمیمات فنی معمول را با رعایت سبک پروژه بگیرید و گزارش دهید.
- هر تغییر schema، نصب پکیج، تغییر وابستگی یا نقش‌ها نیازمند تأیید مالک است. هیچ commit/push خودکار؛ push فقط با اجازه صریح. هیچ عملیات مخرب یا migration روی DB اصلی بدون مجوز. مالک پشتیبان‌گیری نمی‌خواهد؛ ریسک از دست رفتن داده را گزارش کنید و برای رفع آن خودسرانه ماژول backup نسازید.

## ۲. هدف و محدوده

سایت معرفی و جستجوی هتل و قیمت اقامت، بلاگ، لندینگ و گردشگری. رزرو فقط با تماس با مجموعه؛ نه رزرو آنلاین، نه پرداخت، نه مدیریت موجودی/ظرفیت قابل فروش، نه سبد خرید. ظرفیت اتاق فقط مشخصه نمایشی است. Laravel API خالص؛ فرانت‌اند و داشبورد UI خارج از محدوده. تک‌زبانه، بدون ترجمه محتوا. یک مدیر؛ کاربران عمومی حساب ندارند. شماره تماس مستقیم، سایت رسمی، شبکه اجتماعی و نقشه هتل لازم نیست. اطلاعات تماس مجموعه مستقل است.

## A. محیط توسعه و قرارداد معماری

- Laravel 13، PHP هدف 8.3، MySQL؛ نسخه دقیق Local برای مالک مهم نیست، سرور هنوز انتخاب نشده. Composer lock موجود را حفظ کنید. بررسی واقعی lock: Laravel v13.45.0 با require PHP ^8.3، PHPUnit 12.5.45 با >=8.3، platform.php=8.3.0؛ سازگاری runtime هنوز اثبات نشده. از روی نام نسخه حکم به ناسازگاری ندهید.
- Sanctum Bearer، Spatie Permission، Media Library، Query Builder، L5-Swagger 12 / OpenAPI 3.1 با PHP Attributes. File Cache، Local Storage، Database Queue هدف (فعلاً sync در config). جدول jobs در فهرست migration آرشیو دیده نشد؛ بررسی و مجوز schema لازم است.
- `/api/v1`، Controller عمومی و Admin جدا، `ApiBaseController`، `ApiFormRequest`، Eloquent، Service Layer برای منطق تجاری جدید، Resource/Collection و `whenLoaded` برای خروجی؛ Exception Handler و Middleware موجود. کد سالم صرفاً برای سبک بازنویسی نشود؛ Repository اجباری تازه یا معماری موازی نسازید. کلاس‌ها PascalCase، متدها camelCase، DB snake_case، UTF-8/LF/چهار فاصله.
- پاسخ موفق `{data,message}`؛ لیست صفحه‌بندی `{data,links,meta,message}`؛ ایجاد 201، معمولاً خواندن/ویرایش/حذف 200 (حذف data آرایه خالی). خطاهای API حتی بدون Accept JSON؛ 422 با message/errors، سایر خطاها message عمومی، حفظ status/header؛ error_code موازی اضافه نشود. pagination موجود حفظ شود؛ پیش‌فرض قابل تنظیم 20 و سقف عمومی موجود 100 مگر قرارداد اختصاصی.
- مستندات و پرامپت فارسی، کامنت کد انگلیسی؛ پیام‌های API مطابق سبک فعلی. هر route صفحه مستقل Markdown و Swagger مطابق Resource واقعی؛ Postman و Audit Log نداریم. AGENTS.md برای قواعد دائمی ایجاد شود پس از تأیید مرحله مربوط.
- قبل هر فاز بررسی سورس و وضعیت git؛ پس از فاز گزارش مستقل فایل‌های تغییرکرده، تست واقعی و نتیجه، به‌روزرسانی تصمیمات/وضعیت و مستندات. یک پرامپت کامل برای هر فاز پس از تأیید نهایی طرح؛ اکنون هیچ پرامپتی نوشته نشود. فاز 06.2 قبلاً به تعویق افتاده است.
- مالک اجرای migration فاز 06 و موفقیت Swagger و تست‌ها پس از اصلاحات Local را گزارش کرده؛ این گزارش جای اجرای مستقل را نمی‌گیرد. دسترسی Codex به PHP/Composer/Artisan/PHPUnit، DB آزمایشی MySQL، ffmpeg/ffprobe هنوز باید بررسی شود. composer install با اجازه. تست‌ها SQLite حافظه‌ای، storage موقت و سرویس‌های خارجی fake؛ هیچ اتصال DB اصلی.

## ۳. مبنای واقعی سورس (بررسی ایستا)

فایل‌های بررسی‌شده: DECISIONS، IMPLEMENTATION-STATUS، REFERENCE-STYLE، composer.json/lock، routes/api/v1.php، migrationهای هتل/اتاق/نظر/استان/نوع/شهر، docs/API-CONVENTIONS.md، فهرست Model و Feature Test و config/sanctum.php و queue.php. اجرای PHP، DB و تست انجام نشده است.

- مدل‌های موجود: User, Province, City, Street, HotelType, Hotel, Room, RoomMealPlan, Amenity, AmenityCategory, GalleryCategory, GalleryMedia, HotelPolicy, HotelReview. استان و نوع هتل واقعاً migration و route دارند؛ سطرهای قدیمی NOT_IMPLEMENTED در گزارش وضعیت منسوخ‌اند. مدل‌های محتوا/FAQ/قیمت/SEO/بنر/استوری/تماس/آمار در فهرست مدل‌ها وجود ندارند.
- route عمومی فعلی: health، cities/detail/streets، provinces/cities، hotel-types، amenities/categories، hotels/detail/reviews GET. route عمومی POST نظر و جزئیات مستقل اتاق در فایل فعلی نیست. مدیریت auth/session/user، داده پایه، هتل، اتاق، وعده، امکانات، گالری، قوانین و بررسی نظر وجود دارد. مسیرهای امکانات اتاق موجودند ولی تصمیم B حذف آن‌هاست.
- rooms فعلی: hotel_id,name,description,base_capacity,extra_capacity؛ index hotel/name غیر unique. room_meal_plans: room_id,name,description، unique room/name. hotel_reviews: hotel_id,author_name,rating,body,is_approved,manager_reply,manager_replied_at؛ بدون mobile/email/status سه‌گانه. مهاجرت داده نیازمند طرح مصوب.
- hotels فعلی: city_id,street_id,hotel_type_id,name,full_name,slug,description,short_description,star_rating,address,year_built,year_renovated,floor_count,total_rooms,check_in_time,check_out_time,sort_order,is_hunt,is_active,is_published. شهر دارای province_id و توضیحات و پرچم/ترتیب featured_homepage و featured_blog. استان name/slug/description/sort_order؛ نوع هتل name/slug/is_active/sort_order. رسانه شاخص شهر/استان/هتل و ویدیوی هتل route دارند. داده پایه و گالری موجود حفظ شوند.
- Service موجود UserSessionService؛ منطق جدید در Serviceها. Sanctum expiration فعلی null؛ queue sync. مدیریت کاربر عادی فعلی وجود دارد؛ تصمیم جدید یک مدیر و عدم عضویت عمومی است، حذف مسیر سالم بدون تأیید ممنوع.
- تست‌های موجود شامل AdminAuthenticationTest، AdminUserSessionManagementTest، GeographyApiTest، GeographyHotelMasterDataApiTest، HotelApiTest، HotelRoomApiTest، HotelReviewApiTest، HotelPolicyApiTest، AmenityApiTest، HotelGalleryUploadSecurityTest، SwaggerDocumentationTest و تست قرارداد/validation است. گزارش قدیمی 63 تست/3 skipped را نباید نتیجه نسخه امروز دانست؛ تست ویدیو واقعی و runtime PHP هدف را بررسی کنید.

## B. اتاق و وعده غذایی

- نام یکتا در هر هتل، توضیح، ظرفیت پایه و اضافه، تعداد تخت اختیاری؛ نوع تخت مطلقاً ندارد. تصویر شاخص مستقل اتاق؛ بدون گالری، متراژ، توضیح کوتاه، ویدیو، بالکن/ویو، FAQ، امکانات اتاق یا فیلتر تخت. امکانات هتل مستقل حفظ شود.
- فعال/غیرفعال و ترتیب در هر هتل؛ جزئیات عمومی مستقل اتاق با ID، بدون slug/SEO صفحه مستقل. فقط اتاق فعال در هتل فعال و منتشرشده. اتاق دارای سابقه قیمت حتی پس از حذف تمام نرخ‌ها hard delete نشود، غیرفعال شود.
- انواع وعده با PHP backed enum مرکزی و تغییر از طریق کد، نه جدول قابل CRUD؛ بدون وعده نیز نوع مستقل است. هر اتاق حداقل یک پلن، هر نوع فقط یک‌بار در اتاق؛ هر پلن وضعیت و ترتیب مستقل، بدون توضیح اختصاصی. فهرست دقیق enum با داده موجود تطبیق داده شود؛ نمونه breakfast/full_board/room_only صرفاً مثال است.
- هر ترکیب اتاق و وعده یک ردیف نمایشی مستقل (دو تخته صبحانه 700 و دو تخته فول‌برد 900)، اما رکورد اتاق تکرار نشود. شناسه room_id و room_meal_plan_id، مشخصات/تصویر مشترک اتاق. طرح فنی: ایجاد اتاق و حداقل یک پلن در transaction یا حفظ وضعیت غیرقابل انتشار تا تکمیل؛ پیشنهاد اول برای ایجاد جدید. آخرین پلن فعال حذف/غیرفعال نشود مگر اتاق غیرفعال و سیاست مالک رعایت شود.

## C. قیمت‌گذاری — قواعد قطعی

- تومان عدد صحیح، تاریخ میلادی YYYY-MM-DD در DB/API، تبدیل شمسی در فرانت‌اند، مرز روز Asia/Tehran. هر قیمت برای یک اتاق/پلن/شب است. base_price اختیاری مستقل هر پلن فقط نمایشی؛ جایگزین نرخ تقویمی نیست.
- هر روز original_price و final_price؛ original >= final >= 0. تخفیف فقط قیمت اصلی، درصد محاسبه و گرد به نزدیک‌ترین عدد صحیح؛ original=0 => درصد صفر (پیشنهاد فنی). صفر معتبر و متفاوت از null/نبود نرخ. قیمت کودک و نفر اضافه اختیاری، صفر مجاز، به ازای هر نفر/شب، فقط نمایش و هرگز جمع اقامت را تغییر نمی‌دهد.
- بازه‌های سنی کودک در سطح هتل، چند بازه بدون همپوشانی، سن کامل و دو سر شامل (0–2،3–6). ویرایش/حذف بازه حتی با سابقه قیمت مجاز؛ طرح فنی snapshot سن در قیمت کودک برای حفظ تاریخچه.
- ایجاد/ویرایش/حذف قیمت گذشته ممنوع؛ امروز مجاز. ثبت تک روز یا bulk بازه حداکثر 365 روز تقویمی با انتخاب روزهای هفته؛ نه تاریخ‌های پراکنده دلخواه، نه چند اتاق/پلن همزمان، نه افزایش/کاهش نسبی، نه غیرفعال‌کردن نرخ بدون حذف. overwrite مجاز؛ فقط فیلدهای ارسال‌شده تغییر کنند، omitted حفظ، null صریح برای اختیاری‌ها پاک‌کننده؛ رکورد جدید نیازمند قیمت‌های اصلی معتبر. حذف گروهی مجاز. عملیات اتمیک و اعتبارسنجی نتیجه نهایی هر ردیف.
- استعلام ورود/خروج، checkout خارج از جمع، حداکثر 60 شب، تاریخ گذشته ممنوع، مجموع final_price همان پلن در تمام شب‌ها. اگر یک شب فاقد نرخ باشد total=null؛ هیچ fallback و پیام تماس از backend لازم نیست. جزئیات هر شب و تقویم عمومی مستقل پلن ارائه شود. average nightly نزدیک‌ترین تومان؛ پیشنهاد مقایسه فیلتر با مقدار دقیق قبل از گرد کردن.
- لیست هتل بدون تاریخ: کمترین base_price پلن‌های فعال؛ با تاریخ: ارزان‌ترین پلن واحد با پوشش تمام شب‌ها، معیار نمایش/فیلتر قیمت میانگین شبانه؛ total جدا. فیلتر min/max بدون تاریخ بر base و با تاریخ بر average. فیلتر وعده و قیمت باید روی همان پلن اعمال شوند. هتل فاقد وعده انتخابی حذف کامل؛ هتل دارای وعده ولی قیمت نامعلوم در انتهای همه sortها حتی با فیلتر قیمت باقی بماند. قیمت معلوم خارج بازه حذف شود. sort asc/desc قیمت، null همیشه آخر، tie-break پایدار. پیشنهاد: اگر چند پلن وجود دارد، ابتدا پلن‌های واجد فیلتر را تعیین و کمترین قیمت همان مجموعه را نمایش دهید؛ هتل با قیمت معلوم خارج بازه صرفاً به دلیل پلن بی‌قیمت وارد نشود.
- هتل عمومی فقط is_active و is_published؛ is_hunt همان هتل ویژه. فیلتر شهر، نوع، ستاره، وعده و قیمت؛ نه خیابان/منطقه/تخت. خیابان به عنوان داده موجود حذف نشود.

## D. نظرات هتل و قواعد مشترک مقاله

- مهمان بدون عضویت یا رزرو قبلی: نام، موبایل، متن، امتیاز صحیح 1..5 اجباری؛ ایمیل اختیاری. موبایل بین‌المللی E.164؛ بدون OTP و ادعای تأیید مالکیت. متن ساده با ایموجی/newline، بدون HTML. بدون عنوان، امتیاز جزئی، نقاط قوت/ضعف، تصویر، تاریخ اقامت یا نوع سفر.
- pending/approved/rejected، پیش‌فرض pending؛ مدیر هر سه وضعیت را مستقیم تغییر دهد، دلیل رد ندارد. مدیر نام/متن/امتیاز را ویرایش کند نه موبایل/ایمیل؛ hard delete، پاسخ و ویرایش/حذف پاسخ مجاز؛ ایجاد نظر توسط مدیر و عملیات گروهی ممنوع. فهرست مدیریتی سراسری با فیلتر هتل/امتیاز/وضعیت/تاریخ و جستجوی نام/موبایل/متن، فیلتر دقیق موبایل. مقاله نیز همان رفتار مستقل.
- فقط approved در عمومی و میانگین از 5؛ موبایل و ایمیل فقط مدیریت. یک نظر برای هر موبایل و هر هتل/مقاله در 24 ساعت. محدودیت یک نظر IP/هتل/روز، جلوگیری از متن تکراری، CAPTCHA، OTP و ذخیره دائمی IP نداریم. D24 نه و D25 آره متعارض‌اند؛ پیشنهاد نهایی 3 درخواست در ساعت/IP به صورت throttle قابل تنظیم، نه محدودیت روزانه. مالک پاسخ جداگانه نداده است.
- پیش‌فرض فنی (نه پاسخ صریح به D31–44): جدیدترین اول، sort rating، فیلتر rating، count و average دو اعشار، بدون نظر count=0 و average=null، توزیع امتیاز در صورت نیاز خروجی، بدون like/report/ویرایش مهمان؛ ID عمومی، صفحه 20 سقف 50، ویرایش مدیر وضعیت را تغییر ندهد، پاسخ مدیر plain text. محدودیت موبایل مستقل از وضعیت و حذف تا 24 ساعت باقی بماند. برای اتمیک بودن از ذخیره موقت امن و lock قابل اتکا استفاده شود؛ در چند سرور File Cache مشترک نیست. پیشنهاد جدول کوچک TTL با کلید HMAC و unique و انقضا در صورت نیاز و تأیید schema، بدون IP خام.

## E. FAQ

شش حوزه مستقل: هتل، مقاله، لندینگ، شهر، استان، عمومی سایت. هر حوزه بانک مادر ثابت و FAQ اختصاصی دارد؛ عمومی سایت یک مالک ثابت منطقی. سؤال و جواب کامل plain text، بدون HTML، placeholder، متغیر، template engine. مدیر برای هر صفحه مادرها را انتخاب می‌کند؛ متن و ترتیب مرکزی، فعال/غیرفعال سراسری، حذف مادر لینک‌ها را حذف می‌کند؛ بدون override یا ترتیب جداگانه برای صفحه. FAQ اختصاصی نامحدود، ترتیب و وضعیت مستقل؛ خروجی اول مادرهای فعال به ترتیب مرکزی سپس اختصاصی فعال به ترتیب خود. جاذبه و اتاق FAQ ندارند.

## F. مقالات

عنوان، slug، excerpt، محتوای HTML امن، تصویر شاخص، نویسنده، دسته‌بندی، فعال/انتشار، SEO و FAQ. یک دسته‌بندی برای هر مقاله (پیشنهاد پذیرفته‌شده)، بدون Tag. درج تصویر و لینک و GIF معتبر در محتوا؛ Media Library و محدودیت حجم. چند هتل منتخب برای انتهای مقاله، مستقل از is_hunt؛ چند لندینگ منتخب برای استفاده داخل محتوا، API رابطه را در اختیار frontend قرار دهد؛ ترتیب دستی پیشنهادی. نظرات دقیقاً با شرایط D و امتیاز مستقل مقاله. آمار فقط بلاگ طبق L. جستجوی مستقل مقاله، انتخاب و ترتیب صفحه اصلی طبق M. مکان embed دقیق به frontend واگذار شود؛ قرارداد ID/slug پایدار، بدون template engine جدید.

## G. لندینگ

عنوان، slug، excerpt، HTML، تصویر شاخص، دسته‌بندی مستقل، فعال/انتشار، SEO، FAQ. انتخاب دستی چند هتل با ترتیب؛ بدون فیلتر پویا، بدون هتل هم مجاز؛ فقط هتل عمومی واجد شرایط در خروجی. انتخاب لندینگ در مقاله و صفحه اصلی. بدون نظر؛ بدون Tag پیشنهاد فنی. جستجوی مستقل.

## H. جاذبه گردشگری

نام، slug، شهر (استان از رابطه)، دسته‌بندی مستقل، توضیح کوتاه و HTML، آدرس، تصویر شاخص و گالری. فعال/انتشار، SEO، جستجوی مستقل و فیلتر شهر/استان/دسته. مدیر جاذبه نزدیک هتل را دستی انتخاب و فاصله را ثبت کند؛ فاصله روی pivot هتل-جاذبه، نه خود جاذبه. بدون محاسبه خودکار یا مسیریابی، بدون نظر/FAQ. H3 بی‌پاسخ؛ پیشنهاد عدم مختصات و نقشه. واحد فاصله پیشنهادی متر صحیح غیرمنفی؛ فرانت‌اند نمایش km را انجام دهد.

## I. SEO

هتل، مقاله، لندینگ، جاذبه، شهر، استان و صفحات ثابت (خانه، تماس، لیست‌ها) SEO مستقل؛ مدیریت محتوای صفحات ثابت لازم نیست. meta_title,meta_description,canonical_url,is_indexable,is_followable,og_title,og_description,og_image اختیاری با fallback از داده صفحه؛ بدون meta_keywords و چندزبانه. تغییر slug => نگهداری آدرس قبلی و 301 مستقیم به مقصد نهایی؛ جلوگیری از loop/chain و برخورد slug با مسیر قدیمی. backend داده redirect را ارائه کند، frontend HTTP 301 واقعی اعمال کند. JSON-LD دستی ندارد؛ Schema.org استاندارد از داده معتبر، بدون امتیاز یا اطلاعات ساختگی. Sitemap خودکار با URL فرانت‌اند، lastmod، حذف unpublished/inactive/noindex، بازسازی/invalidating پس از تغییر؛ robots.txt اشاره به sitemap. محل میزبانی و URL نهایی بعد از انتخاب دامنه؛ robots.txt فرانت‌اند باید در دامنه فرانت‌اند سرو شود. noindex جایگزین disallow نیست.

## J. بنر و استوری

بنر تصویری (نه ویدیو)، یک تصویر مشترک موبایل/دسکتاپ، عنوان مدیریتی، placement (خانه، لیست هتل، مقالات و جایگاه‌های مصوب)، لینک داخلی/خارجی اختیاری، ترتیب، active، شروع/پایان نمایش. استوری فقط صفحه اصلی؛ گروه با عنوان و کاور و ترتیب/وضعیت/بازه نمایش، چند آیتم تصویر یا ویدیو با ترتیب و لینک اختیاری، مدت نمایش تصویر پیشنهاد فنی؛ بدون انقضای اجباری 24 ساعت. Media Library؛ کنترل زمان در backend، پخش و انیمیشن در frontend. لینک فقط مسیر داخلی معتبر یا http/https؛ بدون javascript/data. بازه پیشنهادی start شامل و end غیرشامل، nullable برای نامحدود.

## K. تماس و تنظیمات

نام سایت، لوگو، favicon، شماره تماس ثابت (نه لیست شماره عنوان‌دار/مرتب)، ایمیل، آدرس، ساعات کاری، شبکه‌های اجتماعی مجموعه، متن فوتر، کپی‌رایت، دامنه frontend. تنظیمات حساس سرور/DB/secret در API نیست. فرم عمومی بدون عضویت: نام، موبایل، موضوع و متن اجباری، ایمیل اختیاری. ذخیره، مشاهده، خوانده‌شده/نشده، حذف توسط مدیر؛ بدون حذف خودکار، پاسخ SMS/email یا نمایش عمومی. مدیریت محتوای درباره ما/قوانین/حریم خصوصی لازم نیست؛ SEO ثابت همچنان دارد. کش تنظیمات با invalidation.

## L. آمار بازدید

فقط مقالات بلاگ، تعداد کل و تجمیع روزانه دائمی؛ نه هتل/لندینگ/جاذبه/صفحات دیگر، نه unique visitor، نه آمار عمومی، نه اطلاعات خام/IP/رفتار کاربر. گزارش مدیر روزانه/ماهانه/سالانه از جمع روزها. پیشنهاد POST ثبت مشاهده واقعی صفحه توسط frontend، نه هر GET یا prefetch؛ شمارش اتمیک و throttle برای کاهش سوءاستفاده بدون ادعای تشخیص قطعی انسان.

## M. صفحه اصلی و جستجو

GET تجمیعی homepage: banners,stories,featured_cities,featured_hotels,latest_articles,featured_articles,featured_landings,faqs,seo. مدیر مقالات و لندینگ‌های منتخب را دستی مرتب کند. شهر از is_featured_homepage/homepage_sort_order و هتل از is_hunt؛ شهرهای ویژه بلاگ از is_featured_blog/blog_sort_order موجود. جستجوی سریع فقط نام شهر و هتل، جستجوی هر بخش دیگر مستقل. پیشنهاد حداقل 2 نویسه، حداکثر 10 نتیجه هر نوع، تطبیق دقیق/پیشوند قبل از substring، نرمال‌سازی ی/ک فارسی و عربی و فاصله، query parameter امن، بدون موتور خارجی. کش تجمیع با invalidation و TTL متناسب با تغییر زمان بنر/استوری و قیمت.

## N. امنیت و زیرساخت

یک مدیر با نقش admin موجود؛ Sanctum token با اعتبار پیش‌فرض ۳۰ روز و قابل تنظیم؛ حفظ مدیریت نشست فعلی و عدم ساخت جدول موازی. طبق تصمیم Phase 23 فقط حساب اصلی Seeder حق ورود و مدیریت دارد؛ تغییر گذرواژهٔ خود مدیر با رمز فعلی و تأیید و ابطال تمام Tokenها مجاز است. Password Reset، Forgot Password، OTP و Refresh Token ایجاد نمی‌شوند. مسیر HTTP ساخت کاربر حذف و کد داخلی حفظ می‌شود. عدم عضویت عمومی؛ عدم افزودن نقش‌های نویسنده و مدیر محتوا. بدون پشتیبان‌گیری (خودکار یا ماژول)، بدون Audit Log. CORS production فقط دامنه‌های مجاز، HTTPS، APP_DEBUG=false، Swagger محدود، rate limit، کنترل مالکیت رابطه والد، validation، عدم افشای stack/SQL/token/PII، Composer audit، worker و scheduler در سرور. فایل‌ها با بررسی بایت واقعی/نوع/ساختار/decode، پسوند سازگار، نام امن تصادفی؛ سقف و فرمت مصوب رسانه هتل از سورس حفظ شود. GIF مقاله و ویدیو استوری اعتبارسنجی مستقل؛ سقف دقیق در مرحله رسانه تعیین شود. HTML با sanitizer معتبر allowlist، حذف script/event handler/URL خطرناک؛ اگر پکیج لازم است اجازه بگیرید.

## ۴. طرح فنی نهایی پیشنهادی دیتابیس

تمام نام‌ها در این بخش پیشنهادی‌اند؛ قبل از migration با Local تطبیق و تأیید مالک اخذ شود. ID و FK مطابق unsigned bigint موجود، timestamps مطابق سبک پروژه، قیمت BIGINT UNSIGNED، تاریخ DATE، متن HTML longText، sort_order unsigned int پیش‌فرض صفر، وضعیت active boolean. همه uniqueها در DB و validation اعمال شوند؛ FKها با سیاست حذف آگاهانه، نه cascade کور. فایل رسانه در جدول media موجود؛ ستون URL یا جدول فایل موازی نسازید.

| جدول | ستون‌ها/تغییرهای اصلی | قیود و روابط |
|---|---|---|
| rooms (موجود) | bed_count nullable, is_active, sort_order, first_priced_at nullable | unique(hotel_id,name)، cover collection، جلوگیری از حذف سابقه‌دار |
| room_meal_plans (موجود) | meal_type string enum, base_price nullable, is_active, sort_order | unique(room_id,meal_type)، حذف name/description قدیمی فقط پس از mapping و تأیید |
| room_daily_prices | room_meal_plan_id, date, original_price, final_price, extra_person_price nullable | unique(plan,date)، index date، FK restrict برای تاریخچه |
| hotel_child_age_ranges | hotel_id,min_age,max_age | عدم همپوشانی با lock هتل؛ min<=max |
| room_daily_child_prices | room_daily_price_id, age_range_id nullable, min_age,max_age,price | unique(rate,min_age,max_age)، snapshot؛ حذف age range => set null |
| hotel_reviews (موجود) | mobile nullable برای legacy، email nullable، status string enum | index(hotel_id,status,created_at)، mobile، status؛ backfill is_approved true=>approved,false=>pending |
| article_reviews | article_id,author_name,mobile,email nullable,rating,body,status,manager_reply,manager_replied_at | همان قواعد hotel_reviews؛ منطق مشترک در Service نه ادغام اجباری جداول |
| faq_bank_items | scope,question,answer,is_active,sort_order | index(scope,is_active,sort_order)، scope enum شش حوزه |
| faq_assignments | bank_item_id,owner_type,owner_id | unique(bank_item_id,owner_type,owner_id)، type whitelist و تطبیق scope |
| custom_faqs | owner_type,owner_id,question,answer,is_active,sort_order | index(owner_type,owner_id,is_active,sort_order) |
| article_categories / landing_categories / attraction_categories | name,slug,is_active,sort_order | هر کدام مستقل، slug unique، حذف دسته استفاده‌شده restrict |
| articles | category_id,author_id,title,slug,excerpt,content,is_active,published_at,is_featured_homepage,homepage_sort_order | slug unique، index publication و featured؛ cover و content media |
| landings | category_id,title,slug,excerpt,content,is_active,published_at,is_featured_homepage,homepage_sort_order | مانند مقاله بدون author پیشنهادی، بدون review |
| attractions | category_id,city_id,name,slug,excerpt,content,address,is_active,published_at | slug unique، index city/category/publication، cover/gallery |
| article_hotel / article_landing / landing_hotel | دو FK,sort_order | unique دو FK، ترتیب پایدار |
| attraction_hotel | attraction_id,hotel_id,distance_meters,sort_order | unique دو FK، فاصله دستی |
| seo_metadata | owner_type,owner_id,meta_title,meta_description,canonical_url,is_indexable,is_followable,og_title,og_description | unique owner؛ og image collection، نوع مالک whitelist |
| static_pages | key | unique key، فقط مالک منطقی SEO نه CMS محتوا؛ home و contact و لیست‌ها |
| url_redirects | old_path,target_type,target_id | unique old_path؛ مقصد با slug جاری resolve شود، نه زنجیره |
| banners | title,placement,link_url,is_active,sort_order,starts_at,ends_at | index placement/status/order؛ یک media image |
| story_groups | title,is_active,sort_order,starts_at,ends_at | cover media |
| story_items | story_group_id,media_type,link_url,duration_seconds nullable,sort_order | یک media برای هر آیتم؛ cascade گروه در صورت حذف مصوب |
| site_settings | singleton id,site_name,phone,email,address,working_hours,social_links,footer_text,copyright,frontend_url | singleton؛ logo/favicon media؛ هیچ secret |
| contact_messages | name,mobile,email,subject,body,read_at nullable | index(read_at,created_at)؛ حذف دستی |
| article_daily_views | article_id,date,views | unique(article_id,date)، increment اتمیک، index date |
| jobs | schema استاندارد Laravel در صورت نبود | Database Queue؛ failed_jobs موجود بررسی شود |

مالک عمومی FAQ از کلید home/site ثابت استفاده کند؛ polymorphic morph map صریح و پاک‌سازی روابط در Service، چون FK چندریختی مستقیم ممکن نیست. صفحات محتوایی عمومی با is_active و published_at غیرnull و <= now؛ هتل همچنان دو boolean موجود، شهر/استان وضعیت موجود را حفظ کنند و وضعیت اختراعی اضافه نشود. timestamps زمان مطلق (پیشنهاد UTC) و تاریخ تقویم/آمار بر اساس تهران. برای تاریخچه نرخ، first_priced_at در همان transaction اولین ثبت مقدار بگیرد؛ حذف پلن دارای سابقه نیز نباید تاریخچه را از بین ببرد (پیشنهاد غیرفعال‌سازی). حذف هتل دارای اتاق سابقه‌دار نباید قاعده را دور بزند. migration قدیمی اجراشده ویرایش نشود؛ migration افزایشی، backfill قابل بررسی، بررسی duplicate و mapping پیش از unique/drop. داده legacy بدون موبایل ساختگی باقی بماند؛ ثبت جدید الزام موبایل. حذف pivot امکانات اتاق فقط پس از بررسی داده و مجوز؛ امکانات هتل محفوظ.

## ۵. قرارداد پیشنهادی API

همه مسیرهای زیر نسبت به `/api/v1` هستند. مسیر موجود با همان نام و verb حفظ شود مگر تغییر مصوب. مسیرهای جدید پیشنهادی‌اند؛ سند route و OpenAPI باید در فاز مربوط با پیاده‌سازی واقعی یکسان شوند. CRUD یعنی GET collection, POST, GET item, PATCH/PUT, DELETE فقط در صورت مجاز بودن حذف. مدیریت همگی `/admin` و `auth:sanctum` + `role:admin` جز login. مسیرهای تو در تو باید مالکیت والد را assert کنند؛ ID متعلق به والد دیگر 404. عمومی فقط داده قابل انتشار؛ فیلدهای حساس در Resource عمومی هرگز نباشد.

| حوزه | عمومی | مدیریت (پیشوند /admin) |
|---|---|---|
| داده پایه/هتل | GET /provinces, /provinces/{slug}/cities, /cities, /cities/{slug}, /cities/{slug}/streets, /hotel-types, /amenities, /amenity-categories, /hotels, /hotels/{slug}؛ پیشنهاد GET /provinces/{slug} | مسیرهای موجود استان/شهر/خیابان/نوع/امکانات/هتل/گالری/قوانین/رسانه حفظ |
| اتاق | GET /hotels/{slug}/rooms, /hotels/{slug}/rooms/{room} | CRUD موجود /hotels/{hotel}/rooms و /{room}/meal-plans؛ POST/DELETE /{room}/featured-image |
| قیمت | GET /hotels/{slug}/rooms/{room}/meal-plans/{plan}/calendar?from&to و /quote?check_in&check_out | GET/PUT/DELETE /hotels/{hotel}/rooms/{room}/meal-plans/{plan}/prices/{date}، GET /prices، PATCH /prices/bulk، DELETE /prices/bulk؛ CRUD /hotels/{hotel}/child-age-ranges |
| نظر هتل | GET/POST /hotels/{slug}/reviews | GET /hotel-reviews سراسری، GET/PATCH/DELETE /hotels/{hotel}/reviews/{review} و GET collection موجود؛ پاسخ در PATCH با null برای حذف |
| FAQ | در detail هر مالک و GET /faqs عمومی سایت | CRUD /faq-bank/{scope}/items، PUT /{owner}/{id}/faq-assignments (جایگزینی انتخاب‌ها)، CRUD /{owner}/{id}/faqs؛ مسیر ثابت site |
| مقاله | GET /articles, /articles/{slug}, /article-categories، GET/POST /articles/{slug}/reviews | CRUD /articles, /article-categories، PUT /articles/{id}/hotels و /landings، media upload/delete، GET /article-reviews و PATCH/DELETE nested review |
| لندینگ | GET /landings, /landings/{slug}, /landing-categories | CRUD /landings, /landing-categories، PUT /landings/{id}/hotels، media |
| جاذبه | GET /attractions, /attractions/{slug}, /attraction-categories | CRUD /attractions, /attraction-categories، media/gallery، PUT /hotels/{id}/attractions |
| SEO | در detail؛ GET /seo/pages/{key}، GET /redirects/resolve?path=... | GET/PUT /seo/{type}/{id-or-key}، GET /redirects؛ کنترل collision هنگام slug update |
| بنر/استوری | GET /banners?placement=...، GET /stories | CRUD /banners, /story-groups و /story-groups/{id}/items، media |
| تماس/تنظیمات | GET /site-settings، POST /contact-messages | GET/PATCH /site-settings، media؛ GET /contact-messages و GET/PATCH/DELETE /contact-messages/{id} |
| بازدید | POST /articles/{slug}/views | GET /articles/{id}/views?from&to&group_by=day/month/year |
| خانه/جستجو | GET /homepage، GET /autocomplete?q=... | PATCH featured fields در منابع موجود/جدید، ترتیب دستی با عملیات update یا reorder مصوب |
| امنیت | POST /admin/auth/login موجود | مسیرهای logout/me/sessions/logout-all و مدیریت user موجود؛ endpoint تغییر گذرواژه مدیر اصلی در Phase 23 |
| خزش | sitemap.xml و robots.txt در دامنه frontend؛ API می‌تواند XML/متن لازم را ارائه کند | بازسازی خودکار، نه UI مستقل |

مسیرهای تداخل‌پذیر مانند prices/bulk پیش از پارامتر date ثبت شوند. اگر DELETE با body در client مشکل دارد، endpoint action معادل با مستندات و تأیید قرارداد انتخاب شود. مسیر media مطابق الگوی PresentationMediaController/Media Library موجود و multipart. برای هر list فیلترهای allowlist، pagination و sort پایدار؛ هیچ query خام ورودی. فیلتر مقاله/لندینگ/جاذبه بر نام/عنوان و دسته و شهر در جاذبه. مدیریت می‌تواند همه وضعیت‌ها را ببیند.

### نمونه قرارداد قیمت (طرح، نه خروجی واقعی فعلی)

- bulk: `{ "from":"2027-01-01", "to":"2027-01-07", "weekdays":[1,2,3,4,5], "original_price":900000, "final_price":700000, "extra_person_price":0, "child_prices":[{"age_range_id":1,"price":0}] }`؛ ISO weekday 1=Monday، 7=Sunday؛ from/to شامل. omitted weekdays همه روزها. child_prices در صورت ارسال پیشنهاد جایگزینی مجموعه همان روز، omitted حفظ؛ validate age range همان هتل.
- quote data: `room_id, room_meal_plan_id, check_in, check_out, nights, currency: "TOMAN", total_price, average_nightly_price, is_complete, daily_prices[]`؛ هر روز date,original_price,final_price,discount_percent,extra_person_price,child_prices. شب فاقد نرخ صریحاً null؛ total/average null. نمونه 2 شب 700000 و 900000 => total 1600000، average 800000. کودک/نفر اضافه در جمع نیست.
- hotel list: پارامترهای city/type/star/meal_type/min_price/max_price/check_in/check_out/sort مطابق نام‌های موجود یا extension مستند؛ هر دو تاریخ یا هیچ‌کدام. Resource خلاصه شامل display_price nullable، price_basis (`base`/`average_nightly`)، در صورت تاریخ total_price مربوط به همان پلن منتخب؛ از query per hotel پرهیز، ابتدا aggregate در SQL/Service و سپس pagination؛ تست null-last در MySQL.
- review POST: author_name,mobile,email?,rating,body؛ status و manager_reply از مهمان پذیرفته نشود. پاسخ 201 با پیام در انتظار تأیید و Resource حداقلی بدون PII؛ throttle 429 با Retry-After؛ duplicate موبایل 429 یا 422 طبق قرارداد نهایی (پیشنهاد 429). مدیر PATCH allowlist status,author_name,rating,body,manager_reply؛ manager_replied_at خودکار.
- contact POST: name,mobile,email?,subject,body؛ read_at فقط مدیریت. view POST بدون شناسه کاربر؛ پاسخ success، نه شمارنده عمومی. SEO Resource فیلدهای resolved و redirect target path؛ frontend مسئول HTML/HTTP redirect. Homepage Resource از Resourceهای خلاصه موجود استفاده کند و سقف تعداد هر بخش قابل تنظیم در config، نه pagination تو در تو.

## ۶. تست و معیار پذیرش

| حوزه | سناریوهای الزامی |
|---|---|
| محیط | composer validate/check-platform-reqs/audit با اجازه، PHP هدف واقعی، route:list، migration status فقط DB مجاز، Swagger generation و تطبیق route/schema، کل suite مستقل؛ گزارش skipped |
| اتاق | unique نام/نوع، حداقل پلن، scope والد، تصویر معتبر، عدم امکانات اتاق، inactive مخفی، حذف سابقه‌دار حتی پس از حذف نرخ ممنوع |
| قیمت | 0/null، original>=final، تخفیف صفر و rounding، مرز تهران، checkout، 60/365 و بیش از سقف، weekdays، گذشته، overwrite جزئی، rollback، کودک overlap و snapshot، quote ناقص، عدم fallback، فیلتر همان پلن، null-last حتی با فیلتر، حذف هتل فاقد وعده، pagination بعد از فیلتر |
| نظرات | مهمان 201 pending، E.164 و rating، PII مخفی، 24h و همزمانی، status transition، پاسخ/حذف، scope والد، average فقط approved، مقاله مستقل، admin auth و فیلتر موبایل |
| FAQ | scope mismatch، فعال/حذف مادر در همه صفحات، ترتیب مادر سپس custom، عدم HTML، عدم override |
| محتوا | انتشار آینده/غیرفعال مخفی، slug unique، دسته مستقل، ارتباط‌های دستی مرتب، مقاله GIF و HTML امن، جاذبه فاصله متفاوت برای هتل‌ها، بدون نظر لندینگ/جاذبه |
| SEO | fallback، noindex خارج sitemap، دامنه frontend، lastmod، تغییر slug مکرر بدون chain/loop، عدم JSON-LD دستی، robots |
| بنر/استوری | بازه شروع/پایان، ترتیب، placement، گروه بدون آیتم قابل نمایش نباشد، لینک ناامن رد، تصویر/ویدیو معتبر و جعلی، کش زمان‌دار |
| تماس/آمار | پیام عمومی بدون PII خروجی، مدیریت read/delete، تنظیمات cache invalidation، شمارش اتمیک فقط مقاله، گزارش تجمیعی، عدم raw visitor data |
| خانه/جستجو | فقط شهر/هتل autocomplete، فارسی/عربی، محتوای منتشرشده، ترتیب منتخب، query count و cache invalidation |
| امنیت | 401/403/404/422/429، JSON بدون Accept، انقضای Token، logout/logout-all، CORS، عدم mass assignment، upload واقعی MP4/WebM و OGG صوتی رد، بدون افشای secrets |

SQLite حافظه‌ای برای suite موجود؛ تست SQL خاص MySQL و migration/backfill روی DB آزمایشی مستقل با مجوز. هیچ تستی با داده اصلی اجرا نشود. تست skipped به عنوان pass گزارش نشود. در هر فاز acceptance شامل مستندات واقعی و عدم regression است.

## ۷. نقشه راه اجرایی پیشنهادی

| فاز | خروجی | وابستگی |
|---|---|---|
| 06.2 | راستی‌آزمایی Local/lock/runtime/DB آزمایشی/Swagger/تست ویدیو؛ ثبت AGENTS و اختلاف اسناد | تأیید شروع؛ فاز قبلاً معوق |
| 07 | تکمیل اتاق، enum وعده، تصویر و حذف امکانات اتاق با مجوز | 06.2 و mapping داده |
| 08 | تقویم قیمت، کودک، استعلام و فیلتر هتل | 07 |
| 09 | نظرات هتل و منطق مشترک | 06.2 |
| 10 | FAQ شش حوزه؛ سرویس مشترک و اتصال مالک‌های موجود | 06.2 |
| 11 | لندینگ و دسته و هتل‌های منتخب | 10 |
| 12 | مقاله و دسته و رسانه/GIF، رابطه لندینگ/هتل، نظر مقاله | 09,10,11 |
| 13 | جاذبه و رابطه فاصله هتل | داده پایه موجود |
| 14 | SEO مشترک، صفحات ثابت، redirect | 11,12,13 |
| 15 | بنر و گروه استوری | زیرساخت رسانه |
| 16 | تماس/تنظیمات و آمار بلاگ | 12؛ دامنه برای SEO |
| 17 | homepage و autocomplete | 08,10–16 |
| 18 | Sitemap/robots و قرارداد frontend | 14,16,17 |
| 19 | سخت‌سازی امنیت، Token، Queue و آمادگی Production | همه؛ امنیت پایه از ابتدا رعایت شود |

هر فاز مستقل و محدود؛ پیش از تغییر DB طرح همان فاز تأیید شود. یک پرامپت اجرایی کامل پس از تأیید، نه مجموعه پرامپت‌های ریز. در پایان فاز گزارش تغییرات و تست‌ها و توقف برای بررسی مالک. هیچ commit/push خودکار.

## ۸. موارد باز و تصمیمات بدون تأیید صریح

- D24/D25 تناقض؛ پیشنهاد 3/hour/IP. جزئیات D31–44 پاسخ داده نشدند و پیش‌فرض‌های فنی D به جای پرسشنامه طولانی پیشنهاد شده‌اند. H3 مختصات بی‌پاسخ؛ پیشنهاد حذف. این دو موضوع مانع طراحی نیستند ولی نباید به عنوان پاسخ صریح مالک معرفی شوند.
- فهرست دقیق enum وعده و mapping نام‌های موجود، duplicate اتاق، وضعیت داده legacy نظرات، حذف امکانات اتاق و حفظ تاریخچه نرخ باید قبل از migration بررسی شوند. فهرست انواع هتل را مالک داده‌گذاری می‌کند.
- یک مدیر به معنی عدم ساخت مدیر دوم است؛ مسیرهای مدیریت کاربر عادی موجود خودسرانه حذف نشوند. تصمیم حذف/محدودسازی آن‌ها فقط اگر لازم شد با مالک.
- سقف فایل‌های جدید، sanitizer، مکان embed لندینگ، تعداد آیتم‌های homepage، شکل دقیق URL frontend و زمان‌بندی deployment پیش‌فرض فنی‌اند و باید با سورس/فرانت‌اند تطبیق داده شوند. نه پکیج جدید بدون اجازه.
- PHP/MySQL واقعی، نسخه Local، ffmpeg، DB آزمایشی، سرور و دامنه هنوز راستی‌آزمایی نشده‌اند. نسخه ZIP دارای اسناد متناقض قدیمی است؛ شواهد migration و route جدیدتر ملاک وضعیت ایستا. مالک موفقیت Local را گزارش کرده، اما این بررسی هیچ تستی اجرا نکرده است.
- این سند طراحی پیشنهادی نهایی برای بازبینی مالک است، نه مجوز اجرای migration یا ادعای تکمیل پیاده‌سازی. پس از تأیید، فازها به ترتیب و با کنترل تغییرات اجرا شوند.
## الحاق Phase 23

فیلد food_menu متن اختیاری هتل است؛ مستقل از اتاق‌ها و Meal Plan. سیاست AUTH-016 جایگزین بخش‌های متعارض قدیمی احراز هویت است.
