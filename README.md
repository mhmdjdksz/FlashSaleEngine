<div dir="rtl">

# Flash Sale Engine (Laravel)

سرویس هسته «رزرو موقت و ثبت سفارش» برای فروش ویژه با موجودی محدود، بدون فروش بیش از موجودی.

## اجرا

</div>

<div dir="ltr">

```bash
<<<<<<< HEAD
bash setup.sh                 # فقط بار اول
=======
>>>>>>> 53471d0b5ae624f0436c1668ba97669a45093b93
docker compose up -d --build
```

</div>

<div dir="rtl">

دستور `setup.sh` اسکلت لاراول را دور کد پروژه می‌سازد و فایل‌های پروژه را بازنویسی نمی‌کند. API روی `http://localhost:8000/api` در دسترس است.

## اندپوینت‌ها

| متد | مسیر | بدنه | پاسخ‌ها |
|---|---|---|---|
| GET | `/api/products` | - | 200 |
| POST | `/api/products/{id}/reserve` | `user_id` | 201، 404، 409، 422 |
| POST | `/api/orders` | `user_id`, `reservation_id` | 201، 404، 409، 410، 422 |

- `409`: موجودی تمام شده است، یا رزرو قبلاً سفارش شده است.
- `410`: رزرو منقضی شده است.

## تست

متغیرهای محیطی Docker بر `phpunit.xml` اولویت دارند. برای اینکه دیتابیس اصلی پاک نشود، تست‌ها را این‌طور اجرا کنید:

</div>

<div dir="ltr">

```bash
docker compose run --rm --no-deps -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: \
  -e CACHE_STORE=array -e QUEUE_CONNECTION=sync app php artisan test
```

</div>

<div dir="rtl">

برای تست همزمانی واقعی روی MySQL (با بالا بودن سرویس‌ها و روی دیتابیس تازه، انتظار ۱۰ پاسخ `201` و ۹۰ پاسخ `409` را داریم):

</div>

<div dir="ltr">

```bash
cp .env.example .env
docker compose run --rm --no-deps composer install --ignore-platform-reqs
docker compose run --rm --no-deps app php artisan key:generate
docker compose up -d --build
```

</div>

<div dir="rtl">

## تصمیمات معماری

- **همزمانی:** از `SELECT ... FOR UPDATE` روی ردیف محصول استفاده شده است. شمارش و ثبت رزرو داخل یک تراکنش انجام می‌شود. ترتیب قفل‌ها همیشه «محصول و بعد رزرو» است.
- **چرا قفل دیتابیس و نه Redis:** منبع حقیقت و قفل در یک جا هستند و مشکل انقضای قفل توزیع‌شده پیش نمی‌آید. هزینه‌اش این است که خریداران یک محصول پشت سر هم پردازش می‌شوند. در ترافیک بسیار بالا می‌توان یک شمارنده اتمیک Redis یا صف ورودی جلوی آن گذاشت.
- **انقضا:** اعتبار رزرو همیشه با `expires_at` سنجیده می‌شود. تأخیر یا توقف Scheduler باعث فروش اشتباه نمی‌شود و Command فقط وضعیت و کش را به‌روز می‌کند.
- **کش:** از کلید نسخه‌دار استفاده شده که بعد از Commit افزایش می‌یابد. TTL از نزدیک‌ترین زمان انقضا بیشتر نمی‌شود. کش فقط برای نمایش است و تصمیم فروش از روی آن گرفته نمی‌شود.
- **رویداد:** `OrderPlaced` بعد از Commit ارسال می‌شود و Listener آن در صف اجرا می‌شود.
- **لایه‌ها:** Controller، سپس Service، سپس Eloquent. لایه Repository در این اندازه از پروژه اضافه نشد.

## فرض‌ها و محدودیت‌ها

- احراز هویت در صورت تسک نبود، پس `user_id` از بدنه درخواست خوانده می‌شود. در محیط واقعی باید از Sanctum استفاده شود.
- هر کاربر می‌تواند چند رزرو فعال داشته باشد، چون محدودیتی خواسته نشده بود.
- برای Production باید Nginx و PHP-FPM جایگزین `artisan serve` شوند و Rate Limit و Idempotency-Key اضافه شود.

</div>
