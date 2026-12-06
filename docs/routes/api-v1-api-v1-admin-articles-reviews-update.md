# moderation نظر در محدودهٔ مقاله

- **Route name:** `api.v1.admin.articles.reviews.update`
- **روش و مسیر:** `PATCH /api/v1/admin/articles/{article}/reviews/{review}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleReviewController@updateForArticle`
- **ورودی:** شناسهٔ مقاله، شناسهٔ review متعلق به همان مقاله و فیلدهای moderation مجاز.
- **پاسخ موفق:** AdminArticleReviewResource؛ review متعلق به والد دیگر 404 است.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
