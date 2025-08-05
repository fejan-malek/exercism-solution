<?php

declare(strict_types=1);

class Proverb
{
    public function recite(array $pieces) : array
    {
        $result = [];
        $length = count($pieces);
        
        for ($i = 1; $i < $length; $i++) {
            $result[] = "For want of a {$pieces[$i - 1]} the {$pieces[$i]} was lost.";
        }

        if (count($pieces) > 0) {
            $result[] = "And all for the want of a {$pieces[0]}.";
        }

        return $result;
    }
}
