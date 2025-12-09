<?php

class Grid
{
    protected array $cells = [];
    protected int $rows;
    protected int $cols;

    public function __construct(string $input)
    {
        $inputRows = explode("\n", $input);

        foreach ($inputRows as $x => $line) {
            $this->cells[$x] = [];

            foreach (str_split($line) as $y => $char) {
                $this->cells[$x][$y] = new CellX(
                    x: $x,
                    y: $y,
                    paper: $char === '@',
                    grid: $this,
                );
            }
        }

        $this->rows = count($this->cells);
        $this->cols = count($this->cells[0]);
    }

    public function getCell(int $x, int $y): ?CellX
    {
        if ($x < 0 || $x >= $this->rows || $y < 0 || $y >= $this->cols) {
            return null;
        }

        return $this->cells[$x][$y];
    }

    public function countForklift(): int
    {
        $count = 0;

        foreach ($this->cells as $row) {
            foreach ($row as $cell) {
                if ($cell->paper && $cell->getPaperNeighboursCount() < 4) {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function removePaper(): int
    {
        $removed = 0;

        foreach ($this->cells as $row) {
            foreach ($row as $cell) {
                if ($cell->paper && $cell->getPaperNeighboursCount() < 4) {
                    $cell->paper = false;
                    $removed++;
                    // echo('Removed paper at (' . $cell->x . ', ' . $cell->y . ")\r\n");
                }
            }
        }

        return $removed;
    }
}