<?php
function sumOrTriple($a, $b) {
    $sum = $a + $b;
    return ($a === $b) ? $sum * 3 : $sum;
}
echo " sumOrTriple(3, 5) = " . sumOrTriple(3, 5) . "<br>";
echo " sumOrTriple(4, 4) = " . sumOrTriple(4, 4) . "<br><br>";
?>