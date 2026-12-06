# جزئیات مقاله

- **Route name:** `api.v1.articles.show`
- **روش و مسیر:** `GET / HEAD /api/v1/articles/{article}`
- **دسترسی:** عمومی؛ پارامتر `article` برابر slug است
- **handler:** `ArticleController@show`
- **ورودی:** slug در مسیر.
- **پاسخ موفق:** ArticleResource با نویسندهٔ عمومی، دسته، هتل و لندینگ منتخب عمومی، FAQ فعال و آمار نظرات approved.
- **خطاها:** HTTP 404، 429 در صورت نامعتبر بودن ورودی، نبود منبع یا دسترسی غیرمجاز.

جزئیات سیاست انتشار، مالکیت روابط و خروجی عمومی در `docs/API.md` و قرارداد OpenAPI متناظر ثبت شده است.
