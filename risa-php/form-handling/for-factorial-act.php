<form action="#" method="post">

    <label for="value">Enter value : </label>
    <input type="number" name="value" id="value">
    <br>
    
    <button type="submit" name="btn_submit" >Submit</button>
</form>

<?php
  if(isset($_POST['btn_submit'])){
    $value = $_POST['value'];

    $factorial = 1;

    for($x = $value; $x >= 1; $x--){
       $factorial = $factorial*$x;
       if($x > 1){
        echo"$x x ";
        }else{
          echo "$x =";
        }
       
    }
     echo " $factorial";
    


 }   

?>