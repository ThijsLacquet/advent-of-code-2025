<?php

$input = explode("\n", file_get_contents('input.txt'));

$count = 0;
$current = 50;

foreach ($input as $line) {
    $parts = str_split($line);

    $dir = $parts[0] === 'L' ? -1 : 1;
    $diff = (int) implode(array_slice($parts, 1));

    $current += $dir * $diff;

    if ($current % 100 === 0) {
        $count++;
    }
}

echo($count);