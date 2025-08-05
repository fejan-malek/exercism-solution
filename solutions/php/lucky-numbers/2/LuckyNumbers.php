<?php

class LuckyNumbers
{
    public function sumUp(array $digitsOfNumber1, array $digitsOfNumber2): int
    {
        $digitsOfNumber1 = (int) implode('', $digitsOfNumber1);
        $digitsOfNumber2 = (int) implode('', $digitsOfNumber2);
        return $digitsOfNumber1 + $digitsOfNumber2;
    }

    public function isPalindrome(int $number): bool
    {
        return (string) $number == strrev($number);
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
