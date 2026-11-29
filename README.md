# تيره — دليل خدمات القرية (Tera Community)

موقع كامل لقرية **تيره**: دليل خدمات يجمع المطاعم والكافيهات والعيادات والصيدليات والمدرسين والسناتر والمحلات والمواصلات،
مع لوحة تحكم للأدمن بس هي اللي تضيف وتعدّل كل حاجة، وصفحات خاصة بالقرية (تاريخها، إنجازاتها، شهداؤها، أخبار المجتمع، العروض).


## تصميم وتطوير

**Ismail Mohamed** — [github.com/0x15b3f](https://github.com/0x15b3f)

**محمد فوزي**

## الموقع المباشر

**https://tera-app.infinityfree.me/**

## تطبيق أندرويد (APK)

- ملف التطبيق: [`releases/tera.apk`](releases/tera.apk) (حمّله على أندرويد وثبّته، وفعّل "تثبيت من مصادر غير معروفة" لو طلب).
- أو افتح الموقع من Chrome واختار **Install app** (PWA)، وعلى آيفون: Safari > مشاركة > Add to Home Screen.

---

- **الستاك:** Laravel 12 + Livewire 3 (بدون Vite وبدون أي build للـ front-end، CSS عادي).
- **الواجهة:** نفس تصميم الـ 16 شاشة المعتمد، RTL بالعربي، خط Cairo.
- **قاعدة البيانات:** SQLite جاهزة من غير أي إعداد (وتقدر تحوّلها MySQL بسطرين في `.env`).
- **الاختبارات:** 21 اختبار Feature بتغطي الصفحات العامة، لوحة التحكم، والفورمات.

---

## 1) التشغيل السريع

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # لو الملف مش موجود
php artisan migrate --seed
php artisan storage:link              # لو هتستخدم رفع صور
php artisan serve
```

افتح `http://localhost:8000` للموقع، و`http://localhost:8000/admin` للوحة التحكم.

### حساب الأدمن (اللي بيتعمل مع `--seed`)

| | |
|---|---|
| الإيميل | `admin@tera.local` |
| الباسورد | `tera-admin` |

بتتقدر تغيّرهم من `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`) قبل أول `migrate --seed`،
أو من **لوحة التحكم ← الإعدادات ← حساب الأدمن** بعد الدخول. **غيّر الباسورد قبل الرفع على السيرفر.**

---

## 2) صفحات الموقع

| الرابط | الصفحة |
|---|---|
| `/` | الرئيسية: التصنيفات، العروض، الأقرب ليك، آخر خبر |
| `/c/{slug}` | صفحة تصنيف (`restaurants`, `clinics`, `pharmacies`, `teachers`, `centers`, `supermarkets`, `butchers`, `transport`, `crafts`, `eservices`, `mobile`, `attara`, `ads`, `cafes`) |
| `/p/{slug}` | صفحة مكان: مواعيد العمل، الخدمات، الصور، أزرار اتصال/واتساب/اتجاهات |
| `/store/{slug}` | نفس صفحة المكان (رابط بديل للمحلات) |
| `/nearby` | حواليك: خريطة + أقرب الأماكن حسب موقع الزائر (Geolocation) |
| `/offers` | العروض والإعلانات |
| `/community` | مجتمع القرية: أخبار، مفقودات، وظائف |
| `/teachers` + `/t/{slug}` | المدرسين والسناتر + صفحة كل مدرس (الجدول والأسعار) |
| `/about` | عن القرية: الأرقام، التاريخ، الإنجازات |
| `/martyrs` | صفحة شهداء القرية |
| `/drivers` | أرقام سواقين المواصلات |
| `/search` | بحث في الأماكن والمدرسين |
| `/more` | كل التصنيفات وصفحات القرية |
| `/contact` | نموذج «كلمنا» (إضافة إعلان / معلومة / اسم شهيد) |

روابط قديمة من التصميم شغالة برضه: `/eservices` و`/mobile` و`/attara` و`/ads` بتفتح التصنيف بتاعها.

---

## 3) لوحة التحكم

`/admin` بعد الدخول:

- **لوحة التحكم:** عدد الأماكن، العروض النشطة، الأخبار، زيارات النهارده، وآخر الإضافات.
- **الأماكن والخدمات:** إضافة/تعديل/حذف، إظهار وإخفاء، الخدمات (tags)، مواعيد العمل (يفتح/يقفل/٢٤ ساعة/مقفول الجمعة).
- **التصنيفات:** إضافة وتعديل الترتيب والأيقونة واللون.
- **المدرسين والسناتر:** النوع، المادة، المراحل، السعر، المواد، نبذة، حالة «يستقبل طلاب جدد».
- **العروض والإعلانات:** الشارة، نص الزرار، تاريخ البداية والنهاية، عرض مميز.
- **أخبار المجتمع:** خبر/مفقودات/وظيفة/من فيسبوك + رفع صورة.
- **سواقين المواصلات** و**شهداء القرية** و**صفحة عن القرية** (النصوص، التاريخ، الإنجازات، الأرقام).
- **طلبات ورسايل:** كل اللي بييجي من نموذج «كلمنا»، مع حالات (جديد / تمت القراءة / تم).
- **الإعدادات:** اسم الموقع، نصوص الهيرو، **إحداثيات القرية**، اسم الأدمن، وحساب الأدمن.

---

## 4) قاعدة البيانات

| الجدول | الوظيفة |
|---|---|
| `users` | الأدمن (`is_admin`) |
| `categories` | التصنيفات: الاسم، slug، الأيقونة، اللون، الترتيب |
| `places` | الأماكن: التصنيف، الوصف، العنوان، التليفون/واتساب، الإحداثيات، التقييم، الحالة |
| `opening_hours` | مواعيد العمل لكل يوم (`day_of_week` 0=الأحد … 6=السبت) |
| `tags` | خدمات المكان / مواد المدرس (morph) |
| `photos` | صور الأماكن (morph) |
| `teachers` + `teacher_slots` | المدرسين والسناتر + جدول المجموعات |
| `offers` | العروض والإعلانات |
| `posts` | أخبار المجتمع |
| `martyrs` | شهداء القرية |
| `drivers` | سواقين المواصلات |
| `about_items` | عناصر صفحة القرية (تاريخ / إنجازات) |
| `stats` | أرقام صفحة «عن القرية» |
| `settings` | إعدادات الموقع (key/value) |
| `messages` | طلبات ورسايل نموذج «كلمنا» |
| `page_views` | عدّاد زيارات للوحة التحكم |

**العلاقات:** `Category 1—* Place`، `Place 1—* OpeningHour`، `Place 1—* Offer`، `Place 1—* Tag`، `Place 1—* Photo`، `Teacher 1—* TeacherSlot`، `Teacher 1—* Tag`.

### اللوجيك المهم

- **«مفتوح الآن»:** `Place::statusLabel()` بيقارن الوقت الحالي (توقيت `Africa/Cairo`) بمواعيد اليوم، وبيراعي الورديات اللي بتعدّي نص الليل والجمعة المقفولة.
- **المسافة:** `Place::withDistance($places, $lat, $lng)` بيحسب Haversine بالـ PHP (شغال على SQLite و MySQL من غير أي extension) وبيضيف `distance` بالمتر لكل مكان.
- **حواليك:** المتصفح بيطلب موقع الزائر، ولو رفض بيرجع لمركز القرية اللي في الإعدادات.
- **البحث:** على اسم المكان والوصف والتصنيف والخدمات، وكمان على المدرسين والمواد.
- **الزيارات:** middleware `RecordPageView` بيسجل زيارة لكل صفحة عامة (بيتجاهل `/admin` و `/livewire`).

### الإعدادات (جدول `settings`)

`site.name`، `site.tagline`، `site.hero_title`، `site.hero_sub`، `site.phone`، `site.whatsapp`،
`site.village_lat`، `site.village_lng`، `about.intro`، `martyrs.intro`، `admin.greeting_name`.

**مهم:** `site.village_lat/lng` هي إحداثيات القرية اللي بتتحسب عليها المسافات — ظبّطها من لوحة التحكم.

---

## 5) البيانات التجريبية

`php artisan db:seed` بيعمل 14 تصنيف، 40 مكان، 6 مدرسين/سناتر، 5 عروض، 4 أخبار، 3 سواقين، وأرقام صفحة القرية.
كلها بيانات تجريبية بأسامي وتليفونات مصرية (010/011/012) عشان تشوف الموقع شغال، وبعد كده تعدّلها أو تمسحها
من لوحة التحكم وتضيف بيانات القرية الحقيقية. ملفات البيانات في `database/seeders/data/places.php`.

---

## 6) الاختبارات

```bash
php artisan test
```

21 اختبار: كل الصفحات العامة بتفتح، المكان المخفي بيرجع 404، الأدمن بس اللي بيدخل لوحة التحكم،
إنشاء مكان (بالخدمات والمواعيد)، تصنيف، شهيد، فورم «كلمنا» (بما فيه رفض رقم غلط)، والبحث والفلاتر و«حواليك».

---

## 7) النشر

**VPS / أي سيرفر فيه PHP 8.2+ و Composer:**

```bash
git clone <repo> tera && cd tera
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

الـ web root يبقى على مجلد `public/`.

**استضافة مشتركة (cPanel):** ارفع المشروع في مجلد برّه `public_html` ووجّه الدومين على `public/`،
أو حط محتوى `public/` في `public_html` وعدّل `index.php` لمسار `vendor/autoload.php`،
وتأكد إن `storage/` و `bootstrap/cache/` قابلة للكتابة.

**قبل الرفع:** غيّر باسورد الأدمن، وخلي `APP_ENV=production` و `APP_DEBUG=false`.

---

## 8) هيكل المشروع

```
app/
  Livewire/            صفحات الموقع (Home, CategoryPage, PlacePage, NearbyPage, …)
  Livewire/Admin/      لوحة التحكم (Places, Categories, Teachers, Offers, Posts, …)
  Http/Middleware/     EnsureUserIsAdmin, RecordPageView
  Models/              Category, Place, OpeningHour, Teacher, Offer, Post, Martyr, Driver, …
  Support/helpers.php  ar_num(), distance_label(), wa_link(), tel_link(), maps_link(), setting()
resources/views/
  components/layouts/  app.blade.php (الموقع) و admin.blade.php (اللوحة)
  components/partials/ icons, ihead, bnav, place-card, offer-card, post-card, side, atop, pager
  livewire/            views الصفحات العامة
  livewire/admin/      views لوحة التحكم
database/
  migrations/          كل الجداول
  seeders/             بيانات تجريبية مصرية (data/places.php)
routes/web.php         كل الروابط
public/css/app.css     التصميم (نفس تصميم الشاشات المعتمد)
```

`design/` فيه ملفات التصميم الأصلية (16 شاشة + الدياجرامات + دليل الهوية)، و `blade/` هي النسخة الأولى
من الـ views قبل ما المشروع يبقى Laravel كامل — الاتنين للتاريخ بس، المشروع الحالي في الجذر.

---

## 9) ملاحظات وخطوات جاية (اختياري)

- **إحداثيات القرية:** البيانات التجريبية محسوبة حول إحداثيات افتراضية — ظبّط `site.village_lat/lng`
  من الإعدادات على موقع القرية الحقيقي، وبعدها المسافات في «حواليك» هتبقى صح.
- **الخريطة:** «حواليك» فيها خريطة SVG مبنية على التصميم. لو عايز خريطة حقيقية (Google Maps / Mapbox)
  محتاج API key، والكود جاهز يستقبل الإحداثيات من `places.lat/lng`.
- **الصور:** رفع الصور في «أخبار المجتمع» شغال على `storage/app/public` — محتاج `php artisan storage:link`.
  صور الأماكن موجودة في الجدول بس لسه مفيش شاشة رفع ليها في اللوحة (سهلة نضيفها بعدين).
- **تقييمات الزوار:** التقييمات حاليًا بتتكتب من اللوحة. لو عايز الزوار يقيّموا، محتاج جدول `reviews` وحساب متوسط.
- **نسيت الباسورد:** مفيش «نسيت الباسورد» على اللوحة (أدمن واحد). تغيّره من الإعدادات أو بـ `php artisan tinker`.
