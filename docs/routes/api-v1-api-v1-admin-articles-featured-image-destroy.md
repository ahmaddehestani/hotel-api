# حذف تصویر شاخص مقاله

- **Route name:** `api.v1.admin.articles.featured-image.destroy`
- **روش و مسیر:** `DELETE /api/v1/admin/articles/{article}/featured-image`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@deleteFeaturedImage`
- **ورودی:** بدون بدنه.
- **پاسخ موفق:** data خالی.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
