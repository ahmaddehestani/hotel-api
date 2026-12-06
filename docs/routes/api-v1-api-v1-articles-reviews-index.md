# فهرست نظرات مقاله

- **Route name:** `api.v1.articles.reviews.index`
- **روش و مسیر:** `GET / HEAD /api/v1/articles/{article}/reviews`
- **دسترسی:** عمومی؛ فقط مقاله قابل انتشار؛ `article` برابر slug است
- **handler:** `ArticleReviewController@index`
- **ورودی:** `page`, `per_page` (حداکثر ۵۰), `rating`, `sort` (`newest`, `rating_asc`, `rating_desc`).
- **پاسخ موفق:** فهرست صفحه‌بندی‌شدهٔ نظرهای approved؛ بدون موبایل/ایمیل.
- **خطاها:** HTTP 422، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
