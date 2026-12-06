# بارگذاری تصویر شاخص مقاله

- **Route name:** `api.v1.admin.articles.featured-image.store`
- **روش و مسیر:** `POST /api/v1/admin/articles/{article}/featured-image`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@storeFeaturedImage`
- **ورودی:** multipart با `file`؛ JPEG/PNG/WebP حداکثر ۴ MiB و اعتبارسنجی محتوای واقعی.
- **پاسخ موفق:** MediaResource؛ تصویر قبلی در collection تک‌فایلی جایگزین می‌شود.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
