<?php

class Size 
{
    public int $width;
    public int $height;
    
    public function __construct(int $height, int $width){
        $this->height = $height;
        $this->width = $width;
    }
}