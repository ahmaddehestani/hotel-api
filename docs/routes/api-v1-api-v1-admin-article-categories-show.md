# جزئیات دسته‌بندی مقاله

- **Route name:** `api.v1.admin.article-categories.show`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/article-categories/{article_category}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleCategoryController@show`
- **ورودی:** شناسهٔ دسته‌بندی.
- **پاسخ موفق:** ArticleCategoryResource.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
