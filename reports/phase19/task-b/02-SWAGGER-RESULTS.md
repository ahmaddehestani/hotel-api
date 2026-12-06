# Task B — Swagger

## علت شکست اولیه (`PromoOpenApiOperations.php`)

- در `#[OA\Schema]`های `BannerPromoWrite` / `StoryGroupPromoWrite` / `StoryItemPromoWrite` از `new OA\Property(property: …, type: …)` استفاده شده بود؛ در swagger-php 6.x پارامتر `type` روی `Property` معتبر نیست و باید `schema: new OA\Schema(…)` باشد.
- در عملیات multipart بنر/استوری، `new OA\Property(property: 'file', type: 'string', format: 'binary')` همان مشکل را داشت.

## اصلاحات انجام‌شده

| فایل | تغییر |
|---|---|
| `app/OpenApi/PromoOpenApiOperations.php` | تمام Propertyهای Write و multipart به الگوی `schema:` |
| `app/OpenApi/SeoMetadataOperations.php` | همان الگو برای Schemaها و multipart |
| `app/OpenApi/ArticleOpenApiSchemas.php` | افزودن component گم‌شده `ApiSuccessAdminArticleReviewResource` |

## `php artisan l5-swagger:generate`

**وضعیت: موفق** (خروجی: `Regenerating docs default`، بدون Exception نهایی)

## شمارش (پس از تولید)

| معیار | مقدار |
|---|---|
| `operationId` در `storage/api-docs/api-docs.json` | **354** |
| مسیرهای ثبت‌شده `route:list` (شامل web + sitemap) | افزایش یافته (۲ مسیر `/sitemap.xml`, `/robots.txt`) |

تست `SwaggerDocumentationTest` هنوز **ناموفق** است:
- انتظار **۲۲۶** عملیات نام‌دار در برابر **۲۴۴** واقعی (+۲ sitemap، + routeهای گالری، و تفاوت‌های شمارشی HEAD/duplicate).
- component `AdminUserCreateRequest` و envelopeهای برخی uploadها — بدهی مستندات قدیمی (خارج محدودهٔ اصلاح حداقلی Task B).

## Banner / Story

تمام Operationهای Promo (JSON و multipart تصویر/مدیا) در `PromoOpenApiOperations.php` حفظ شدند؛ چیزی حذف نشد.