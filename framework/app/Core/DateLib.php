<?php
namespace App\Core;

use Carbon\Carbon;

class DateLib 
{
    public static function getNow() {
		return Carbon::now();
	}

    public static function getDateTimeString(){
		return self::getNow()->toDateTimeString();
	}

	public static function getMobileDateTimeString($date_time) {
        return Carbon::parse($date_time)->format(config('app.mobile.format_date_time'));
    }

    public static function getMobileDateString($date) {
        return Carbon::parse($date)->format(config('app.mobile.format_date'));
    }

    public static function getDateFromString($date)
    {
        if(!$date) return null;

        return Carbon::parse($date);
    }

    public static function getTimeStampFromDate($date)
    {
        return Carbon::parse($date)
            ->timezone(env('TIME_ZONE'))
            ->timestamp;
    }

    public static function convertDateFromString($date, $format = 'Y-m-d', $from_format = 'd-m-y'){
        if(!$date)
            return null;

        return Carbon::createFromFormat($from_format, $date)
                ->timezone(env('TIME_ZONE', 'Asia/Phnom_Penh'))
                ->format($format);
    }

    public static function convertDatetoString($date, $to_format = 'd-m-Y h:i'){
        if(!$date) {
            return null;
        }

        return Carbon::parse($date)
            ->timezone(env('TIME_ZONE', 'Asia/Phnom_Penh'))
            ->format($to_format);
    }
}
