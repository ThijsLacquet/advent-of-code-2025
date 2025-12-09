<?php
require_once('Box.php');

class Circuit
{
    public array $boxes = [];
    public int $size = 1;
    public int $smallestBoxIndex; // Used as unique identifier

    public function __construct(Box $box) {
        $this->boxes[] = $box;
        $this->smallestBoxIndex = $box->index;
    }

    /**
     * @param Box[] $boxes
     */
    public function addBoxes(array $boxes): void
    {
        foreach ($boxes as $box) {
            $this->boxes[] = $box;
            $this->size++;

            if ($box->index < $this->smallestBoxIndex) {
                $this->smallestBoxIndex = $box->index;
            }
        }
    }

    /**
     * @return bool Whether circuit was joined
     */
    public function connect(Circuit $circuit): bool
    {
        if ($this === $circuit) {
            return false;
        }

        if ($this->size < $circuit->size) {
            $small = $this;
            $large = $circuit;
        } else {
            $small = $circuit;
            $large = $this;
        }

        $large->addBoxes($small->boxes);

        foreach ($small->boxes as $box) {
            $box->circuit = $large;
        }

        return true;
    }
}