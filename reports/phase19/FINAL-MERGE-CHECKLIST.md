# Phase 19 — چک‌لیست merge (برای مالک)

**شاخه:** `phase/19-final-audit`  
**Baseline:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**عامل این مأموریت:** commit / push / PR / merge انجام **نداده** است.

---

## وضعیت Working Tree

- تعداد فایل‌های inventoried نسبت به baseline: **۱۶۵** (۵۸ Modified، ۱۰۵ Added، ۲ Deleted) — `final-changed-files.json`
- خطوط (تقریبی، شامل untracked): **+41154 / -4982**
- `git diff --check` روی baseline: **بدون conflict marker**

---

## قبل از commit

- [ ] خواندن `FINAL-RELEASE-REPORT.md` و `FINAL-FILE-CHANGE-REPORT.md`
- [ ] بررسی `final-changed-files.csv` — ستون `Include In Commit`
- [ ] اطمینان از **عدم** stage شدن: `.env`, `vendor/`, `node_modules/`, `reports/phase19/.phpunit.result.cache`, فایل‌های شخصی
- [ ] `php artisan test` روی SQLite — انتظار: 249 passed, 7 skipped
- [x] MariaDB suite (انجام‌شده): **0 fail / 0 error / 16 skip / 5265 assertions** — `final-phpunit-mariadb.xml`
- [ ] `php artisan l5-swagger:generate` و در صورت نیاز commit `storage/api-docs/api-docs.json`
- [ ] `composer audit` با دسترسی شبکه
- [ ] نصب ffmpeg/ffprobe و اجرای ۷ تست skip (گالری + Promo)

---

## فایل‌های حیاتی برای commit (نمونه)

| گروه | مسیرها |
|---|---|
| Sitemap | `app/Http/Controllers/SitemapController.php`, `app/Services/Sitemap/*`, `routes/web.php`, تست‌ها، docs |
| Gallery routes | `routes/api/v1.php`, `HotelGalleryController`, `GalleryMedia`, `SharedGalleryMediaService` |
| Migrations | اصلاحات `database/migrations/*`؛ **حذف** `2026_12_03_000002_create_attractions_tables.php` عمدی است |
| OpenAPI | `app/OpenApi/**`, `storage/api-docs/api-docs.json` |
| Tests | `tests/**`, `reports/phase19/phpunit.mariadb.xml` (harness) |
| Config | `config/cors.php`, `composer.json`/`lock`, `RouteServiceProvider` (testing limiter) |
| Docs | `docs/**`, `DECISIONS.md`, `IMPLEMENTATION-STATUS.md`, `ROADMAP.md`, `PHASE-19-FINAL-AUDIT.md` |
| Reports | `reports/phase19/FINAL-*.md`, CSV/JSON/json خروجی — **اختیاری** ولی توصیه برای آرشیو |

---

## نباید commit شوند

- `.env` (و هر credential)
- `vendor/`, `node_modules/`
- Cache محلی PHPUnit (`.phpunit.result.cache` در reports)
- Dump دیتابیس، فایل ویدیوی تست حجیم خارج از fixture کنترل‌شده
- اسکریپت‌های یک‌باره `reports/phase19/task-c/fix-*.php` — **OPTIONAL** (ابزار تعمیر؛ نه runtime)

---

## Breaking changes / ارتقای DB

- حذف migration تکراری جاذبه‌ها — ر.ک. `FINAL-API-DATABASE-CHANGES.md`
- حذف `public/robots.txt` — robots فقط از route
- قرارداد `PUT /admin/hotels/{hotel}/attractions` (replace) — نه CRUD تک‌به‌تک PR18

---

## `.env` production (یادآوری)

```
APP_ENV=production
APP_DEBUG=false
FRONTEND_DOMAIN=https://...
DB_*=...
CACHE_* / QUEUE_*=...
```

---

## دستورات Git (فقط مرجع — مالک اجرا می‌کند)

```bash
git status
git add <paths>
git commit -m "Phase 19: final audit remediation, sitemap, openapi, tests"
git push -u origin phase/19-final-audit
gh pr create --base master --head phase/19-final-audit ...
```

---

## بعد از merge / قبل از production

- Backup DB → `php artisan migrate` روی staging
- Smoke: health، homepage، hotels، pricing quote، sitemap.xml، robots.txt
- تغییر رمز admin پیش‌فرض در صورت وجود seed — **خارج از این PR** مگر سیاست مالک

---

## موانع احتمالی merge

- حجم بزرگ diff OpenAPI — نیاز به review زمان‌بر
- `composer audit` نامشخص تا اجرا با شبکه
- ۷ تست ویدیو همچنان skip تا نصب ffmpeg
- ۹ سناریوی SQLite-only روی MariaDB skip — parity triggerها با MySQL در CI جداگانه اختیاری است