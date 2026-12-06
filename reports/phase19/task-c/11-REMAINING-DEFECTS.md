# Task C — موارد باز و موانع

## تست

| مورد | شدت | توضیح |
|---|---|---|
| ۷ تست skipped | پایین | نیاز به ffmpeg/ffprobe و fixture ویدیو |
| Harness MySQL | متوسط | گارد `TestCase` فقط SQLite — suite کامل روی MariaDB در همین repo اجرا نمی‌شود بدون طراحی جدید |

## محیط / انتشار

| مورد | توضیح |
|---|---|
| دیتابیس اصلی `hotel_api` | عمداً در PHPUnit استفاده نشد |
| `hotel_api_phase19_test` | پس از `migrate:fresh` حاوی schema خالی تست است — در صورت نیاز DROP توسط مالک |

## امنیت (یافتهٔ خارج از محدودهٔ اصلاح این task)

- ممیزی امنیت جداگانه در `reports/phase19/06-SECURITY-AUDIT.md`؛ در این task تغییر عمدی gate امنیتی انجام نشد

## Swagger / مستندات

- `storage/api-docs/api-docs.json` با منبع `app/OpenApi` هم‌راستا است؛ هم‌زمان با merge، regenerate در CI پیشنهاد می‌شود