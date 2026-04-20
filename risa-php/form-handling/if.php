<?php

$x = 5;
$y = 10;
$z = 15;

if($x > $y){
    echo "first condition is true";
}

if($z > $x){
    echo "Second condition is true";
}

echo"<br>";

if($x < $y && $z >= $y){
    echo "Both conditions are true";
}

echo"<hr>";
echo"<h2> if else </h2>";
if($x > $y){
    echo "The condition is true";
}else{
    echo "The condition is false";
}

?>