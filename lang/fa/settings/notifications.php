<?php

return [
    'title' => 'اعلان‌ها',
    'label' => 'اعلان‌ها',

    // Database notifications
    'database' => 'پایگاه داده',
    'database_description' => 'اعلان‌های این کانال زیر آیکون 🔔 در سربرگ نمایش داده می‌شوند.',
    'test_database_channel' => 'آزمون کانال پایگاه داده',

    // Mail notifications
    'mail' => 'ایمیل',
    'recipients' => 'گیرندگان',
    'test_mail_channel' => 'آزمون کانال ایمیل',

    // Apprise notifications
    'apprise' => 'Apprise',
    'enable_apprise_notifications' => 'فعال‌سازی اعلان‌های Apprise',
    'apprise_server' => 'سرور Apprise',
    'apprise_server_url' => 'نشانی سرور Apprise',
    'apprise_server_url_helper' => 'نشانی سرور Apprise باید به /notify ختم شود.',
    'apprise_verify_ssl' => 'اعتبارسنجی SSL',
    'apprise_channels' => 'کانال‌های اعلان',
    'apprise_channel_url' => 'نشانی سرویس',
    'apprise_hint_description' => 'Apprise ارسال اعلان به بیش از ۹۰ سرویس را ممکن می‌کند. باید سرور Apprise داشته باشید و نشانی سرویس‌ها را در زیر تنظیم کنید.',
    'apprise_channel_url_helper' => 'از قالب URL مخصوص Apprise استفاده کنید. نمونه: discord://WebhookID/Token, slack://TokenA/TokenB/TokenC',
    'apprise_save_to_test' => 'برای آزمون اعلان، تنظیمات را ذخیره کنید.',
    'test_apprise_channel' => 'آزمون Apprise',
    'apprise_channel_url_validation_error' => 'نشانی Apprise نامعتبر است. باید از قالب Apprise (مانند discord:// یا slack://) استفاده شود، نه http:// یا https://. مستندات Apprise را ببینید.',

    // Webhook
    'webhook' => 'وب‌هوک',
    'webhooks' => 'وب‌هوک‌ها',
    'test_webhook_channel' => 'آزمون کانال وب‌هوک',
    'webhook_hint_description' => 'این وب‌هوک‌ها عمومی هستند. برای نمونه Payload و جزئیات پیاده‌سازی، مستندات را ببینید. برای سرویس‌هایی مانند Discord و Ntfy از Apprise استفاده کنید.',

    // Common notification messages
    'notify_on_every_speedtest_run' => 'اعلان برای هر تست زمان‌بندی‌شده تکمیل‌شده',
    'notify_on_every_speedtest_run_helper' => 'برای هر تست زمان‌بندی‌شده تکمیل‌شده، فقط در صورت سالم بودن یا نداشتن معیار ارزیابی، اعلان ارسال می‌شود.',
    'notify_on_threshold_failures' => 'اعلان عبور از آستانه در تست‌های زمان‌بندی‌شده',
    'notify_on_threshold_failures_helper' => 'اگر تست زمان‌بندی‌شده از هر یک از آستانه‌های تنظیم‌شده عبور کند، اعلان ارسال می‌شود.',

    // Test notification messages
    'test_notifications' => [
        'database' => [
            'ping' => 'من می‌گویم: ping',
            'pong' => 'شما می‌گویید: pong',
            'received' => 'اعلان آزمایشی پایگاه داده دریافت شد!',
            'sent' => 'اعلان آزمایشی پایگاه داده ارسال شد.',
        ],
        'mail' => [
            'add' => 'گیرندگان ایمیل را اضافه کنید!',
            'sent' => 'اعلان آزمایشی ایمیل ارسال شد.',
        ],
        'webhook' => [
            'add' => 'نشانی وب‌هوک‌ها را اضافه کنید!',
            'sent' => 'اعلان آزمایشی وب‌هوک ارسال شد.',
            'failed' => 'ارسال اعلان وب‌هوک ناموفق بود.',
            'payload' => 'آزمون اعلان وب‌هوک',
        ],
    ],

    // Helper text
    'threshold_helper_text' => 'اعلان‌های آستانه به مسیر /fail در URL ارسال می‌شوند.',
];
