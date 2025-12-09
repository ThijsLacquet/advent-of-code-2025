<?php
require_once 'CellX.php';
require_once '../Grid.php';
require_once '../Cell.php';

$input = file_get_contents('../input.txt');

$grid = new Grid($input);

function initLine(int $cols): array
{
    $line = [];
    for ($x = 0; $x < $cols; $x++) {
        $line[] = new CellX($x);
    }

    return $line;
}

/*
 * Variables
 */
$currentLine = initLine($grid->cols);

/*
 * Start
 */
for ($x = 0; $x < $grid->cols; $x++) {
    if ($grid->getCell($x, 0)->char === 'S') {
       $currentLine[$x]->timelines = 1;
       break;
    }
}

/*
 * Step
 */
for ($y = 1; $y < $grid->rows - 1; $y++) {
    $newLine = initLine($grid->cols);

    for ($x = 0; $x < $grid->cols; $x++) {
        if ($grid->getCell($x, $y + 1)->char === '.') {
            $newLine[$x]->timelines += $currentLine[$x]->timelines;
        }

        if ($grid->getCell($x, $y + 1)->char === '^') {
            $newLine[$x - 1]->timelines += $currentLine[$x]->timelines;
            $newLine[$x + 1]->timelines += $currentLine[$x]->timelines;
        }
    }

    $currentLine = $newLine;
}

echo('Part B: '.array_sum(array_map(fn (CellX $cell) => $cell->timelines, $currentLine))."\r\n");