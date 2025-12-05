<?php

require_once 'Grid.php';
require_once 'Cell.php';

$input = file_get_contents('input.txt');

$grid = new Grid($input);

echo('Part A: '.$grid->countForklift()."\r\n");

$total = 0;

do {
    $removed = $grid->removePaper();
    $total += $removed;
    // echo('removed: '.$removed."\n");
} while ($removed > 0);

echo('Part B: '.$total."\r\n");