# Task B — تداخل Migration جاذبه‌ها

## Migrationهای مرتبط

| فایل | نقش |
|---|---|
| `2026_12_06_000005_create_attraction_tables.php` | **مرجع مصوب Phase 13:** `attraction_categories`, `attractions` (slug, content, published_at), `attraction_slug_histories`, `attraction_hotel` (`distance_meters`, `sort_order`) |
| `2026_12_03_000002_create_attractions_tables.php` | **حذف شد** — طراحی PR18 با `attraction_types` و pivot با `drive_minutes`/`walk_minutes` |
| `2026_12_03_000003_create_hotel_gallery_media_table.php` | pivot گالری مشترک — مستقل |
| `2026_12_03_000004_create_shared_media_owner.php` | مالکیت رسانه — مستقل |

## ترتیب اجرا (schema از صفر)

1. migrations قبلی پروژه تا Phase 13
2. `2026_12_03_000001` (در صورت نیاز فیلدهای gallery)
3. `2026_12_03_000003`, `000004`
4. `2026_12_06_000005` — جداول جاذبهٔ مصوب

دیگر `000002` در مسیر نیست → **`create attractions` دوباره اجرا نمی‌شود.**

## محیط‌هایی که قبلاً `000002` را اجرا کرده‌اند

- اگر فقط `000002` اجرا شده باشد، schema با مدل‌های Phase 13 **ناسازگار** است (ستون‌های `attraction_type_id` به‌جای `category` و غیره).
- اگر `000005` هرگز اجرا نشده، نیاز به **مهاجرت دستی DBA** (خارج این Task؛ بدون اجرا روی production).

## تست schema روی MySQL

**BLOCKED** — پورت 3306 پاسخ نمی‌دهد.

## تست SQLite (PHPUnit)

PHPUnit با `DB_CONNECTION=sqlite` / `:memory:` ایزوله است. `php artisan migrate:fresh` با `--env=testing` بدون override متغیرها به MySQL `.env` متصل شد و refused خورد. با همان متغیرهای `phpunit.xml` امکان migrate در artisan جداگانه نیاز به تکرار env دارد.

## اصلاح ساختاری

از `Schema::hasTable` صرفاً برای پنهان‌کردن تداخل استفاده **نشد**.