<?php

namespace App\Helpers;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Support\Carbon;
use IntlDateFormatter;

class PersianDate
{
    // Presentation only: do not mutate the source timestamp or database timezone.
    public static function format(DateTimeInterface $date, string $locale, string $timezone, string $fallbackFormat, bool $compact = false): string
    {
        $local = DateTimeImmutable::createFromInterface($date)->setTimezone(new DateTimeZone($timezone));

        if ($locale !== 'fa' || ! class_exists(IntlDateFormatter::class)) {
            return $local->format($fallbackFormat);
        }

        $formatter = new IntlDateFormatter(
            'fa_IR@calendar=persian;numbers=arabext',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            $timezone,
            IntlDateFormatter::TRADITIONAL,
            $compact ? 'MM/dd HH:mm' : 'yyyy/MM/dd HH:mm',
        );

        $formatted = $formatter->format($local);

        return $formatted === false ? $local->format($fallbackFormat) : $formatted;
    }

    public static function forTable(mixed $state): ?string
    {
        if (blank($state)) {
            return null;
        }

        return self::format(Carbon::parse($state), 'fa', config('app.display_timezone'), config('app.datetime_format'));
    }
}
