<?php
/*Q8: Do two strings have equal character count?*/
function sameLength($str1, $str2) {
    return strlen($str1) === strlen($str2);
}
echo " 'cat' vs 'dog' -> "; var_dump(sameLength("cat", "dog"));
echo " 'cat' vs 'lion' -> "; var_dump(sameLength("cat", "lion"));
echo "<br>";
?>