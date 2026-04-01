<?php
$arr=["php ", "open source ", "ITI" ,"Day two" ,"array"];
foreach ($arr as $value) {
    echo $value . "<br>";
}
echo "";
$arrlength= count($arr);
for ($i=0; $i < $arrlength; $i++) { 
    echo $arr[$i] . "<br>";
}
// associative array
$info = [" name => ehdaa"," age=> 22","email"=>"ehdaa@example.com" ,"collage"=>"ITI "];
foreach ($info as $value) {
    echo $value . "<br>";
}

foreach ($info as $key => $value) {
    echo "the key is: " . $key . " and the value is: " . $value . "<br>";
}
sort($info);
print_r($info);
arsort($info);
print_r($info);
ksort($info);
print_r($info);
array_keys($info);
print_r(array_keys($info));