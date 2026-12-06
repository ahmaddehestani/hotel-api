# فهرست مدیریتی دسته‌بندی مقاله

- **Route name:** `api.v1.admin.article-categories.index`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/article-categories`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleCategoryController@index`
- **ورودی:** `page`, `per_page` (حداکثر ۱۰۰).
- **پاسخ موفق:** صفحه‌بندی ArticleCategoryResource؛ فعال و غیرفعال.
- **خطاها:** HTTP 401، 403، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
