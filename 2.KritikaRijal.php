<?php
/* Q2: Area of circle, radius input, PI as constant */
    define("PI", 3.14159);
 
    function areaOfCircle($radius) {
        return PI * $radius * $radius;
    }
 
    $radius = 7; // sample input - replace with $_GET/$_POST in a form
    echo " Area of circle (r=$radius) = " . areaOfCircle($radius) . "<br><br>";
?>
 