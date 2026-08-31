# 🎬 CINEVERSE — منصة حجز تذاكر السينما

> **مشروع تخرج / ITI — متكامل Full-Stack** باستخدام **Laravel 12 & MySQL**

مشروع **CINEVERSE** هو منصة ويب متكاملة لإدارة السينما وحجز التذاكر، طرفها الأول للزوار والطرف التاني لوحة تحكم كاملة للأدمن. شغال live على جهازك، والملف ده بيديك كل اللي محتاجه تعرضه في LinkedIn أو قدام اللجنة.

---

## 🖥️ المعاينة الحية
- افتح السيرفر: `php artisan serve` ثم اتصفح `http://127.0.0.1:8000`

---

## 🧰 التقنيات المستخدمة

| التقنية | الاستخدام |
|---|---|
| **Laravel 12** (PHP 8.2) | Backend كامل: Models, Controllers, Migrations, Middleware, Eloquent ORM |
| **MySQL** | قاعدة البيانات الرئيسية |
| **Blade + CSS مخصص** | واجهة Dark-Theme زي منصات السينما العالمية |
| **Vite + Tailwind CSS 4** | تجميعة الـ frontend assets |
| **barryvdh/laravel-dompdf** | توليد تذاكر PDF مع QR code |
| **Google Gemini AI** | مساعد ذكي داخل الموقع بيرد على أسئلة الزوار |
| **REST API (JSON)** | Endpoints عامة لعرض الأفلام |
| **Session Auth + Role Middleware** | تسجيل دخول بأدوار: `admin`, `staff`, `visitor` |

---

## ✨ المميزات

### 👤 طرف الزائر (Visitor)
1. **تصفح الأفلام الحالية** المعروضة في السينما — **22 فيلم حقيقي** (دولي + مصري) ببياناتها الصحيحة وبوستراتها الأصلية (مع بوستر، تقييم، مدة، طاقم عمل)
2. **صفحة تفاصيل الفيلم** مع مواعيد العرض المتاحة
3. **اختيار المقاعد** — خريطة مقاعد تفاعلية، كراسي VIP بسعر خاص (×1.5)
4. **حجز التذاكر** بنظام مرجع `CNV-000XX` مع منع الحجز المزدوج (server-side validation)
5. **قائمة Watchlist** — حفظ أفلام للقائمة الشخصية
6. **تذاكر PDF** — تحميل تذكرة رسمية فيها QR code جاهز للفحص
7. **مساعد الذكاء الاصطناعي** — شات عائم بيجاوب بالعربي/الإنجليزي عن الأفلام والمواعيد

### 🔐 لوحة تحكم الأدمن (Admin Dashboard)
1. **Dashboard إحصائي**: إيرادات مؤكدة، عدد الحجوزات، العملاء، أفلام — مع رسم بياني للإيرادات آخر 7 أيام + أفضل الأفلام مبيعًا
2. **إدارة الأفلام**: إضافة/تعديل/حذف/بحث/فلترة + رفع بوستر
3. **إدارة القاعات**: 2D / 3D / IMAX / VIP / Premium مع سعة ووصف وحالة تشغيل
4. **إدارة المواعيد (Showtimes)**: ربط فيلم بقالة بتاريخ ووقت وسعر
5. **إدارة الحجوزات**: عرض التفاصيل، تعديل الحالة (pending/confirmed/cancelled)، طباعة
6. **إدارة المستخدمين**: البحث والفلترة بالأدوار + حساب إحصائيات كل مستخدم
7. **صفحات إضافية**: Categories / Reports / Settings (Coming Soon)

---

## 🗂️ نموذج البيانات (Data Model)
`users` ⇄ `bookings` ⇄ `showtimes` ⇄ `movies`
`bookings` ─ `tickets` (مقعد لكل تذكرة)
`users` ─ `watchlists` ─ `movies`
`halls` ⇄ `showtimes`

**16 migration** جاهزة، و **Seeder idempotent** يملأ الداتابيز ببيانات عروض غنية في أي وقت.

---

## 🔐 حسابات الديمو (الكل: `password`)

| الدور | الإيميل | تقدر تفتح بيه |
|---|---|---|
| 🛡️ Admin | `admin.demo@cineverse.test` | `/admin` لوحة التحكم الكاملة |
| 👷 Staff | `staff.demo@cineverse.test` | بعض صفحات الإدارة |
| 🎟️ Visitor | `ahmed.visitor@cineverse.test` | الحجز، التذاكر، المشاهدة |
| 🎟️ Visitor | `sara.visitor@cineverse.test` | نفسها |

---

## 📸 لقطات الشاشة

### طرف الزائر
| | |
|---|---|
| **Landing Page** | **الرئيسية (لا يوجد تسجيل دخول مطلوب)** |
| ![landing](screenshots/landing.png) | ![visitor home](screenshots/visitor_home.png) |
| **تسجيل الدخول** | **صفحة تفاصيل الفيلم** |
| ![login](screenshots/login.png) | ![movie detail](screenshots/movie_detail.png) |
| **اختيار المقاعد والحجز** | **تذاكري (My Tickets)** |
| ![booking](screenshots/visitor_booking.png) | ![tickets](screenshots/visitor_tickets.png) |
| **قائمة المتابعة** | |
| ![watchlist](screenshots/visitor_watchlist.png) | |

### لوحة تحكم الأدمن
| | |
|---|---|
| **الداشبورد الإحصائي** | **إدارة الأفلام** |
| ![dashboard](screenshots/admin_dashboard.png) | ![movies](screenshots/admin_movies.png) |
| **إدارة المواعيد** | **إدارة القاعات** |
| ![showtimes](screenshots/admin_showtimes.png) | ![halls](screenshots/admin_halls.png) |
| **إدارة الحجوزات** | **تفاصيل حجز (فرز التذاكر + الإجمالي)** |
| ![bookings](screenshots/admin_bookings.png) | ![booking detail](screenshots/admin_booking_detail.png) |
| **إدارة المستخدمين** | **بروفايل مستخدم بإحصائياته** |
| ![users](screenshots/admin_users.png) | ![user profile](screenshots/admin_user_profile.png) |

> كل اللقطات أُلتقطت من المتصفح فعليًا — مش mockups.

---

## ▶️ سكربت الديمو التفاعلي (Terminal)
```bash
php demo_walkthrough.php        # نسخة ملونة
php demo_walkthrough.php plain  # نسخة نصية بسيطة
```
بيمشي على كل ميزات البروجكت خطوة بخطوة: الإحصائيات، كتالوج الأفلام، القاعات، المواعيد، حساب حجز تجريبي بنفس منطق الأسعار الفعلي، توليد PDF حقيقي، وفحص API — مثالي لتسجيل شاشة سريع.

---

## 🚀 طريقة التشغيل

```bash
# 1) تثبيت المتطلبات
composer install
npm install

# 2) الإعداد
copy .env.example .env
php artisan key:generate

# 3) الداتابيز
php artisan migrate --seed     # → ينفّذ DemoSeeder بالبيانات

# 4) الرابط
php artisan storage:link
php artisan serve
# افتح  http://127.0.0.1:8000

# (لو هتلعب بالـ CSS)
npm run dev
```

> لو عايز تعيد ملء بيانات الديمو في أي وقت: `php artisan db:seed`

---

## 📮 منشور مقترح لـ LinkedIn (جاهز للنسخ)

> 🎬 **CINEVERSE** — نظام حجز تذاكر سينما مبني من الصفر بـ **Laravel 12**
>
> منصة Full-Stack فيها:
> ✔️ حجز مقاعد تفاعلي بمنع الحجز المزدوج + كراسي VIP
> ✔️ تذاكر PDF بباركود/QR
> ✔️ لوحة تحكم إحصائية (إيرادات + chart + top movies)
> ✔️ CRUD كامل للأفلام والقاعات والمواعيد والمستخدمين
> ✔️ مساعد ذكاء اصطناعي (Gemini) بيرد على الزوار
> ✔️ نظام أدوار (Admin / Staff / Visitor) + REST API
>
> 🛠️ **Tech Stack:** Laravel 12 · PHP 8.2 · MySQL · Blade · Vite · Tailwind · dompdf (PDF) · Gemini AI
>
> 📁 الكود متاح على جهازي — لو حابب أوريك الديمو مباشرة أو تعليق نقدي، اتفضل 👍
>
> #Laravel #PHP #FullStack #Cinema #WebDevelopment #ITI #GraduationProject

---

## 🗒️ ملاحظات عشان العرض
- الـ `DemoSeeder` آمن للتكرار (بيعمل reset نضيف كل مرة من غير مضاعفة بيانات) — تقدر تشغّله كام مرة.
- الكتالوج كله **أفلام حقيقية** (Inception، Interstellar، Oppenheimer، عسل إسود، كيرة والجن، الممر …) و**بوستراتها الأصلية** جاية من ويكيبيديا، مع فيلم قادم فعلي (Shrek 5) لتجربة الـ Watchlist.
- الـ API: `GET /api/movies` و `GET /api/movies/{id}`.