<?php

// create a function
function displayName(){
    echo "Hello,Risa!";
}

// call the function
displayName();
displayName();

echo"<hr>";
//built-in functions
echo abs(-15);
echo"<br>";
echo abs(10);
echo"<hr>";

echo max (5,10,2,100);
echo"<br>";
echo min (5,10,2,100);
echo"<hr>";
echo strtolower("HELLO WORLD");
echo"<br>";
echo strtoupper("hello world");

echo"<hr>";

//user-defined functions

function sum($a,$b){
    $sum = $a + $b;

    echo "The sum of $a and $b is : $sum<br>";
}

$num1 = 8;  //$_POST['num1'];
$num2 = 3;  //$_POST['num2'];

//call the function
sum(10,6);
sum(20,10);
sum($num1,$num2);

echo "<br><br>";

//retuening values
function diff($a,$b){
    $diff = $a - $b;

    return $diff;
}

echo "The diffrence is:" .  diff(20,15);

?>