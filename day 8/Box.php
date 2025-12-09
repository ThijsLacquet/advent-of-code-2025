<?php
require_once('Circuit.php');
require_once('Box.php');

class Box
{
    public Circuit $circuit;

    public function __construct(
        public readonly int $index,
        public readonly int $x,
        public readonly int $y,
        public readonly int $z,
    ) {
        $this->circuit = new Circuit($this);
    }

    public function getDistance(Box $other): float
    {
        return sqrt(
            ($this->x - $other->x) ** 2 +
            ($this->y - $other->y) ** 2 +
            ($this->z - $other->z) ** 2
        );
    }

    /**
     * @return bool Whether circuit was joined
     */
    public function connect(Box $other): bool
    {
        return $this->circuit->connect($other->circuit);
    }
}