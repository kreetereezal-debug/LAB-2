<?php
function wrapWithLastChar($str) {
    if (strlen($str) < 1) {
        return $str;
    }
    $lastChar = substr($str, -1);
    return $lastChar . $str . $lastChar;
}
echo "<br>";
echo wrapWithLastChar("Red") . "<br>";
echo wrapWithLastChar("Green") . "<br>";
echo wrapWithLastChar("1") . "<br><br>";
?>