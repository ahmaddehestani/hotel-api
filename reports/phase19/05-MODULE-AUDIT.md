# ممیزی ماژول‌ها — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**روش:** تطبیق سورس + وجود تست؛ **runtime در این ممیزی عمدتاً FAIL یا NOT_RUN.**

| ماژول | پیاده‌سازی | تست موجود | تست اجراشده | نتیجه runtime | باگ‌های مرتبط | آمادگی انتشار |
|---|---|---|---|---|---|---|
| Bootstrap / CORS config | PARTIAL | CorsConfigurationTest | بله | FAIL | BUG-001 | خیر |
| ورود / Token / نشست مدیر | IMPLEMENTED | AdminAuthenticationTest, AdminUserSessionManagementTest | بله | FAIL | BUG-001 | خیر |
| استان / شهر / خیابان | IMPLEMENTED | GeographyApiTest, GeographyHotelMasterDataApiTest | بله | FAIL | BUG-001, BUG-002 | خیر |
| انواع هتل / امکانات | IMPLEMENTED | AmenityApiTest | بله | FAIL | BUG-001 | خیر |
| هتل CRUD / انتشار / گالری | IMPLEMENTED | HotelApiTest, HotelGalleryUploadSecurityTest | بله | FAIL | BUG-001, BUG-002 | خیر |
| اتاق / Meal Plan | IMPLEMENTED | HotelRoomApiTest | بله | FAIL | BUG-001 | خیر |
| قیمت‌گذاری | IMPLEMENTED | Phase08PricingTest | بله | FAIL | BUG-001, DOC-002 | خیر |
| نظر هتل | IMPLEMENTED | HotelReviewApiTest | بله | FAIL | BUG-001 | خیر |
| FAQ | IMPLEMENTED | FaqApiTest | بله | FAIL | BUG-001 | خیر |
| لندینگ | IMPLEMENTED | LandingApiTest | **خیر** (Parse) | NOT_RUN | BUG-003, BUG-001 | خیر |
| مقاله / نظر مقاله | IMPLEMENTED | ArticleApiTest, ArticleReviewApiTest | بله | FAIL | BUG-001, DOC-002 | خیر |
| جاذبه / ارتباط هتل | IMPLEMENTED | AttractionApiTest, HotelAttractionApiTest, … | بله | FAIL | BUG-001, BUG-002 | خیر |
| SEO / Redirect resolve | IMPLEMENTED | SeoMetadataApiTest, PublicSeoTest, RedirectResolveTest | بله | FAIL | BUG-001 | خیر |
| بنر / استوری | IMPLEMENTED | PromoApiTest, HomepageBannerSelectionTest | بله | FAIL | BUG-001 | خیر |
| تنظیمات / تماس / بازدید | IMPLEMENTED | Phase16ContactAndViewsTest | بله | FAIL | BUG-001 | خیر |
| Homepage | IMPLEMENTED | HomepageApiTest | بله | FAIL | BUG-001, PERF-001 | خیر |
| Autocomplete | IMPLEMENTED | AutocompleteApiTest | بله | FAIL | BUG-001 | خیر |
| Sitemap / Robots | NOT_IMPLEMENTED | خیر | NOT_RUN | FAIL | REQ-001 | خیر |
| Swagger | PARTIAL | SwaggerDocumentationTest | NOT_RUN | FAIL | DOC-002, BUG-001 | خیر |
| Exception envelope | IMPLEMENTED | ApiExceptionResponseTest | بله | FAIL | BUG-001 | خیر |
| رسانه / Storage تست | IMPLEMENTED | HotelGalleryUploadSecurityTest, SharedGalleryMediaServiceTest | بله | FAIL | BUG-001 | خیر |

## یادداشت‌های ماژول

### هتل و جاذبه

`app/Models/Hotel.php` دو متد `attractions()` با pivot متفاوت دارد — **Fatal redeclare** (BUG-002). هر endpoint بارگذاری `Hotel` در معرض خطا است.

### Phase 18

طبق `git show 047edd0`، merge با عنوان Phase 18 فقط فایل‌های گالری مشترک/جاذبه را آورده؛ **هیچ** Controller Sitemap اضافه نشده (REQ-001).

### Homepage

`HomepageService` eager loading و subquery قیمت دارد؛ اندازه‌گیری N+1 و زمان پاسخ **NOT_RUN** (PERF-001).

### خارج از محدوده

رزرو، پرداخت، عضویت عمومی، Queue production — طبق AGENTS.md بررسی به‌عنوان with bug ثبت نشد.