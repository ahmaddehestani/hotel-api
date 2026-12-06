# نتایج Syntax — پس از Task A

**دستور:** `php -l` روی `app`, `bootstrap`, `config`, `database`, `routes`, `tests` (اسکن بازگشتی)

| نتیجه | مقدار |
|---|---|
| وضعیت | **PASS** |
| خروجی | `SYNTAX_OK: all files pass php -l` |
| Fatal تکراری `Hotel::attractions()` | **رفع شد** |
| Parse Error `LandingApiTest.php` | **رفع شد** |
| Parse Error سه فایل OpenAPI Schema | **رفع شد** |

## یادداشت

- Warningهای migration دربارهٔ `use RuntimeException` (non-compound) همچنان وجود دارد؛ **Syntax معتبر** است.
- خطاهای runtime/swagger در `PromoOpenApiOperations.php` از نوع **attribute instantiation** هستند، نه `php -l` — ر.ک. `06-REMAINING-DEFECTS.md`.