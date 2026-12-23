<?php
/* Q21: Largest among three integers */
function largestOfThree($a, $b, $c) {
    return max($a, $b, $c);
}

$num1 = 45;
$num2 = 78;
$num3 = 32;

echo " Largest of $num1, $num2, $num3 = " . largestOfThree($num1, $num2, $num3);
?>
