# Task B — تست‌های Sitemap

## موجود از Patch

- `SitemapRoutesTest` — دسترسی عمومی، Content-Type، FRONTEND_URL، هتل منتشرشده/slug
- `SitemapFrontendOriginTest` — دامنه
- `SitemapXmlWriterTest` — escape و lastmod

## افزوده در Task B

| فایل | پوشش |
|---|---|
| `SitemapLimitsTest` | سقف ۵۰k در Coordinator، oversize در Writer، 503 HTTP هنگام RuntimeException |
| `SitemapContentPolicyTest` | XML معتبر + namespace؛ حذف article منتشرنشده / attraction آینده |

## اجرا (هدف)

پس از `composer install` و نصب Purify، کل suite. در اجرای Task B:

- تست‌های بدون ایجاد Article/Attraction با HTML: **عبور**
- `SitemapContentPolicyTest::test_unpublished_…` و بخشی از Hotel attraction: **Purify Error**

## پوشش هنوز ناقص (فاز بعد)

- slug تاریخی در sitemap، noindex صریح SEO، تکرار URL در منبع واقعی، lastmod بین دو درخواست با دادهٔ سنگین، سقف ۵۰ MiB end-to-end با mock منبع، لیست کامل static pages