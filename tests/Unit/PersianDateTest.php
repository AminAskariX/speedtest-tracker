<?php

use App\Helpers\PersianDate;

it('formats Nowruz and the leap day using the Persian calendar', function () {
    expect(PersianDate::format(new DateTimeImmutable('2025-03-20T12:00:00Z'), 'fa', 'UTC', 'Y-m-d H:i'))
        ->toBe('۱۴۰۳/۱۲/۳۰ ۱۲:۰۰')
        ->and(PersianDate::format(new DateTimeImmutable('2026-03-21T12:00:00Z'), 'fa', 'UTC', 'Y-m-d H:i'))
        ->toBe('۱۴۰۵/۰۱/۰۱ ۱۲:۰۰');
});

it('preserves the instant and applies display timezone before calendar conversion', function () {
    $date = new DateTime('2026-03-20T21:00:00Z');
    $original = $date->format(DateTimeInterface::ATOM);

    expect(PersianDate::format($date, 'fa', 'Asia/Tehran', 'Y-m-d H:i'))
        ->toBe('۱۴۰۵/۰۱/۰۱ ۰۰:۳۰')
        ->and(PersianDate::format($date, 'fa', 'America/New_York', 'Y-m-d H:i'))
        ->toBe('۱۴۰۴/۱۲/۲۹ ۱۷:۰۰')
        ->and($date->format(DateTimeInterface::ATOM))->toBe($original);
});

it('uses compact Persian chart labels and preserves other locale formats', function () {
    $date = new DateTimeImmutable('2026-12-06T12:00:00Z');

    expect(PersianDate::format($date, 'fa', 'UTC', 'M. j - G:i', compact: true))
        ->toBe('۰۹/۱۵ ۱۲:۰۰')
        ->and(PersianDate::format($date, 'en', 'UTC', 'Y-m-d H:i'))
        ->toBe('2026-12-06 12:00');
});
