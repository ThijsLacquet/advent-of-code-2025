<?php
require_once('Box.php');

class Distance
{
    public float $distance;

    public function __construct(
        public readonly Box $box,
        public readonly Box $box2,
    ) {
        $this->distance = $box->getDistance($box2);
    }

    /**
     * @return bool Whether circuit was joined
     */
    public function connect(): bool
    {
        return $this->box->connect($this->box2);
    }
}