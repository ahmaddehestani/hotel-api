# ثبت نظر مقاله

- **Route name:** `api.v1.articles.reviews.store`
- **روش و مسیر:** `POST /api/v1/articles/{article}/reviews`
- **دسترسی:** عمومی؛ بدون ثبت‌نام
- **handler:** `ArticleReviewController@store`
- **ورودی:** `author_name`, `mobile` با فرمت E.164، `rating` بین ۱ تا ۵، `body` متن ساده؛ `email` اختیاری.
- **پاسخ موفق:** ArticleReviewResource با وضعیت pending در ذخیره؛ وضعیت و اطلاعات تماس در پاسخ عمومی افشا نمی‌شوند.
- **خطاها:** HTTP 404، 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
