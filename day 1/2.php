<?php

$input = explode("\n", file_get_contents('input.txt'));

$count = 0;
$current = 50;

foreach ($input as $line) {
    $parts = str_split($line);

    $dir = $parts[0] === 'L' ? -1 : 1;
    $diff = (int) implode(array_slice($parts, 1));

    for ($i = 0; $i < $diff; $i++) {
        $current += $dir;

        if ($current % 100 === 0) {
            $count++;
        }
    }
}

echo($count);