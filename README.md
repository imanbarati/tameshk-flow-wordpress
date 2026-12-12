# FlowBridge

**افزونهٔ متن‌باز و سفیدبرند برای اتوماسیون وردپرس و ووکامرس، همراه با اتصال مستقیم به هوش مصنوعی محلی.**

FlowBridge رویدادهای وردپرس و ووکامرس را به وب‌هوک‌های دلخواه متصل می‌کند و یک ابزارک گفت‌وگوی هوش مصنوعی به سایت می‌افزاید. برای گفت‌وگوی بومی می‌توانید از مدل‌های محلی و سرورهای سازگار با API استاندارد OpenAI استفاده کنید؛ بنابراین برای استفاده از مدل محلی نیازی به حساب ابری یا اشتراک ارائه‌دهندهٔ خاص ندارید.

## اتصال به هوش مصنوعی محلی

سازگار با:
- **Ollama** — نشانی پیش‌فرض رایج: `http://127.0.0.1:11434/v1`
- **LM Studio**
- **LocalAI**
- **llama.cpp server**
- **vLLM**
- **Jan**
- هر سروری که مسیر `POST /v1/chat/completions` را پیاده‌سازی کند.

### راه‌اندازی

1. سرور مدل محلی را اجرا کنید.
2. در پیشخوان وردپرس به **FlowBridge ← چت و فرم‌ها** بروید.
3. ابزارک شناور را فعال و حالت **Native WordPress Light Widget** را انتخاب کنید.
4. در بخش اتصال هوش مصنوعی، گزینهٔ **Local / OpenAI-compatible AI server** را انتخاب کنید.
5. نشانی پایهٔ سرور و شناسهٔ دقیق مدل را وارد کنید.
6. در صورت نیاز، کلید API را وارد کنید؛ این کلید در سمت سرور ذخیره می‌شود و به مرورگر بازدیدکنندگان ارسال نمی‌شود.

**نکتهٔ شبکه:** نشانی `127.0.0.1` به ماشینی اشاره می‌کند که وردپرس روی آن اجرا می‌شود. اگر وردپرس داخل Docker یا کانتینر دیگری اجرا می‌شود، localhost به همان کانتینر اشاره دارد، نه میزبان. در این حالت از نام میزبان یا IP قابل دسترس در شبکه استفاده کنید. سرور مدل بدون احراز هویت را مستقیماً در اینترنت عمومی قرار ندهید.

## امکانات دیگر

- رویدادهای وردپرس: انتشار و ویرایش نوشته، دیدگاه، ثبت‌نام و ورود کاربر.
- رویدادهای ووکامرس: ایجاد و تغییر وضعیت سفارش، ذخیرهٔ محصول و هشدار کمبود موجودی.
- احراز هویت وب‌هوک، هدرهای سفارشی، گزارش اجرا و ارسال مجدد.
- حفظ سازگاری با وب‌هوک‌های چت و فرم‌های خارجی.
- کدهای کوتاه برای فرم و چت درون‌صفحه‌ای.
- سازگاری با HPOS ووکامرس و رابط راست‌به‌چپ.

## پیش‌نیازها

- WordPress 6.2 یا بالاتر
- PHP 8.0 یا بالاتر
- نصب ووکامرس اختیاری است؛ فقط رویدادهای فروشگاهی به آن نیاز دارند.
- اجرای مدل محلی اختیاری است؛ هر API سازگار با OpenAI نیز قابل استفاده است.

## نصب

فایل ZIP را از بخش GitHub Releases دریافت و از پیشخوان وردپرس نصب کنید، یا پوشهٔ افزونه را در `wp-content/plugins/` قرار دهید و افزونهٔ **FlowBridge** را فعال کنید.

## سازگاری با نسخهٔ قبلی

برای جلوگیری از شکستن نصب‌های قبلی، شناسه‌های داخلی قدیمی وردپرس، نام گزینه‌های دیتابیس، مسیر REST و کدهای کوتاه حفظ شده‌اند. نام و هویت قابل مشاهدهٔ محصول FlowBridge است.

## English

FlowBridge is a white-label WordPress and WooCommerce automation bridge with local AI chat. It supports Ollama, LM Studio, LocalAI, llama.cpp server, vLLM, Jan, and any OpenAI-compatible Chat Completions endpoint.

Configure **FlowBridge → Chat & Forms**, enable the widget, select **Native WordPress Light Widget**, choose **Local / OpenAI-compatible AI server**, then enter the base URL and exact model ID. API keys are optional and are kept server-side.

The AI URL must be reachable from the WordPress server. In container deployments, `127.0.0.1` refers to the WordPress container itself. Do not expose unauthenticated inference servers to the public internet.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
