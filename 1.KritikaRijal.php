<?php

$integerVar = 25;
$floatVar   = 19.99;
$stringVar  = "Hello PHP";
$boolVar    = true;
$arrayVar   = ["apple", "banana", "cherry"];
$nullVar    = null;
 
/* a. Print all data using echo and print */
echo "--- Using echo ---<br>";
echo "Integer: " . $integerVar . "<br>";
echo "Float: " . $floatVar . "<br>";
echo "String: " . $stringVar . "<br>";
echo "Boolean: " . ($boolVar ? "true" : "false") . "<br>";
echo "Null: " . var_export($nullVar, true) . "<br><br>";
 
echo "--- Using print ---<br>";
print "Integer: " . $integerVar . "<br>";
print "Float: " . $floatVar . "<br>";
print "String: " . $stringVar . "<br>";
print "Boolean: " . ($boolVar ? "true" : "false") . "<br><br>";
 
/* b. Display array content using print_r and var_dump */
echo "--- print_r(array) ---<br><pre>";
print_r($arrayVar);
echo "</pre>";
 
echo "--- var_dump(array) ---<br><pre>";
var_dump($arrayVar);
echo "</pre>";
 
/* c. Display result of checking data types */
echo "--- gettype() checks ---<br>";
echo "integerVar is: " . gettype($integerVar) . "<br>";
echo "floatVar is: " . gettype($floatVar) . "<br>";
echo "stringVar is: " . gettype($stringVar) . "<br>";
echo "boolVar is: " . gettype($boolVar) . "<br>";
echo "arrayVar is: " . gettype($arrayVar) . "<br>";
echo "nullVar is: " . gettype($nullVar) . "<br><br>";
 
echo "--- is_*() checks ---<br>";
var_dump(is_int($integerVar));
var_dump(is_float($floatVar));
var_dump(is_string($stringVar));
var_dump(is_bool($boolVar));
var_dump(is_array($arrayVar));
var_dump(is_null($nullVar));
?>
 