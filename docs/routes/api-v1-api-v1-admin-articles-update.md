# ویرایش مقاله

- **Route name:** `api.v1.admin.articles.update`
- **روش و مسیر:** `PUT / PATCH /api/v1/admin/articles/{article}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@update`
- **ورودی:** فیلدهای مجاز ArticleRequest؛ `author_id` فقط به User موجود قابل تغییر است.
- **پاسخ موفق:** AdminArticleResource؛ تغییر slug مقدار قبلی را در تاریخچه نگه می‌دارد.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
