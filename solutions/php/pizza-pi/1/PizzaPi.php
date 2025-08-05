<?php

class PizzaPi
{
    public function calculateDoughRequirement($pizza, $persons)
    {
        return $pizza * (($persons * 20) + 200);
        throw new \BadFunctionCallException("Implement the function");
    }

    public function calculateSauceRequirement($pizza, $sauce)
    {
        return $pizza * 125 / $sauce;
        throw new \BadFunctionCallException("Implement the function");
    }

    public function calculateCheeseCubeCoverage($cheeseCube, $thickness, $diameter)
    {
        return intval(($cheeseCube ** 3) /  ($thickness * 3.14 * $diameter));
        throw new \BadFunctionCallException("Implement the function");
    }

    public function calculateLeftOverSlices($pizza, $friend)
    {
        $slices = $pizza *  8;
        return $slices % $friend;
        throw new \BadFunctionCallException("Implement the function");
    }
}
