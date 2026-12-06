# جایگزینی هتل‌های منتخب مقاله

- **Route name:** `api.v1.admin.articles.hotels.replace`
- **روش و مسیر:** `PUT /api/v1/admin/articles/{article}/hotels`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@replaceHotels`
- **ورودی:** `hotel_ids`: آرایه یکتا از حداکثر ۱۰۰ شناسهٔ هتل موجود؛ آرایهٔ خالی روابط را پاک می‌کند.
- **پاسخ موفق:** AdminArticleResource با ترتیب انتخاب‌شده؛ عملیات اتمیک.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
