<form action="#" method="post">
    <label for="row">Enter number of rows:</label>
    <input type="number" name="row" id="row">
    <br>
    <label for="column">Enter number of columns:</label>
    <input type="number" name="column" id="column">
    <br>
    <button type="submit" name="submit">Submit</button>
</form>

<?php
 if(isset($_POST['submit'])){
    $row_number = $_POST['row'];
    $column_number = $_POST['column'];

    for($row=1;$row <= $row_number;$row++){
   
        for($col=1;$col <= $column_number;$col++){
            echo"*";
        }
        echo "<br>";
    }

 }
?>