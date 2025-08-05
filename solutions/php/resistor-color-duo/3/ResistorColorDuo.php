<?php

declare(strict_types=1);

class ResistorColorDuo
{
    private const COLOR_CODE_LIST = [
        'black' => 0,
        'brown' => 1,
        'red' => 2,
        'orange' => 3,
        'yellow' => 4,
        'green' => 5,
        'blue' => 6,
        'violet' => 7,
        'grey' => 8,
        'white' => 9
    ];

    public function colorCode(string $color): int
    {
        return self::COLOR_CODE_LIST[$color] ?? 
            throw new InvalidArgumentException('Invalid color: ' . $color);
    }
    
    public function getColorsValue(array $colors): int
    {    
        if (count($colors) < 2) throw new InvalidArgumentException('Colors are expected to have at least 2 items');
        $code1 = $this->colorCode($colors[0]);
        $code2 = $this->colorCode($colors[1]);
        return (int) ("$code1$code2");
    }
}
