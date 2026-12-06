# Task B — بازیابی Phase 18 (Sitemap)

## Patch

- مسیر: `%USERPROFILE%\Downloads\phase18-final.patch`
- مبنا: `361b9a46259a3ae30868b527237cc6d2c37c13bb`
- `git apply --stat` / `--check`: موفق
- `git apply`: **موفق** روی شاخه `phase/19-final-audit` (بدون reset)

## فایل‌های کلیدی

| فایل | نقش |
|---|---|
| `app/Http/Controllers/SitemapController.php` | `root()`, `robots()` — تولید لحظه‌ای |
| `app/Services/SitemapCoordinator.php` | dedupe، سقف ۵۰k URL |
| `app/Services/SitemapEntrySource.php` | خواندن DB + SEO |
| `app/Services/SitemapFrontendOrigin.php` | `FRONTEND_URL` / config |
| `app/Services/SitemapXmlWriter.php` | XML streaming |
| `routes/web.php` | `GET /sitemap.xml`, `GET /robots.txt` |
| `app/OpenApi/SitemapOperations.php` | مستندات |

## معماری مالک

- بدون Scheduler/Cron/Queue/Cache/فایل snapshot — **رعایت شده** در Patch
- `public/robots.txt` استاتیک قدیمی حذف شد (ترافیک به route)

## تداخل با Task A

- `config/cors.php`, `Hotel.php`, OpenAPI Task A — **حفظ شد**
- `IMPLEMENTATION-STATUS.md` / `ROADMAP.md` — بخش Phase 18 از Patch اضافه شد (ممکن است با متن Task A هم‌پوشانی داشته باشد؛ ادغام نهایی در commit آینده)