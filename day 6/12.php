<?php

function operate(array $values, string $operation): int
{
    return match ($operation) {
        '+' => array_sum($values),
        '*' => array_product($values),
        default => throw new LogicException(),
    };
}

// File must be manually right padded with spaces
$input = explode("\n", file_get_contents('input.txt'));

/*
 * Part A
 */
$data = [];

foreach ($input as $y => $line) {
    $data[$y] = array_values(array_filter(explode(' ', $line), fn (string $part) => $part !== ''));
}

$rows = count($data) - 1;
$cols = count($data[0]);

$numbers = [];

for ($y = 0; $y < $rows; $y++) {
    $numbers[] = $data[$y];
}

$operations = $data[$rows];

$totalA = 0;

for ($x = 0; $x < $cols; $x++) {
    $numbersY = array_map(fn (array $row) => $row[$x], $numbers);
    $totalA += operate($numbersY, $operations[$x]);
}

echo("Part A: $totalA\r\n");

/*
 * Part B
 */
$data = [];

for ($y = 0; $y < $rows; $y++) {
    $data[$y] = str_split($input[$y]);
}

$charsX = count($data[0]);

// Sets are seperated by 0
$numbers = [];

for ($i = 0; $i < $charsX; $i++) {
    $numbers[] = (int) implode(array_map(fn (array $row) => $row[$i], $data));
}

$numbersSep = [];
$i = 0;

foreach ($numbers as $number) {
    if ($number === 0) {
        $i++;
        continue;
    }

    if (!isset($numbersSep[$i])) {
        $numbersSep[$i] = [];
    }

    $numbersSep[$i][] = $number;
}

$total = 0;

foreach ($numbersSep as $key => $number) {
    $total += operate($number, $operations[$key]);
}

echo("Part B: $total\r\n");