<?php
function valueAtIndex($array, $index) {
    return $array[$index] ?? "Index out of range";
}
$fruits = ["apple", "banana", "cherry", "date"];
echo " Value at index 1 = " . valueAtIndex($fruits, 1) . "<br><br>";
?>