<?php

namespace App\Support;

class HoursFormatter
{
    public static function format(float|string|int|null $hours): string
    {
        if ($hours === null) {
            return '0';
        }

        return (string) (int) floor((float) $hours);
    }
}
