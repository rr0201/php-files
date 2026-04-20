<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity</title>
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

    <h2>Increasing or Decreasing</h2>

    <input type="number" name="first_number" id="first_number" placeholder="Enter first number">
    <br>
    <input type="number" name="second_number" id="second_number" placeholder="Enter second number">
    <br>
    <input type="number" name="third_number" id="third_number" placeholder="Enter third number">
    <br><br>
    <button type="submit" value="Submit" name="btn_submit" >Submit</button>

    <?php

    if(isset($_POST['btn_submit'])){
        $first_number = $_POST['first_number'];
        $second_number = $_POST['second_number'];
        $third_number = $_POST['third_number'];

        if($first_number < $second_number &&  $second_number < $third_number){
            echo "Increasing";
        }elseif($first_number > $second_number &&  $second_number > $third_number){
            echo "Decreasing";    
        }else{
            echo "Neither"; 
        }
    }

   
    ?>

    </form>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>