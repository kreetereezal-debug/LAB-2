<?php
function wrapWithFirst3Chars($str) {
    $prefix = substr($str, 0, 3); // works even if string is shorter than 3
    return $prefix . $str . $prefix;
}
echo "<br>";
echo wrapWithFirst3Chars("Python") . "<br>";
echo wrapWithFirst3Chars("JS") . "<br>";
echo wrapWithFirst3Chars("Code") . "<br><br>";
?>