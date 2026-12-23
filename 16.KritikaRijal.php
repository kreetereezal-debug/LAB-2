<?php
function diffFrom51($n) {
    $diff = abs($n - 51);
    return ($n > 51) ? $diff * 3 : $diff;
}
echo " diffFrom51(40) = " . diffFrom51(40) . "<br>";
echo " diffFrom51(60) = " . diffFrom51(60) . "<br>";
?>
