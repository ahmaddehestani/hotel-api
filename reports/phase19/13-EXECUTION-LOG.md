# گزارش دستورات اجراشده — Phase 19

**SHA:** `047edd0c26d063273dc60468193e4bbc790df2ac`  
**Timezone:** محلی Windows

| زمان (تقریبی) | دستور | Exit | نتیجه |
|---|---|---|---|
| شروع | `git branch --show-current` / `status` / `rev-parse` | 0 | master تمیز، SHA ثبت شد |
| شروع | `git checkout -b phase/19-final-audit` | 0 | شاخه ممیزی |
| env | `php -v` | 0 | 8.4.22 |
| env | `php -m` | 0 | extensions لیست شد |
| env | `composer --version` | 0 | 2.10.3 |
| env | `composer validate` | 0 | valid |
| env | `composer check-platform-reqs` | 0 | success |
| env | `composer audit` | 100 | curl timeout packagist |
| env | `COMPOSER_DISABLE_NETWORK=1 composer audit` | 100 | network disabled |
| env | `mysql --version` | 0 | MariaDB client 11.8.2 |
| app | `php artisan --version` | 1 | Target class [env] |
| app | `php artisan about` | 1 | همان |
| test | `php artisan test --log-junit ...` | 1 | bootstrap fail |
| test | `vendor\bin\phpunit.bat` (بدون Landing) | 2 | 232 tests, 231 errors |
| lint | `php -l` روی `app/**` | 0 | Hotel fatal + 3 OpenApi parse |
| lint | `php -l` tests/migrations/routes/config | 0 | LandingApiTest parse |
| model | `php -r "require app/Models/Hotel.php"` | 255 | redeclare attractions |
| db | `php reports/phase19/scripts/db-probe.php` | 1 | connection refused |
| routes | `export-routes.ps1` | 0 | 157 rows CSV |
| routes | شمارش admin/public در v1.php | 0 | 39 / 117 |
| git | `git show 047edd0 --name-only` | 0 | فهرست merge PR18 |
| audit | `php -m` xdebug/pcov | 0 | خالی |

## دستورات عمداً اجرا نشده

- `migrate:fresh`, `db:wipe`, `db:seed` روی هر دیتابیس
- `git reset`, `stash`, `push`, `gh pr create`
- نصب/upgrade پکیج

## یادداشت

خروجی کامل PHPUnit جزئی (~۱۱k خط) در لاگ session agent ذخیره شد؛ خلاصه در `02-TEST-RESULTS.md`.