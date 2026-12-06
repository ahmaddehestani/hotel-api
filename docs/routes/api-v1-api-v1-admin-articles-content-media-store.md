# بارگذاری تصویر یا GIF برای محتوای مقاله

- **Route name:** `api.v1.admin.articles.content-media.store`
- **روش و مسیر:** `POST /api/v1/admin/articles/{article}/content-media`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@storeContentMedia`
- **ورودی:** multipart با `file`؛ JPEG/PNG/WebP/GIF، محتوای واقعی معتبر، حداکثر ۴ MiB.
- **پاسخ موفق:** MediaResource شامل URL رسانهٔ متعلق به همین مقاله.
- **خطاها:** HTTP 401، 403، 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
