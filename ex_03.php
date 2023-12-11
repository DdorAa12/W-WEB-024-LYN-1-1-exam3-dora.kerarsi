<?php

function count_rec_str($str = null, $array = null)
{
    static $arr = array();
    if ($str == "") {
        return false;
    }
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            count_rec_str($str, $value);
        } else {
            $arr[$key] =  substr_count($value, $str);
        }
    }
    return $arr;
}
