<?php

function srednia(array $liczby): float {
    if (empty($liczby)) {
        return 0;
    }
    return array_sum($liczby) / count($liczby);
}

function sredniaWazona(array $liczby, array $wagi): float {
    if (empty($liczby) || count($liczby) !== count($wagi)) {
        return 0;
    }

    $sumaIloczynow = 0;
    $sumaWag = array_sum($wagi);

    if ($sumaWag == 0) {
        return 0;
    }

    foreach ($liczby as $index => $liczba) {
        $sumaIloczynow += $liczba * $wagi[$index];
    }

    return $sumaIloczynow / $sumaWag;
}
echo sredniaWazona([7, 3], [8, 2]);
