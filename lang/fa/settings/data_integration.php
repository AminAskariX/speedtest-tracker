<?php

return [
    'title' => 'یکپارچه‌سازی داده',
    'label' => 'یکپارچه‌سازی داده',

    // InfluxDB v2
    'influxdb_v2' => 'InfluxDB v2',
    'influxdb_v2_description' => 'با فعال‌سازی، همه نتایج جدید تست سرعت به InfluxDB نیز ارسال می‌شوند.',
    'influxdb_v2_enabled' => 'فعال‌سازی',
    'influxdb_v2_url' => 'URL',
    'influxdb_v2_url_placeholder' => 'http://your-influxdb-instance',
    'influxdb_v2_org' => 'سازمان',
    'influxdb_v2_bucket' => 'مخزن داده (Bucket)',
    'influxdb_v2_bucket_placeholder' => 'speedtest-tracker',
    'influxdb_v2_token' => 'توکن',
    'influxdb_v2_verify_ssl' => 'اعتبارسنجی SSL',

    // Actions
    'test_connection' => 'آزمون اتصال',
    'starting_bulk_data_write_to_influxdb' => 'شروع ارسال گروهی داده به InfluxDB',
    'sending_test_data_to_influxdb' => 'در حال ارسال داده آزمایشی به InfluxDB',

    // Test connection notifications
    'influxdb_test_failed' => 'آزمون InfluxDB ناموفق بود.',
    'influxdb_test_failed_body' => 'برای جزئیات بیشتر لاگ‌ها را بررسی کنید.',
    'influxdb_test_success' => 'داده آزمایشی به InfluxDB ارسال شد.',
    'influxdb_test_success_body' => 'داده آزمایشی ارسال شده است؛ دریافت آن را در InfluxDB بررسی کنید.',

    // Bulk write notifications
    'influxdb_bulk_write_failed' => 'ارسال گروهی داده به InfluxDB ناموفق بود.',
    'influxdb_bulk_write_failed_body' => 'برای جزئیات بیشتر لاگ‌ها را بررسی کنید.',
    'influxdb_bulk_write_success' => 'ارسال گروهی داده به InfluxDB تکمیل شد.',
    'influxdb_bulk_write_success_body' => 'داده‌ها ارسال شده‌اند؛ دریافت آن‌ها را در InfluxDB بررسی کنید.',

    // Prometheus
    'prometheus' => 'Prometheus',
    'prometheus_enabled' => 'فعال‌سازی',
    'prometheus_enabled_helper_text' => 'با فعال‌سازی، شاخص‌های هر آزمون جدید از مسیر /prometheus قابل دسترسی خواهند بود.',
    'prometheus_allowed_ips' => 'نشانی‌های IP مجاز',
    'prometheus_allowed_ips_helper' => 'فهرست IP یا محدوده CIDR (مثلاً 192.168.1.0/24) مجاز برای دسترسی به مسیر شاخص‌ها. مقدار خالی همه IPها را مجاز می‌کند.',

    // Common labels
    'org' => 'سازمان',
    'bucket' => 'مخزن داده (Bucket)',
];
