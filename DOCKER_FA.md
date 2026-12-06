# 🐋 نصب نسخه فارسی با Docker

این بسته تصویر رسمی را بازنویسی نمی‌کند. از سورس همین شاخه روی پایه نسخه‌دار LinuxServer.io (`v1.15.3-ls186`) ساخته می‌شود؛ سرویس‌های اصلی Nginx، PHP، صف و زمان‌بندی و مسیر ماندگار `/config` حفظ می‌شوند. تصویر آماده عمومی جداگانه منتشر نشده است.

## نصب تازه و آزمایشی

```bash
git clone --branch fa-ir --single-branch https://github.com/AminAskariX/speedtest-tracker.git
cd speedtest-tracker
export APP_KEY="base64:$(openssl rand -base64 32)"
docker compose -f compose.fa.yaml build
docker compose -f compose.fa.yaml up -d
```

کلید ساخته‌شده را در محل امن نگهداری کنید و در اجرای بعدی همان کلید را استفاده کنید. برنامه روی `http://localhost:8080` فقط برای دسترسی محلی باز می‌شود. در نصب تازه مطابق مستندات اصلی، اطلاعات ورود اولیه را تغییر دهید. کانفیگ و SQLite در حجم `speedtest-fa-config` پایدار می‌مانند. کلید یا دیتابیس را در Git ثبت نکنید.

| متغیر | پیش‌فرض |
| --- | --- |
| APP_LOCALE | fa |
| APP_FALLBACK_LOCALE | en |
| DISPLAY_TIMEZONE | Asia/Tehran |
| HTTP_PORT | 8080 |
| APP_URL | http://localhost:8080 |

برای دامنه واقعی، Reverse Proxy و TLS را جداگانه تنظیم کنید و APP_URL را با نشانی نهایی هماهنگ کنید. برای نصب موجود، ابتدا پشتیبان کامل از `/config` و پایگاه داده تهیه کنید. این Compose برای نصب تازه است؛ حجم تولید را مستقیماً به نسخه Beta متصل نکنید.

```bash
docker compose -f compose.fa.yaml logs -f
docker compose -f compose.fa.yaml down
```

از حذف volume بدون پشتیبان خودداری کنید. تصویر پایه با برچسب نسخه مشخص شده و digest آن ثابت نشده است. وضعیت ساخت و آزمون مرورگر را در GitHub Actions بررسی کنید. استفاده از سرویس Ookla تابع شرایط اصلی آن است.

[بازگشت به README](README.md)
