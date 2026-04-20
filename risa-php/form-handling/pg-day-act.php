<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Days of the Week Activity</title>
</head>
<body>
    <form action="#" method="post">
        <input type="submit" value="Monday" name="day">
        <input type="submit" value="Tuesday" name="day">
        <input type="submit" value="Wednesday" name="day">
        <input type="submit" value="Thursday" name="day">
        <input type="submit" value="Friday" name="day">

    </form>


    <?php

   if(isset($_POST['day']))
       echo $_POST['day'] ; 
 
?>
    
</body>
</html>