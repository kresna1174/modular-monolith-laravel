<?php

namespace Core;

use App\Models\AdmCountry;

class CountryHelper {
    
    protected static $id;

    public static function id() {
        if (!self::$id) {
            self::$id = AdmCountry::where(['iso_code' => 'ID'])->first();
        }
        return self::$id;
    }
}