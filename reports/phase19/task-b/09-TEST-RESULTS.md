# Task B — نتایج تست

## ایزولاسیون

- PHPUnit: SQLite in-memory، `CACHE_STORE=array`, `FILESYSTEM_DISK=local` — مطابق `phpunit.xml`
- هیچ دستوری روی دیتابیس production اجرا نشد

## Suite کامل

- فرمان: `vendor/bin/phpunit --log-junit reports/phase19/task-b/phpunit-results.xml`
- JUnit: `reports/phase19/task-b/phpunit-results.xml`

| متریک | Task B |
|---|---|
| Tests | **256** (+9 نسبت به Task A) |
| Assertions | **2384** |
| Passed (محاسبه‌ای) | **171** |
| Errors | **51** |
| Failures | **27** |
| Skipped | **7** |

## مقایسه سه مرحله

| مرحله | Tests | Pass | Failed | Errors | Skipped | Assertions | Bootstrap | Swagger | MySQL | Sitemap |
|---|---:|---:|---:|---:|---:|---:|---|---|---|---|
| Baseline | 247 (232 run) | 1 | 0 | 231 | 0 | 1 | CORS fail | NOT_RUN | refused | absent |
| Task A | 247 | 156 | 84 | 0 | 7 | 2117 | OK | fail Promo | refused | absent |
| Task B | 256 | 171 | 27 | 51 | 7 | 2384 | OK | **generate OK** | BLOCKED | **patch applied** |

## تست هدف Task 1 (Article/Landing/Attraction)

تا نصب Purify: **BLOCKED** — عمدتاً Error نه Assertion failure.