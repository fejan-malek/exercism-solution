<?php

class Size {

    public $height;
    public $width;
    
    public function _construct(int $height, int $width){
        $this->height = $height;
        $this->width = $width;
    }
}

$window = new ProgramWindow();
$size = new Size(764, 1080);
$window->resize($size);
