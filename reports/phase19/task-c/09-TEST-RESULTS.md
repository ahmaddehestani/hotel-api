# Task C — نتایج تست

## SQLite (پیش‌فرض — معتبر برای Task C)

```bash
php artisan test --log-junit reports/phase19/task-c/phpunit-results.xml
```

| متریک | مقدار |
|---|---:|
| Tests | 256 |
| Passed | 249 |
| Failures | 0 |
| Errors | 0 |
| Skipped | 7 |
| Assertions | 5587 |
| زمان | ~38s |

JUnit: `reports/phase19/task-c/phpunit-results.xml`

## مقایسه با Task B

| | Task B | Task C |
|---|---:|---:|
| Passed | 171 | **249** |
| Failed | 27 | **0** |
| Errors | 51 | **0** |
| Skipped | 7 | 7 |

## Skipped (۷)

| کلاس | تعداد | علت |
|---|---:|---|
| `HotelGalleryUploadSecurityTest` | 3 | ffmpeg / تولید fixture ویدیو |
| `PromoApiTest` | 4 | `ffmpeg` و `ffprobe` در PATH نیست |

پیش‌نیاز: نصب ffmpeg و در صورت نیاز `MEDIA_TEST_OGG_AUDIO_FIXTURE` برای نمونهٔ Ogg واقعی.

## MySQL

ر.ک. `08-MYSQL-STATUS.md` — migration روی `hotel_api_phase19_test` موفق؛ suite PHPUnit با اتصال MySQL به‌خاطر گارد SQLite اجرا نشد.