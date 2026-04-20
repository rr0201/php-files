<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ifelse</title>
    <!-- CDN CSS Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
    crossorigin="anonymous">
    <!-- CDN FontAwesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

 <form action="#" method="post">

 <label for="firstnumber">First Number</label>
 <input type="number" name="firstnumber" id="firstnumber">

 <br>

 <label for="secondnumber">Second Number</label>
 <input type="number" name="secondnumber" id="secondnumber">

 <br>

 <input type="submit" id="btn_submit" value="Submit" name="btn_submit">

 </form>

 <?php

    if(isset($_POST['btn_submit'])){
        
    
 $firstnumber = $_POST['firstnumber'];
 $secondnumber =$_POST['secondnumber'];
 
 if($firstnumber > $secondnumber){
    $result = $firstnumber - $secondnumber;

    echo $result;

 }else{
    $result = $firstnumber * $secondnumber;

    echo $result;

 }

}
 
 
 ?>




    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>