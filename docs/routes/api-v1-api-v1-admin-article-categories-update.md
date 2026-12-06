# ویرایش دسته‌بندی مقاله

- **Route name:** `api.v1.admin.article-categories.update`
- **روش و مسیر:** `PUT / PATCH /api/v1/admin/article-categories/{article_category}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleCategoryController@update`
- **ورودی:** فیلدهای مجاز دسته‌بندی؛ update جزئی است.
- **پاسخ موفق:** ArticleCategoryResource.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
