<?php

declare(strict_types=1);

class ResistorColorDuo
{

    public function getAllColors(): array
    {
        return ['black', 'brown', 'red', 'orange', 'yellow', 'green', 'blue', 'violet', 'grey', 'white'];
    }

    public function colorCode(string $color): int
    {
        return array_search($color, $this->getAllColors());
    }
    
    public function getColorsValue(array $colors): int
    {    
        $code1 = $this->colorCode($colors[0]);
        $code2 = $this->colorCode($colors[1]);
        return (int) ("$code1$code2");
    }
}
