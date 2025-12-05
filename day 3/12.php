<?php

$input = explode("\n", file_get_contents('input.txt'));

$sizes = [2, 12];

foreach ($sizes as $size) {
    $count = 0;

    foreach ($input as $line) {
        $digits = str_split($line);
        $countDigits = count($digits);

        $offset = 0;
        $outputDigits = [];

        for ($i = 0; $i < $size; $i++) {
            $part = array_slice($digits, $offset, $countDigits - $size + 1 + $i - $offset);
            $max = max($part);
            $offset += array_search($max, $part) + 1;
            $outputDigits[] = $max;
        }

        $count += (int)implode('', $outputDigits);
    }

    echo("size = $size: $count \r\n");
}