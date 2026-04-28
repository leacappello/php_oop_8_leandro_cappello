<?php

require 'Calculator.php';

class Rettangolo {

    use Calculator;

    public $b;
    public $h;

    public function __construct($b, $h) {
        $this->b = $b;
        $this->h = $h;
    }

    public function area() {
        return $this->mul($this->b, $this->h);
    }

    public function perimetro() {
        return $this->sum(
            $this->mul(2, $this->b),
            $this->mul(2, $this->h)
        );
    }

    public function diagonale() {
        $b2 = $this->mul($this->b, $this->b);
        $h2 = $this->mul($this->h, $this->h);

        return $this->sqr(
            $this->sum($b2, $h2)
        );
    }

}