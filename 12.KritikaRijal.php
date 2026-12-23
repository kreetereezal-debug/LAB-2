<?php
function findIndexOfString($array, $target) {
    $index = array_search($target, $array);
    return $index === false ? -1 : $index;
}
$fruits = ["apple", "banana", "cherry", "date"];
echo "Index of 'cherry' = " . findIndexOfString($fruits, "cherry") . "<br><br>";
?>