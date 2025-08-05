<?php

declare(strict_types=1);

function distance(string $strandA, string $strandB): int
{
    $difference = 0;

    if(strlen($strandA) === strlen($strandB)){

        $strandA = str_split($strandA);
        $strandB = str_split($strandB);

        foreach($strandA as $key => $word){
            if($word !== $strandB[$key]){
                $difference++;
            }
        }

        return $difference;
    } else {
        throw new InvalidArgumentException('DNA strands must be of equal length.');
    }    
}
