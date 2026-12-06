# فهرست مقالات منتشرشده

- **Route name:** `api.v1.articles.index`
- **روش و مسیر:** `GET / HEAD /api/v1/articles`
- **دسترسی:** عمومی
- **handler:** `ArticleController@index`
- **ورودی:** `page`, `per_page`, `category_id`, `q`, `title`, `excerpt`. `q` عنوان یا excerpt را جست‌وجو می‌کند؛ `title` و `excerpt` فیلترهای جداگانه‌اند.
- **پاسخ موفق:** صفحه‌بندی ArticleListResource؛ فقط مقاله فعال، زمان انتشار رسیده و دستهٔ فعال.
- **خطاها:** HTTP 422، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
