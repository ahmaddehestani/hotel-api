# حذف مقاله

- **Route name:** `api.v1.admin.articles.destroy`
- **روش و مسیر:** `DELETE /api/v1/admin/articles/{article}`
- **دسترسی:** Sanctum Bearer و نقش `admin`
- **handler:** `ArticleController@destroy`
- **ورودی:** شناسهٔ مقاله.
- **پاسخ موفق:** data خالی؛ داده‌های وابسته طبق FKها حذف می‌شوند، User، Hotel، Landing و دسته حذف نمی‌شوند.
- **خطاها:** HTTP 401، 403، 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
