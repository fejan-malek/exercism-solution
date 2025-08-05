<?php

class LuckyNumbers
{
    public function sumUp(array $digitsOfNumber1, array $digitsOfNumber2): int
    {
        $digitsOfNumber1 = str_replace(",","",implode(',', $digitsOfNumber1));
        $digitsOfNumber2 = str_replace(",","",implode(',', $digitsOfNumber2));
        return (int) $digitsOfNumber1 + (int) $digitsOfNumber2;
    }

    public function isPalindrome(int $number): bool
    {
        $number = (string) $number;
        $reverse = strrev($number);
        return $number == $reverse;
    }

    public function validate(string $input): string
    {
        if(!isset($input) || $input == ''){
            return 'Required field';
        }
        
        $input = (int) $input;
        if($input < 0 || $input === 0){
            return 'Must be a whole number larger than 0';
        } else {
            return '';
        }
    }
}
