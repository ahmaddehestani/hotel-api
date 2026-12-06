# جزئیات مدیریتی مقاله

- **Route name:** `api.v1.admin.articles.show`
- **روش و مسیر:** `GET / HEAD /api/v1/admin/articles/{article}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@show`
- **ورودی:** شناسهٔ مقاله.
- **پاسخ موفق:** AdminArticleResource با slugهای پیشین، FAQ و روابط منتخب شامل موارد غیرفعال.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
