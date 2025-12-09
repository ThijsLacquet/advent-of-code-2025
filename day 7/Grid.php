<?php

class Grid
{
    protected array $cells = [];
    public int $rows;
    public int $cols;

    public function __construct(string $input)
    {
        $inputRows = explode("\n", $input);

        foreach ($inputRows as $y => $line) {
            $this->cells[$y] = [];

            foreach (str_split($line) as $x => $char) {
                $this->cells[$y][$x] = new Cell(
                    x: $x,
                    y: $y,
                    char: $char,
                    grid: $this,
                );
            }
        }

        $this->rows = count($this->cells);
        $this->cols = count($this->cells[0]);
    }

    public function getCell(int $x, int $y): ?Cell
    {
        if ($x < 0 || $x >= $this->cols || $y < 0 || $y >= $this->rows) {
            return null;
        }

        return $this->cells[$y][$x];
    }

    public function setCell(int $x, int $y, Cell $cell): void
    {
        $this->cells[$y][$x] = $cell;
    }

    public function steps(): int
    {
        $result = 0;

        for ($y = 0; $y < $this->rows; $y++) {
            for ($x = 0; $x < $this->cols; $x++) {
                $result += $this->getCell($x, $y)->step() ?? 0;
            }
        }

        return $result;
    }

    public function copy(): Grid
    {
        $grid = new Grid('');

        for ($y = 0; $y < $this->rows; $y++) {
            for ($x = 0; $x < $this->cols; $x++) {
                $grid->setCell($x, $y, new Cell(
                    x: $x,
                    y: $y,
                    char: $this->getCell($x, $y)->char,
                    grid: $grid,
                ));
            }
        }

        $grid->rows = $this->rows;
        $grid->cols = $this->cols;

        return $grid;
    }
}