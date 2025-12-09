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

$last = null;

foreach ($distances as $distance) {
    if ($distance->connect()) {
        $last = $distance;
    }
}

echo('B: '.$last->box->x * $last->box2->x."\r\n");