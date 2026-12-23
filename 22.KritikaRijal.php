<?php
function upperLast3($str) {
    if (strlen($str) < 3) {
        return strtoupper($str);
    }
    return substr($str, 0, strlen($str) - 3) . strtoupper(substr($str, -3));
}
echo "<br>";
echo upperLast3("Nepal") . "<br>";
echo upperLast3("Npl") . "<br>";
echo upperLast3("Bca") . "<br>";
echo upperLast3("Bachelor") . "<br>";
?>