<?php
class Cone {
    private $pi;
    private $height;
    private $radius;

    public function __construct($height, $radius) {
        $this->pi = 3.1416;
        $this->height = $height;
        $this->radius = $radius;
    }

    public function getVolume() {
        $rSquared = pow($this->radius, 2);
        return ($rSquared * ($this->height * $this->pi)) / 3;
    }

    public function getArea() {
        $hSquared = pow($this->height, 2);
        $rSquared = pow($this->radius, 2);
        return $this->pi * $this->radius * ($this->radius + sqrt($hSquared + $rSquared));
    }
}
?>