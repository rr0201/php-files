<form action="#" method="post">

    <label for="value">Enter value : </label>
    <input type="number" name="value" id="value">
    <br>
    
    <button type="submit" name="btn_submit" >Submit</button>
</form>

<?php
 if(isset($_POST['btn_submit'])){
    $value = $_POST['value'];

    $answer = 1;

    for($z = 1 ; $z <= 3 ; $z++ ){
        $answer = $answer * $value;
 }
   echo "The cube of" . $value . "is" . $answer ;
 }

?>
