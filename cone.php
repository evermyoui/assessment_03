<?php
class Cone {
    private $pi;
    private $height;
    private $radius;

    public function __construct($diameter, $height) {
        $this->pi = 3.1416;
        $this->height = $height;
        // divide diamater to get radius
        $this->radius = $diameter / 2;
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