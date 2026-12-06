# دسته‌بندی‌های عمومی مقاله

- **Route name:** `api.v1.article-categories.index`
- **روش و مسیر:** `GET / HEAD /api/v1/article-categories`
- **دسترسی:** عمومی؛ فقط دسته‌بندی فعال
- **handler:** `ArticleCategoryController@index`
- **ورودی:** ندارد.
- **پاسخ موفق:** آرایهٔ ArticleCategoryResource با ترتیب دستی پایدار.
- **خطاها:** HTTP 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
