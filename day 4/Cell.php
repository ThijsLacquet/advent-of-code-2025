<?php

class Cell
{
    public function __construct(
        public readonly int $x,
        public readonly int $y,
        public bool $paper,
        protected Grid $grid,
    ) {
        //
    }

    protected function getNeighbours(): array
    {
        $neighbours = [];

        $directions = [
            [-1, -1],
            [-1, 0],
            [-1, 1],
            [0, -1],
            [0, 1],
            [1, -1],
            [1, 0],
            [1, 1],
        ];

        foreach ($directions as [$dx, $dy]) {
            $neighbour = $this->grid->getCell($this->x + $dx, $this->y + $dy);

            if ($neighbour !== null) {
                $neighbours[] = $neighbour;
            }
        }

        return $neighbours;
    }

    public function getPaperNeighboursCount(): int
    {
        $count = 0;

        foreach ($this->getNeighbours() as $neighbour) {
            if ($neighbour->paper) {
                $count++;
            }
        }

        return $count;
    }
}