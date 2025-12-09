<?php

class CellX
{
    public function __construct(
        public readonly int $x,
        public int $timelines = 0,
    ) {
        //
    }
}