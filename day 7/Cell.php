<?php

class Cell
{
    public function __construct(
        public readonly int $x,
        public readonly int $y,
        public string $char,
        protected Grid $grid,
    ) {
        //
    }

    /**
     * @return int|null null when nothing happened, int for the amount of splits
     */
    public function step(): ?int
    {
        if ($this->char === '.') {
            return null;
        }

        if ($this->char === 'S') {
            $this->grid->getCell($this->x, $this->y + 1)->char = '|';
            return 0;
        }

        if ($this->char === '|') {
            $below = $this->grid->getCell($this->x, $this->y + 1);
            if ($below?->char === '.') {
                $below->char = '|';
                return 0;
            }

            if ($below?->char === '^') {
                $this->grid->getCell($this->x - 1, $this->y + 1)->char = '|';
                $this->grid->getCell($this->x + 1, $this->y + 1)->char = '|';
                return 1;
            }
        }

        return null;
    }

    /**
     * @return array<array-key, Grid>
     */
    public function stepB(): array
    {
        if ($this->char === '.') {
            return [$this->grid];
        }

        if ($this->char === 'S') {
            $this->grid->getCell($this->x, $this->y + 1)->char = '|';
            return [$this->grid];
        }

        if ($this->char === '|') {
            $below = $this->grid->getCell($this->x, $this->y + 1);
            if ($below?->char === '.') {
                $below->char = '|';
                return [$this->grid];
            }

            if ($below?->char === '^') {
                $gridLeft = $this->grid->copy();
                $gridRight = $this->grid;

                $gridLeft->getCell($this->x - 1, $this->y + 1)->char = '|';
                $gridRight->getCell($this->x + 1, $this->y + 1)->char = '|';

                return [$gridLeft, $gridRight];
            }
        }

        return [$this->grid];
    }
}