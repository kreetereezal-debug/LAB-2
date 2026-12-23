<?php
function fourCopiesFront($str) {
    if (strlen($str) < 2) {
        return $str;
    }
    return str_repeat(substr($str, 0, 2), 4);
}
echo "<br>";
echo fourCopiesFront("C Sharp") . "<br>";
echo fourCopiesFront("JS") . "<br>";
echo fourCopiesFront("a") . "<br><br>";
?>
