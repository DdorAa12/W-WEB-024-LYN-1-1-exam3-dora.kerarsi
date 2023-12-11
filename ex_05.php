<?php

function count_island($file = null)
{
    try {
        if ($file == "" || $file == null) {
            return false;
        }

        $file = file_get_contents($file);
        str_split($file);
        for ($i = 0; $i <= strlen($file); $i++) {
            $j = 0;
            if ($file[$i] == 'w') {
                $j++;
            }
            $file = preg_replace($file, 'w', $j);
        }
        return true;
    } catch {
        return false;
    }
}
