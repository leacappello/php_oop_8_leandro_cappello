<?php

require 'Rettangolo.php';

$rett = new Rettangolo(3, 4);

echo "Area: " . $rett->area() . "\n";
echo "Perimetro: " . $rett->perimetro() . "\n";
echo "Diagonale: " . $rett->diagonale() . "\n";

?>