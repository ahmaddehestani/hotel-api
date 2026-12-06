# حذف رسانهٔ درون محتوای مقاله

- **Route name:** `api.v1.admin.articles.content-media.destroy`
- **روش و مسیر:** `DELETE /api/v1/admin/articles/{article}/content-media/{media}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@deleteContentMedia`
- **ورودی:** شناسهٔ media که باید عضو collection `content` همین مقاله باشد.
- **پاسخ موفق:** data خالی؛ رسانهٔ متعلق به مقالهٔ دیگر با 404 پاسخ می‌گیرد.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
