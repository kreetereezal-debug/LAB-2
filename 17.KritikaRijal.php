<?php
/* Q17: Add 'if' to front unless it already starts with 'if' */
function addIfFront($str) {
    if (substr($str, 0, 2) === "if") {
        return $str;
    }
    return "if " . $str;
}
echo "<br>";
echo addIfFront("if else") . "<br>";
echo addIfFront("else") . "<br>";
echo addIfFront("if") . "<br><br>";
?>