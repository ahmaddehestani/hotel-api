# جزئیات نظر مقاله

- **Route name:** `api.v1.admin.article-reviews.show`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/article-reviews/{review}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleReviewController@show`
- **ورودی:** شناسهٔ نظر.
- **پاسخ موفق:** AdminArticleReviewResource با اطلاعات تماس و والد مقاله.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
