<?php

$input = explode("\n", file_get_contents('input.txt'));

$ranges = [];
$ids = [];

foreach($input as $line) {
    $parts = explode('-', $line);

    if (count($parts) == 2) {
        $ranges[] = $parts;
    } else if (count($parts) == 1) {
        $ids[] = $parts[0];
    }
}

$freshCount = 0;

foreach($ids as $id) {
    foreach($ranges as $range) {
        if ($id >= $range[0] && $id <= $range[1]) {
            $freshCount++;
            continue 2;
        }
    }
}

echo("Part A: $freshCount\r\n");

/*
 * Part B
 */

$boundaries = [];

foreach ($ranges as $range) {
    $boundaries[] = (int) $range[0];
    $boundaries[] = (int) $range[1];
}

// Get the unique boundaries and sort them
$boundaries = array_unique($boundaries, SORT_NUMERIC);
sort($boundaries);

// For all ranges, split them up at the boundaries, but do not include the boundaries, since they might overlap.
// Afterwards, overlapping ranges must be an exact duplicate.
$rangesAtBoundaries = [];
foreach ($ranges as $range) {
    $startIndex = array_search((int)$range[0], $boundaries);
    $endIndex = array_search((int)$range[1], $boundaries);

    for ($i = $startIndex; $i < $endIndex; $i++) {
        $newBound = [$boundaries[$i] + 1, $boundaries[$i + 1] - 1];

        if ($newBound[0] < $newBound[1]) {
            $rangesAtBoundaries[] = $newBound;
        }
    }
}

// Remove duplicates. Convert to string and back so we can just use array_unique and be lazy.
$rangesAtBoundariesStrings = array_map(fn($arr) => implode('-', $arr), $rangesAtBoundaries);
$rangesAtBoundariesStringsUnique = array_unique($rangesAtBoundariesStrings);
$rangesAtBoundariesUnique = array_map(fn($arr) => explode('-', $arr), $rangesAtBoundariesStringsUnique);

// Sum up all unique ranges. Also add the count of boundaries, since these are excluded from the ranges.
$freshCountB = count($boundaries);

foreach($rangesAtBoundariesUnique as $range) {
    $freshCountB += $range[1] - $range[0] + 1;
}

echo("Part B: $freshCountB\r\n");
