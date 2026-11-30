<?php

$arr = [1, 2, 3, 4, 5];

$sorted = true;

for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] < $arr[$i - 1]) {
        $sorted = false;
    }
}

if ($sorted) {
    echo "Массив отсортирован по возрастанию";
} else {
    echo "Массив не отсортирован по возрастанию";
}