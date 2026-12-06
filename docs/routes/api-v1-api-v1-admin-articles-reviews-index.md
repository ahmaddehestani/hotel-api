# فهرست نظرات یک مقاله

- **Route name:** `api.v1.admin.articles.reviews.index`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/articles/{article}/reviews`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleReviewController@index`
- **ورودی:** شناسهٔ مقاله و فیلترهای وضعیت، امتیاز، تاریخ، جستجو و موبایل دقیق.
- **پاسخ موفق:** صفحه‌بندی AdminArticleReviewResource با PII مدیریتی.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
