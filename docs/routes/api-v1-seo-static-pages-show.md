# SEO عمومی صفحات ثابت

`GET /api/v1/seo/static-pages/{key}` داده resolved صفحه ثابت مجاز را ارائه می‌دهد. مقدار `canonical_path` مستقل از دامنه است. `canonical_url` ابتدا از override و سپس از `FRONTEND_URL` معتبر استفاده می‌کند و بدون این دو null است. مقادیر index و follow مستقل‌اند. صفحه نامعتبر 404 می‌دهد. خروجی فقط داده مصرف Frontend است.
