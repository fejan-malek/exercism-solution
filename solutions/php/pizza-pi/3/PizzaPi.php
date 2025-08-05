<?php

class PizzaPi
{
    public function calculateDoughRequirement(int $no_of_pizzas, int $no_of_persons)
    {
        return $no_of_pizzas * (($no_of_persons * 20) + 200);
    }

    public function calculateSauceRequirement(int $no_of_pizzas, int $sauce_volume)
    {
        return $no_of_pizzas * 125 / $sauce_volume;
    }

    public function calculateCheeseCubeCoverage(int $cheese_dimension, float $thickness_of_pizza, int $diameter_of_pizza)
    {
        return intval(($cheese_dimension ** 3) /  ($thickness_of_pizza * pi() * $diameter_of_pizza));
    }

    public function calculateLeftOverSlices(int $no_of_pizza, int $no_of_friend)
    {
        return ($no_of_pizza *  8) % $no_of_friend;
    }
}
