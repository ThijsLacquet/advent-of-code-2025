<?php
require_once '../Grid.php';
require_once '../Cell.php';

$input = file_get_contents('../input.txt');

$grid = new Grid($input);

$grids = [$grid];

for ($y = 0; $y < $grid->rows; $y++) {
    for ($x = 0; $x < $grid->cols; $x++) {
        $newGrids = [];

        foreach ($grids as $grid) {
            $newGrids = array_merge($newGrids, $grid->getCell($x, $y)->stepB());
        }

        $grids = $newGrids;
    }

    echo('Row '.$y.' done, grids count: '.count($grids)."\r\n");
}

echo('Part B: '.count($grids)."\r\n");