<?php

namespace App\Services;

class CheckingDate
{
    public static function businessHours()
    {
        $hour = now()->format('H');
        $day = getdate()['wday'];

        return ($hour > 8 && $hour < 18) && ($day != 0 && $day != 6);
    }
}
