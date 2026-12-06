# فهرست سراسری نظرات مقاله

- **Route name:** `api.v1.admin.article-reviews.index`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/article-reviews`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleReviewController@all`
- **ورودی:** صفحه‌بندی، `article_id`, `status`, `rating`, `date_from`, `date_to`, `q`, `mobile` دقیق.
- **پاسخ موفق:** صفحه‌بندی AdminArticleReviewResource؛ شامل موبایل/ایمیل فقط در مدیریت.
- **خطاها:** HTTP 401، 403، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
