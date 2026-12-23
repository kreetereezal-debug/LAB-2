<?php
function shapeArea($base, $height, $shape) {
    switch (strtolower($shape)) {
        case "triangle":
            return 0.5 * $base * $height;
        case "parallelogram":
            return $base * $height;
        default:
            return "Unknown shape";
    }
}
echo "Triangle (6, 4) = " . shapeArea(6, 4, "triangle") . "<br>";
echo "Parallelogram (6, 4) = " . shapeArea(6, 4, "parallelogram") . "<br><br>";
?>