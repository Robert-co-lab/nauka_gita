<?php

function srednia(array $liczby): float {
    if (empty($liczby)) {
        return 0;
    }
    return array_sum($liczby) / count($liczby);
}
