<?php

namespace App\Helpers;

use DateInterval;
use Exception;

class TimeHandling
{
    public static function TimeToSeconds($time)
    {
        if ($time == 0) {
            return 0;
        }
        [$h, $m, $s] = explode(':', $time);

        return ($h * 3600) + ($m * 60) + $s;
    }

    public static function SecondsToTime($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    public static function parseIso8601Duration(string $iso8601Duration): array
    {
        try {
            $interval = new DateInterval($iso8601Duration);
            $hours = $interval->h;
            $minutes = $interval->i;
            $seconds = $interval->s;

            // إذا كان الفيديو أطول من 24 ساعة، DateInterval لا تضيفها إلى 'h' مباشرة
            if ($interval->days > 0) {
                $hours += $interval->days * 24;
            }

            return [
                'hours' => $hours,
                'minutes' => $minutes,
                'seconds' => $seconds,
            ];
        } catch (Exception $e) {
            return ['hours' => 0, 'minutes' => 0, 'seconds' => 0];
        }
    }

    public static function iso8601ToSeconds(string $iso8601Duration): int
    {
        try {
            $interval = new DateInterval($iso8601Duration);

            return ($interval->days * 24 * 60 * 60) +
                   ($interval->h * 60 * 60) +
                   ($interval->i * 60) +
                    $interval->s;
        } catch (Exception $e) {
            return 0;
        }
    }
}
