<?php

$numbers = [1,75,26,8,43,52,11,68];

$largest = 0;

foreach($numbers as $num){
    if($largest < $num){
        $largest = $num;
    }
}

echo $numbers . "|" ;
echo "<br>";
echo "Largest:$largest";

// 0 < 1; 
// largest = num; laragest = 1
// 1 < 75; true; largest = 75
// 75 < 26; false dont take the value
// 75 < 8
?>