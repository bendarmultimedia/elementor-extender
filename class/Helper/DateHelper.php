<?php

namespace App\Helper;

class DateHelper
{
    public static function dateDifference($date_1, $date_2, $differenceFormat = '%a')
    {
        $datetime1 = date_create($date_1);
        $datetime2 = date_create($date_2);
        $interval = date_diff($datetime1, $datetime2);

        return $interval->format($differenceFormat);
    }
    public static function addToDate($date, int $timeCount, string $timeType = 'days')
    {
        $symbol = ($timeCount > 0) ? '+' : '-';
        $timeCount = abs($timeCount);
        $date = date('Y-m-d', strtotime("$date $symbol $timeCount $timeType"));

        return $date;
    }
}
