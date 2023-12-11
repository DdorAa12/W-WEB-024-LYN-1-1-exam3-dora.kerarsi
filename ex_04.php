<?php

function ord_alphlong($str = null)
{
    if ($str == null) {
        echo "n";
    }
    $str = trim($str);
    $str = preg_replace('/\s\s+/', ' ', $str);
    $sa = explode(" ", $str);
    function cmp($a, $b)
    {
        return (strlen($a) < strlen($b)) ? -1 : 1;
    }
    $sa1 = $sa;
    uasort($sa1, 'cmp');
    $sa1 = implode(" ", $sa1);
    echo $sa1;


    $sa2 = $sa;
    natcasesort($sa2);
    $sa2 = implode(" ", $sa2);
    echo $sa2;
}
