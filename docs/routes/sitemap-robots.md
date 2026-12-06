# Sitemap و Robots

`GET /sitemap.xml` XML عمومی و `GET /robots.txt` متن عمومی تولید می‌کنند. آدرس Frontend از `FRONTEND_URL` دریافت می‌شود. در نبود دامنه معتبر پاسخ 503 است. پروکسی Frontend باید هر دو مسیر را به API هدایت کند. Sitemap به‌صورت لحظه‌ای بدون کش تولید می‌شود و بیش از سقف ۵۰ هزار URL یا ۵۰ MiB پاسخ خطا می‌دهد.
