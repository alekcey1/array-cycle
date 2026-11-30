<?php
$arr = [1, 3, 2, 4, 1];
$n = count($arr);

if ($n < 2) {
    echo "Зигзаг";
    exit;
}

if ($arr[0] == $arr[1]) {
    echo "не зигзаг";
    exit;
}

$up = $arr[1] > $arr[0];
$isZigzag = true;

for ($i = 2; $i < $n; $i++) {
    if ($up) {
        if ($arr[$i] <= $arr[$i - 1]) {
            $isZigzag = false;
        }
    } else {
        if ($arr[$i] >= $arr[$i - 1]) {
            $isZigzag = false;
        }
    }
    $up = !$up;
}

if ($isZigzag) {
    echo "Зигзаг";
} else {
    echo "не зигзаг";
}