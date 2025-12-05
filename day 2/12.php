<?php

function isIllegal(string $number, bool $onlyTwoParts): bool
{
    $length = strlen($number);

    for ($i = 2; $i <= ($onlyTwoParts ? 2 : $length); $i++) {
        if ($length % $i !== 0) {
            continue;
        }

        $partLen = $length / $i;

        $subStr = substr($number, 0, $partLen);

        for ($partI = 1; $partI < $i; $partI++) {
            if (substr($number, $partLen * $partI, $partLen) !== $subStr) {
                continue 2;
            }
        }

        return true;
    }

    return false;
}

$illegalCountA = 0;
$illegalCountB = 0;

$input = file_get_contents('input.txt');
$data = explode(',', $input);

foreach ($data as $datum) {
    [$begin, $end] = explode('-', $datum);

    for ($i = $begin; $i <= $end; $i++) {
        if (isIllegal($i, true)) {
            $illegalCountA += $i;
        }

        if (isIllegal($i, false)) {
            $illegalCountB += $i;
        }
    }
}

echo('A: '.$illegalCountA.', B: '.$illegalCountB);
?>