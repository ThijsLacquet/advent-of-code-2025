<?php
require_once 'Box.php';
require_once 'Distance.php';

class Space
{
    /**
     * @var Box[]
     */
    public array $boxes = [];

    /**
     * @var Distance[][]
     */
    public array $distances = [];

    public function __construct(string $input) {
        $boxStrings = explode("\n", $input);

        foreach ($boxStrings as $index => $boxString) {
            $this->boxes[] = new Box($index, ...explode(',', $boxString));
        }

        for ($i = 0; $i < count($this->boxes); $i++) {
            for ($j = 0; $j < count($this->boxes); $j++) {
                if ($i === $j) {
                    $this->distances[$i][$j] = null;
                    continue;
                }

                $this->distances[$i][$j] = new Distance($this->boxes[$i], $this->boxes[$j]);
            }
        }
    }

    /**
     * @return Circuit[]
     */
    public function getCircuits(): array
    {
        $circuits = [];

        foreach ($this->boxes as $box) {
            $circuit = $box->circuit;
            $circuits[$circuit->smallestBoxIndex] = $circuit; // Use smallestBoxIndex as unique key
        }

        return $circuits;
    }
}