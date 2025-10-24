<?php

namespace App\Helper;

class DataHelper
{
    public static function stripSlasheDeep($value)
    {
        $value = is_array($value) ?
                    array_map('self::stripSlasheDeep', $value) :
                    stripslashes($value);
        return $value;
    }
}
