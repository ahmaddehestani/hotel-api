# حذف دسته‌بندی مقاله

- **Route name:** `api.v1.admin.article-categories.destroy`
- **روش و مسیر:** `DELETE /api/v1/admin/article-categories/{article_category}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleCategoryController@destroy`
- **ورودی:** شناسهٔ دسته‌بندی.
- **پاسخ موفق:** data خالی؛ دستهٔ دارای مقاله با HTTP 409 حذف نمی‌شود.
- **خطاها:** HTTP 401، 403، 404، 409، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
