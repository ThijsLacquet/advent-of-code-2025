<?php
require_once 'Space.php';
require_once 'Box.php';
require_once 'Distance.php';
require_once 'Circuit.php';

$input = file_get_contents('input.txt');

$space = new Space($input);

// Flatten multi dimensional array, avoid duplicate in other direction
array_walk_recursive($space->distances, function(?Distance $distance) use (&$distances) {
    if ($distance?->box?->index < $distance?->box2?->index) {
        $distances[] = $distance;
    }
});

// Sort distances
usort($distances, function (Distance $a, Distance $b) {
    if ($a === $b) {
        return 0;
    }

    return ($a < $b) ? -1 : 1;
});

/*
 * Connect 1000 shortest distances
 */
for ($i = 0; $i < 1000; $i++) {
    $distances[$i]->connect();
}

// Get subcircuits
$circuits = $space->getCircuits();

// Sort sizes in reverse
usort($circuits, function (Circuit $a, Circuit $b) {
    if ($a === $b) {
        return 0;
    }

    return ($a->size > $b->size) ? -1 : 1;
});

echo('A: '.$circuits[0]->size * $circuits[1]->size * $circuits[2]->size."\r\n");