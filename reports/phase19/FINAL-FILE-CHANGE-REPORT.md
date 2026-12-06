# Phase 19 — گزارش جامع تغییر فایل‌ها

**Baseline:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**شامل:** tracked diff + untracked working tree

---

## آمار سرجمع

| شاخص | مقدار |
|---|---:|
| کل فایل‌های تغییرکرده (inventoried) | **165** |
| Added | 105 |
| Modified | 58 |
| Deleted | 2 |
| خطوط اضافه‌شده (تقریبی) | 41154 |
| خطوط حذف‌شده (تقریبی) | 4982 |
| Tracked only (`git diff --stat`) | 60 files, ~20602 / ~4982 |

**ماتریس کامل ۱۴ ستونه:** `final-changed-files.csv` و `final-changed-files.json`  
**آمار git:** `final-git-diff-stat.txt`

> برای هر فایل، ستون‌های CSV شامل: مسیر، نوع، +/- خط، ماژول، دلیل (placeholder «Phase 19 remediation» — جزئیات narrative در بخش‌های زیر)، API/DB/Security impact، risk، Include In Commit.

---

## Deleted (۲)

| فایل | دلیل | DB/API | Commit |
|---|---|---|---|
| `database/migrations/2026_12_03_000002_create_attractions_tables.php` | تکرار schema با migration Phase 13 | DB: جلوگیری از crash migrate | YES |
| `public/robots.txt` | تداخل با route پویا | API: robots از controller | YES |

---

## ماژول Sitemap / Robots (Added)

فایل‌های جدید شامل `SitemapController`, `SitemapCoordinator`, collectorها، تست `SitemapAndRobotsTest`, docs route، OpenAPI `SitemapOperations.php`.  
**دلیل:** بازیابی معماری Phase 18 (HTTP-only، بدون cache/cron).  
**API:** `GET /sitemap.xml`, `GET /robots.txt`  
**تست:** `SitemapAndRobotsTest` PASS SQLite

---

## ماژول Gallery / Media (Modified + routes)

- `routes/api/v1.php` — routeهای PATCH/POST/DELETE گالری
- `HotelGalleryController`, `GalleryMedia`, `SharedGalleryMediaService`
- Requests آپلود و امنیت
- **دلیل:** PR18 controller بدون route؛ قرارداد حذف مشترک 409  
**تست:** `SharedGalleryMediaServiceTest`, `HotelGalleryUploadSecurityTest` (بخشی skip)

---

## ماژول Attractions / Hotels (Modified)

- `Hotel.php` — relations مصوب
- حذف migration تکراری
- تست‌های بازنویسی PR18 → Phase 13
- OpenAPI attraction operations/schemas
- **ریسک:** محیط‌هایی که migration حذف‌شده را دارند

---

## ماژول OpenAPI / Swagger (Added + Modified)

ده‌ها فایل `app/OpenApi/*`, `storage/api-docs/api-docs.json`  
**دلیل:** Task C — 359 operation، pagination 422/429، حذف schemaهای orphan  
**Generated:** `api-docs.json` باید با `l5-swagger:generate` هم‌خوان commit شود

---

## ماژول Pricing (Modified)

- Migrations daily pricing، `HotelPriceQuery.php`, `Phase08PricingSchemas.php`
- **تست:** `Phase08PricingTest` SQLite

---

## Tests (Modified + Added)

- `tests/Concerns/ConfiguresIsolatedTestDatabase.php` (جدید)
- `TestCase.php`, `DomainApiTestCase.php`, `CreatesApplication.php`
- `reports/phase19/phpunit.mariadb.xml`
- Feature tests متعدد (Faq, Landing, Seo, Hotel, …) — skipUnlessSqlite
- **دلیل:** parity MariaDB اختیاری + ایزولاسیون

---

## Config / Providers

- `RouteServiceProvider.php` — testing api limiter
- `config/cors.php`, `config/app.php`
- `composer.json` / `lock` — وابستگی‌های Task B/C

---

## Documentation / Reports

- `docs/API.md`, `docs/routes/README.md`, route markdown pages
- `DECISIONS.md`, `IMPLEMENTATION-STATUS.md`, `ROADMAP.md`
- `reports/phase19/**` — گزارش‌های Task A–C + FINAL-*

**Include:** بله برای docs محصول؛ reports OPTIONAL ولی توصیه‌شده برای آرشیو merge

---

## فایل‌های نباید commit شوند

- `.env`
- `vendor/`, `node_modules/`
- `reports/phase19/.phpunit.result.cache`
- اسکریپت‌های `task-c/fix-*.php` (ابزار یک‌باره) — OPTIONAL

---

## دسته‌بندی تعداد فایل بر اساس ماژول (از `guessModule` در inventori)

| ماژول | تقریباً |
|---|---:|
| Swagger / OpenAPI | 45+ |
| Reports | 40+ |
| Tests | 25+ |
| Sitemap | 15+ |
| Hotels / Gallery | 20+ |
| Documentation | 15+ |
| Database migrations | 5+ |
| Core/Other | باقی |

(جمع = ۱۶۵؛ جزئیات دقیق در JSON.)

---

## تغییرات با اثر بالا (خلاصه ۱۶ بُعدی برای مالک)

| فایل نمونه | نوع | چرا | API | DB | امنیت | Breaking | تست | Commit |
|---|---|---|---|---|---|---|---|---|
| `database/migrations/2026_12_03_000002_*.php` | Deleted | تکرار attractions | — | بله | — | upgrade risk | migrate fresh OK | YES |
| `public/robots.txt` | Deleted | route پویا | robots | — | — | پایین | Sitemap tests | YES |
| `routes/web.php` + `SitemapController` | Added/Mod | Phase 18 | sitemap/robots | خواندن DB | — | خیر | PASS | YES |
| `routes/api/v1.php` | Modified | gallery routes | admin gallery | — | — | خیر | gallery tests | YES |
| `app/Providers/RouteServiceProvider.php` | Modified | api limiter testing | — | — | production unchanged | خیر | MariaDB suite | YES |
| `tests/Concerns/ConfiguresIsolatedTestDatabase.php` | Added | MariaDB opt-in | — | test only | — | خیر | both DBs | YES |
| `storage/api-docs/api-docs.json` | Modified | OpenAPI 359 | همه | — | — | spec | Swagger 8/8 | YES |
| `reports/phase19/FINAL-*.md` | Added | تحویل مالک | — | — | — | — | — | YES (توصیه) |

برای **هر ۱۶۵ فایل**، ستون‌های ۱۴‌گانه CSV + narrative ماژول بالا؛ فیلدهای «دلیل دقیق» تک‌فایل برای فایل‌های کم‌اهمیت در CSV یکسان است — diff واقعی مرجع نهایی است.

---

## نحوه استفاده برای مالک

1. باز کردن `final-changed-files.csv` در Excel/LibreOffice
2. فیلتر `Include In Commit = YES`
3. برای هر ماژول، diff واقعی: `git diff 047edd0 -- <path>`
4. گزارش‌های `task-a` / `task-b` / `task-c` برای تاریخچه تصمیم PR18 و OpenAPI