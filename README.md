<div align="center">
  <a href="https://tameshkflow.ir" target="_blank">
    <img src="assets/images/logo/svg/logo-lockup.svg" alt="Tameshk Flow" width="220">
  </a>

  <h1>افزونه وردپرس تمشک فلو (Tameshk Flow)</h1>

  <p>
    <strong>پل ارتباطی رسمی وردپرس و ووکامرس با پلتفرم اتوماسیون <a href="https://tameshkflow.ir">تمشک فلو</a></strong><br>
    اجرای خودکار گردش کارها با وب‌هوک، ویجت چت هوشمند (AI) و نمایش فرم‌های تمشک فلو در وردپرس
  </p>

  <p>
    <img src="https://img.shields.io/badge/WordPress-6.2%2B-21759B?logo=wordpress&logoColor=white" alt="WordPress 6.2+">
    <img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.0+">
    <img src="https://img.shields.io/badge/WooCommerce-HPOS%20Ready-96588A?logo=woocommerce&logoColor=white" alt="WooCommerce HPOS">
    <img src="https://img.shields.io/badge/License-GPLv2%2B-E11D48" alt="License GPLv2+">
  </p>
</div>

---

<div dir="rtl">

## ✨ امکانات کلیدی

- **اتوماسیون‌های وب‌هوک وردپرس و ووکامرس**
  اجرای خودکار و آنی گردش کارهای (Workflows) تمشک فلو هنگام وقوع رویدادهای سایت:
  - **هسته وردپرس:** انتشار نوشته، به‌روزرسانی نوشته، ثبت دیدگاه جدید، ثبت‌نام کاربر و ورود کاربر.
  - **ووکامرس** *(فعال‌سازی خودکار در صورت نصب بودن ووکامرس)*: ثبت سفارش جدید، تغییر وضعیت سفارش، ایجاد یا ویرایش محصول و هشدار کمبود موجودی انبار.
- **تشخیص هوشمند نشانی وب‌هوک اصلی (Production) و تست (Test)**
  کافی است نشانی اصلی (`/webhook/...`) یا نشانی تست (`/webhook-test/...`) خود را از تمشک فلو کپی کنید؛ هر دو مسیر به‌صورت خودکار شناسایی می‌شوند و می‌توانید با یک کلیک روی دکمه **«تست»**، داده نمونه (Sample Payload) ارسال کنید.
- **احراز هویت امن و هدرهای سفارشی**
  پشتیبانی از حالت‌های `بدون احراز هویت`، `Bearer Token` و `Basic Auth` (با ذخیره‌سازی رمزنگاری‌شده AES-256 در دیتابیس)، به‌همراه امکان تعریف هدرهای HTTP سفارشی و انتخاب متد درخواست (`POST`، `PUT`، `PATCH`، `GET`، `DELETE`).
- **گزارش اجراها (Execution Logs) و ارسال مجدد با یک کلیک**
  مشاهده کامل JSON ارسالی، کد وضعیت HTTP، زمان پاسخ‌گویی (به میلی‌ثانیه) و بدنه پاسخ سرور، به‌همراه امکان ارسال مجدد وب‌هوک‌های ناموفق و پاک‌سازی خودکار روزانه گزارش‌های قدیمی.
- **ویجت چت هوشمند شناور (AI Chat Widget)**
  اتصال دکمه چت شناور گوشه سایت به نود تریگر چت در تمشک فلو با دو حالت نمایش:
  - **حالت تعبیه‌شده (Embedded Chat):** بارگذاری رابط چت واکنش‌گرای تمشک فلو با تشخیص خودکار پوسته روشن/تیره سایت.
  - **حالت ویجت سبک بومی (Native Light Widget):** رابط چت بومی و قابل شخصی‌سازی که پیام‌ها را از طریق REST API وردپرس (`/wp-json/tameshk-flow/v1/chat`) با محدودیت نرخ ارسال (Rate Limiting) منتقل می‌کند.
  - امکان نمایش در **همه صفحات**، **فقط برگه‌های انتخاب‌شده** یا **به‌جز برگه‌های انتخاب‌شده**.
- **کدهای کوتاه (Shortcodes) برای نمایش فرم و چت درون‌صفحه‌ای**
  قرار دادن فرم‌ها و باکس چت تمشک فلو در هر جای محتوا، برگه‌ها یا صفحه‌سازها.
- **سازگار با ووکامرس HPOS و کاملاً دو‌زبانه (فارسی و انگلیسی)**
  پشتیبانی کامل از جداول سفارش پرسرعت ووکامرس (`custom_order_tables`) و چیدمان راست‌به‌چپ (RTL).

---

## ⚡ رویدادهای پشتیبانی‌شده

| دسته | نام رویداد | کلید رویداد (`event_key`) | زمان اجرا |
| :--- | :--- | :--- | :--- |
| **وردپرس** | انتشار نوشته | `wp.post_published` | هنگام انتشار یک نوشته جدید |
| **وردپرس** | به‌روزرسانی نوشته | `wp.post_updated` | هنگام ویرایش یک نوشته منتشرشده |
| **وردپرس** | ثبت دیدگاه جدید | `wp.comment_created` | هنگام ارسال دیدگاه جدید روی نوشته‌ها |
| **وردپرس** | ثبت‌نام کاربر | `wp.user_registered` | هنگام ایجاد حساب کاربری جدید |
| **وردپرس** | ورود کاربر | `wp.user_login` | هنگام ورود کاربر به سایت |
| **ووکامرس** | ثبت سفارش جدید | `wc.order_created` | هنگام ثبت سفارش جدید در فروشگاه |
| **ووکامرس** | تغییر وضعیت سفارش | `wc.order_status_changed` | هنگام تغییر وضعیت سفارش ووکامرس |
| **ووکامرس** | ایجاد یا به‌روزرسانی محصول | `wc.product_saved` | هنگام ایجاد یا ذخیره محصول ووکامرس |
| **ووکامرس** | کمبود موجودی محصول | `wc.low_stock` | هنگام رسیدن موجودی محصول به آستانه کمبود |

---

## 📋 پیش‌نیازها

- وردپرس نسخه **6.2** یا بالاتر
- PHP نسخه **8.0** یا بالاتر
- حساب کاربری ابری در [تمشک فلو](https://tameshkflow.ir) یا نسخه خودمیزبان (Self-Hosted) تمشک فلو
- افزونه ووکامرس *(اختیاری — فقط برای رویدادهای فروشگاهی)*

---

## 🚀 راهنمای نصب

### روش اول: نصب از طریق GitHub Releases (پیشنهادی)
1. آخرین فایل `tameshk-flow.zip` را از بخش [Releases](../../releases) دانلود کنید.
2. در پیشخوان وردپرس به مسیر **افزونه‌ها ← افزودن افزونه تازه ← بارگذاری افزونه** بروید.
3. فایل زیپ را بارگذاری و نصب کرده و سپس افزونه را **فعال** کنید.

### روش دوم: نصب دستی از مخزن گیت‌هاب
مخزن را در پوشه `wp-content/plugins` با نام `tameshk-flow` کلون کنید:

</div>

<div dir="ltr">

```bash
cd wp-content/plugins
git clone https://github.com/MehrshadDev/tameshk-flow-wordpress.git tameshk-flow
```

</div>

<div dir="rtl">

سپس از منوی **افزونه‌ها** در پیشخوان وردپرس، افزونه **تمشک فلو** را فعال کنید.

---

## ⚙️ پیکربندی و کدهای کوتاه (Shortcodes)

1. **تنظیمات عمومی (`تمشک فلو ← تنظیمات`):** نشانی سامانه تمشک فلو (به‌طور پیش‌فرض `https://tameshkflow.ir`)، مهلت زمانی وب‌هوک و مدت نگهداری گزارش‌ها را تنظیم کنید.
2. **ساخت اتوماسیون (`تمشک فلو ← اتوماسیون‌ها`):** رویداد دلخواه وردپرس یا ووکامرس را انتخاب کرده و نشانی وب‌هوک تمشک فلو را وارد کنید.
3. **چت هوشمند و فرم‌ها (`تمشک فلو ← چت و فرم‌ها`):** ویجت چت شناور را فعال کنید یا از کدهای کوتاه زیر در برگه‌ها و نوشته‌های خود استفاده کنید:

**نمایش فرم تمشک فلو در صفحه:**

</div>

<div dir="ltr">

```text
[tameshkflow_form url="https://tameshkflow.ir/webhook/YOUR-TOKEN/form" height="620"]
```

</div>

<div dir="rtl">

**نمایش باکس چت هوشمند درون صفحه:**

</div>

<div dir="ltr">

```text
[tameshkflow_chat url="https://tameshkflow.ir/webhook/YOUR-TOKEN/chat" height="540" theme="light"]
```

</div>

<div dir="rtl">

---

## 📁 ساختار پروژه

</div>

<div dir="ltr">

```text
tameshk-flow/
├── assets/             # استایل‌ها و اسکریپت‌های ادمین و فرانت‌اند، آیکون‌های SVG و لوگو
├── includes/
│   ├── Admin/          # صفحات مدیریت، منو، فایل‌های استاتیک و کنترلرهای فرم‌ها
│   ├── Database/       # ساختار جداول اختصاصی دیتابیس و ریپازیتوری‌ها
│   ├── Frontend/       # ویجت چت شناور، پروکسی REST API و کدهای کوتاه
│   ├── Integrations/   # هوک‌های رویداد هسته وردپرس و ووکامرس
│   └── Webhooks/       # رجیستری رویدادها و ارسال‌کننده درخواست‌های وب‌هوک
├── languages/          # فایل‌های ترجمه فارسی (fa_IR) و قالب POT
├── templates/          # قالب‌های نمایشی بخش مدیریت و فرانت‌اند
├── tameshk-flow.php    # فایل اصلی راه‌انداز افزونه
├── uninstall.php       # پاک‌سازی اختیاری داده‌ها هنگام حذف افزونه
└── readme.txt          # مستندات استاندارد مخزن رسمی وردپرس (WordPress.org)
```

</div>

<div dir="rtl">

---

## 🤝 مشارکت و مجوز

مشارکت‌ها، گزارش باگ‌ها و Pull Requestها با آغوش باز پذیرفته می‌شوند!
این پروژه تحت مجوز **GNU General Public License v2.0 or later** منتشر شده است — برای جزئیات بیشتر فایل [LICENSE](LICENSE) را مشاهده کنید.

</div>

---

<details>
<summary><strong>🌐 English Documentation (Click to expand)</strong></summary>

<br>

Official WordPress & WooCommerce integration plugin for **[Tameshk Flow](https://tameshkflow.ir)** — automate workflows via webhooks, embed AI chat widgets, and publish Tameshk Flow forms directly inside your WordPress site.

### Features
- **WordPress & WooCommerce Webhook Automations:** Trigger workflows on `wp.post_published`, `wp.post_updated`, `wp.comment_created`, `wp.user_registered`, `wp.user_login`, `wc.order_created`, `wc.order_status_changed`, `wc.product_saved`, and `wc.low_stock`.
- **Smart Production & Test Webhook URLs:** Paste either `/webhook/...` or `/webhook-test/...` — both endpoints are resolved automatically with one-click test payload delivery.
- **Secure Authentication & Custom Headers:** Supports `None`, `Bearer Token`, and `Basic Auth` (AES-256 encrypted storage) plus custom headers and HTTP methods.
- **Execution Logs & One-Click Retry:** Inspect outgoing payloads, HTTP codes, duration, and response bodies, and retry failed deliveries.
- **Floating AI Chat Widget & Shortcodes:** Supports Embedded & Native proxy modes, plus `[tameshkflow_form]` and `[tameshkflow_chat]` shortcodes.
- **WooCommerce HPOS Compatible & Translation Ready** (`fa_IR` included).

</details>