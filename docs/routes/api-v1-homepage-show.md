# GET /api/v1/homepage

داده‌های عمومی صفحه اصلی را در envelope استاندارد `data` و `message` بازمی‌گرداند. احراز هویت لازم نیست.

کلیدهای `data`: `banners`, `stories`, `featured_cities`, `featured_hotels`, `latest_articles`, `featured_articles`, `featured_landings`, `faqs`, `seo`. بخش‌های فهرستی خالی به صورت آرایه خالی بازگردانده می‌شوند. قیمت هتل از قیمت پایه موجود محاسبه می‌شود و در صورت نبود قیمت معتبر `null` است. این endpoint در این مرحله کش ندارد.

API عمومی است و bearer token لازم ندارد. در حال حاضر کش تجمیعی فعال نیست؛ محتوا و قیمت از داده‌های فعلی خوانده می‌شوند. اجرای تست و Swagger در Phase 19 لازم است.
