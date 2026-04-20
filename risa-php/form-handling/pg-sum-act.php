<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sum Activity</title>
</head>
<body>

<form action="#" method="post">

<label for="first_number">First Number</label>
<input type="number" name="first_number" id="first_number" required >

<br>

<label for="second_number">Second Number</label>
<input type="number" name="second_number" id="second_number" required>

<br>

<input type="submit" value="Submit" name="btn_submit">

</form>

<?php
    function sum($a,$b){
        $sum = $a + $b;

        echo "The sum of $a and $b is : $sum<br>";
    }

   if(isset($_POST['btn_submit'])){
        $first_number = $_POST['first_number'];
        $second_number = $_POST['second_number'];

        sum($first_number, $second_number);
   }
 
?>
    
</body>
</html>