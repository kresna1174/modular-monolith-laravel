<?php

namespace Core;

use DateTime;
use Illuminate\Support\Carbon;
use Throwable;

class DateHelper{

    public static function startDateOfMonth($period)
    {
        return $period.'-01';
    }

    public static function endDateOfMonth($period)
    {
        list($year, $month) = explode('-', $period);        
        return date('Y-m-d', strtotime("{$year}-{$month}-01 +1 month -1 day"));        
    }

    public static function timeInternal($start, $end)
    {
        $start = new DateTime($start);
        $end = new DateTime($end);    
        
        $interval = $start->diff($end);

        $totalHours = ($interval->days * 24) + $interval->h;

        $formattedDuration = sprintf('%02d:%02d:%02d', $totalHours, $interval->i, $interval->s);

        return $formattedDuration;
    }

    public static function formatToId($dates)
    {
        if (is_array($dates)) {
            $formated = [];
            foreach ($dates as $date) {
                if (!self::isValidDate($date)) {
                    continue;
                }
                $formated[] = Carbon::createFromFormat('d-m-Y', $date)->locale('id')->translatedFormat('d F Y');
            }

            return $formated;
        }

        if (!self::isValidDate($dates)) {
            return null;
        }

        return Carbon::createFromFormat('d-m-Y', $dates)->locale('id')->translatedFormat('d F Y');
    }

    public static function isValidDate($date, string $format = 'd-m-Y'): bool
    {
        try {
            return Carbon::createFromFormat($format, $date)
                ->format($format) === $date;
        } catch (Throwable $e) {
            return false;
        }
    }

}