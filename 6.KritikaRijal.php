<?php
    function ageInDays($years) {
        return $years * 365; // simple approximation (ignores leap years)
    }
    echo "Age 20 years = " . ageInDays(20) . " days<br>";
?>
 