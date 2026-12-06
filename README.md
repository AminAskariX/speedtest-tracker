<div align="center">

# 🐇 Speedtest Tracker فارسی

**کیفیت اینترنت خود را در طول زمان بسنجید؛ نه فقط با یک تست لحظه‌ای.**

[![License](https://img.shields.io/badge/License-MIT-blue)](LICENSE.md)
![Language](https://img.shields.io/badge/Language-fa-0F766E)
![Calendar](https://img.shields.io/badge/Calendar-Solar%20Hijri-0F766E)
![Status](https://img.shields.io/badge/Status-Beta-EA580C)
[![Preview](https://img.shields.io/badge/Preview-v1.15.3--fa.1-0F766E)](RELEASE_FA.md)
[![Tests](https://github.com/AminAskariX/speedtest-tracker/actions/workflows/ci.yml/badge.svg?branch=fa-ir)](https://github.com/AminAskariX/speedtest-tracker/actions/workflows/ci.yml?query=branch%3Afa-ir)

[English](README_EN.md) · [پروژه اصلی](https://github.com/alexjustesen/speedtest-tracker)

![نمای داشبورد پروژه اصلی](.github/screenshots/dashboard.png)

</div>

## 👋 معرفی

نسخه فارسی جامعه‌محور Speedtest Tracker، ابزار متن‌باز و قابل میزبانی شخصی برای ثبت و تحلیل کیفیت اینترنت با سرویس Ookla است. داده‌ها و منطق اصلی اندازه‌گیری بدون تغییر حفظ شده‌اند.

> [!NOTE]
> نسخه فعلی Beta است؛ تمام ۳۴۸ مقدار فایل‌های اولیه و ۴۹ مقدار جدید رابط، اعلان‌ها و انتخاب زبان، مجموعاً ۳۹۷ مقدار در ۱۶ فایل زبان اختصاصی برنامه، ترجمه شده‌اند. این عدد شامل متن‌های داخلی وابستگی‌ها، اعلان‌های سخت‌کدشده یا کل رابط Filament نیست. بازبینی انسانی و آزمون بصری هنوز لازم است.

## 🚀 امکانات

| ابزار | کاربرد |
| --- | --- |
| ⚡ تست خودکار | اندازه‌گیری دوره‌ای دانلود، آپلود، پینگ و افت بسته |
| 📈 نمودار و تاریخچه | بررسی تغییر کیفیت اتصال در بازه‌های زمانی |
| 🔔 اعلان | اطلاع‌رسانی افت کیفیت بر اساس آستانه‌های تعیین‌شده؛ متن فارسی در ایمیل و Apprise |
| 📊 داده و گزارش | خروجی نتایج و یکپارچه‌سازی InfluxDB و Prometheus |
| 🔐 مدیریت | حساب‌ها، توکن API و تنظیمات آزمون |
| 🇮🇷 فارسی | رابط فارسی با fallback انگلیسی، RTL اولیه و نمایش شمسی در بخش‌های تحت پوشش |

## ✨ امکانات اختصاصی نسخه فارسی

- صفحه شروع کار، پیام‌های خطا، راهنمای پوسته و وضعیت ارزیابی آزمون‌ها به فارسی.
- تاریخ شمسی در نمودارها، کارت آخرین نتیجه، جدول‌ها و زمان آزمون بعدی.
- محتوای اعلان‌های ایمیل و Apprise به فارسی، با حفظ مسیرها و داده‌های فنی؛ کانال‌های قدیمی، بعضی عنوان‌های اعلان و متن وابستگی‌ها ممکن است انگلیسی باقی بمانند.
- انتخاب زبان فارسی، انگلیسی یا پیش‌فرض سرور از داخل پنل و صفحات عمومی، با حفظ تنظیم هر نشست.
- بسته Docker مستقل برای ساخت محلی، با حفظ زیرساخت اصلی LinuxServer.

## 🛠️ نصب و فعال‌سازی فارسی

```bash
git clone --branch fa-ir --single-branch https://github.com/AminAskariX/speedtest-tracker.git
cd speedtest-tracker
```

این شاخه سورس فارسی است. برای نصب توسعه طبق [راهنمای رسمی](https://docs.speedtest-tracker.dev/getting-started/installation) و فایل‌های پیکربندی همین checkout عمل کنید. در محیط آزمایشی یا نصب جدید، متغیرهای محیطی را تنظیم کنید:

```dotenv
APP_LOCALE=fa
APP_FALLBACK_LOCALE=en
DISPLAY_TIMEZONE=Asia/Tehran
```

پس از تغییر تنظیمات، کش پیکربندی Laravel را با `php artisan config:clear` پاک کنید. تصویر Docker رسمی حاوی تغییرات Fork نیست؛ [راهنمای Docker اختصاصی فارسی](DOCKER_FA.md) برای ساخت محلی از همین سورس آماده است. منطقه زمانی نمایش با زمان‌بندی واقعی آزمون‌ها یکسان فرض نشود؛ تنظیم Cron و زمان‌بندی را مستقل بررسی کنید.

## 📅 تقویم شمسی و RTL

بسته زبان با کد استاندارد `fa` فعال می‌شود تا از زبان و جهت راست‌چین داخلی Filament هم استفاده کند. در بخش‌های مشخص‌شده در راهنمای فارسی، تاریخ با PHP Intl و تقویم Persian در لایه نمایش تبدیل می‌شود. نصب PHP با افزونه `intl` لازم است؛ در نبود آن نمایش به فرمت اصلی بازمی‌گردد. ورودی‌های تاریخ، زمان‌بندی، API و ذخیره‌سازی میلادی/ISO باقی می‌مانند.

[راهنمای فارسی کار با ابزارها](GUIDE_FA.md) · [راهنمای Docker](DOCKER_FA.md) · [یادداشت انتشار آزمایشی](RELEASE_FA.md) · [تاریخچه تغییرات فارسی](CHANGELOG_FA.md)

## 🧪 کیفیت و مشارکت

```bash
php scripts/check-persian-locale.php
php artisan test
```

آزمون اختصاصی فهرست فایل‌ها، ساختار کلیدها و placeholderهای Laravel را با انگلیسی مقایسه می‌کند. تست برنامه و مرورگر نیز برای انتشار پایدار ضروری است.

## 📚 منابع و حقوق نشر

[مستندات رسمی](https://docs.speedtest-tracker.dev) · [راهنمای نصب](https://docs.speedtest-tracker.dev/getting-started/installation) · [Crowdin](https://crowdin.com/project/speedtest-tracker)

نسخه فارسی مستقل است؛ ترجمه رسمی در Crowdin مستلزم هماهنگی و بازبینی انسانی طبق فرایند پروژه اصلی است. مجوز MIT و حقوق نگهدارندگان محفوظ است.

**فارسی‌سازی و توسعه نسخه فارسی: م. امین عسکری | [AminAskariX.ir](https://aminaskarix.ir)**
