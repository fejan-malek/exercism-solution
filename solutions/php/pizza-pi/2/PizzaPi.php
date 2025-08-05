<?php

class PizzaPi
{
    public function calculateDoughRequirement(int $pizza, int $persons)
    {
        return $pizza * (($persons * 20) + 200);
    }

    public function calculateSauceRequirement(int $pizza, int $sauce)
    {
        return $pizza * 125 / $sauce;
    }

    public function calculateCheeseCubeCoverage(int $cheeseCube, float $thickness, int $diameter)
    {
        return intval(($cheeseCube ** 3) /  ($thickness * pi() * $diameter));
    }

    public function calculateLeftOverSlices(int $pizza, int $friend)
    {
        $slices = $pizza *  8;
        return $slices % $friend;
    }
}
