<form action="#" method="post">

    <input type="number" name="first_number" placeholder="First Number">
    <br>
    <input type="number" name="second_number" placeholder="Second Number">
    <br>
    <button type="submit" name="btn_submit" >Submit</button>
</form>

    <?php
    if (isset($_POST['btn_submit'])){
        $first_number = $_POST['first_number'];
        $second_number = $_POST['second_number'];
    

      if($first_number <= $second_number){

      while($first_number <= $second_number){
        echo $first_number++ . " "; }

      }else{
        while($first_number >= $second_number){
        echo $first_number-- . " " ;

      }
      
      }
      }
     
    
     ?>
