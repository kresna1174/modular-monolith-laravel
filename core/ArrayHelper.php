<?php

namespace Core;

class ArrayHelper{

    public static function flattenArray($array) {
        $flat = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $flat = array_merge($flat, self::flattenArray($value));
            } else {
                $flat[$key] = $value;
            }
        }
        return $flat;
    }
}