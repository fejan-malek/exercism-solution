<?php

declare(strict_types=1);

function distance(string $strandA, string $strandB): int
{
    if(strlen($strandA) !== strlen($strandB)) {
        throw new InvalidArgumentException('DNA strands must be of equal length.');
    }

    $difference = 0;
    $strandA = str_split($strandA);
    $strandB = str_split($strandB);

    foreach($strandA as $key => $word) {
        if($word !== $strandB[$key]) {
            $difference++;
        }
    }

    return $difference; 
}
