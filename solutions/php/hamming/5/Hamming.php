<?php

declare(strict_types=1);

function distance(string $strandA, string $strandB): int
{
    $lengthA = strlen($strandA);
    $lengthB = strlen($strandB);
    
    if ($lengthA !== $lengthB) {
        throw new InvalidArgumentException('DNA strands must be of equal length.');
    }

    $difference = 0;
    for ($i = 0; $i <= $lengthA; $i++) {
        if ($strandA[$i] !== $strandB[$i]) {
            $difference++;
        }
    }

    return $difference; 
}
