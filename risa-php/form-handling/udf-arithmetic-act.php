<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arithmetic</title>
    <!-- CDN CSS Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
    crossorigin="anonymous">
    <!-- CDN FontAwesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

  <div class="container">
    <div class="card w-50">

    <div class="card-header bg-light">

    <form action="#" method="post">
     <h2 class="mb-3" >Arithmetic</h2>

   </div>
   <div class="card-body">

    <div class="row">
     <div class="col-6">
      <label for="first_number">First Number</label> 
     </div> 
     <div class="col-6">
      <input type="number" name="first_number" id="first_number" class="form-control">
     </div>

     <div class="col-6">
       <label for="second_number">Second Number</label>
     </div>
     <div class="col-6 mt-2">
       <input type="number" name="second_number" id="second_number" class="form-control">
     </div>
    </div>

    <div class="row">
       <div class="col-6"></div>
       <div class="col-6">
         <input type="submit" value="Submit" name="btn_submit" class="btn btn-primary mt-2 text-white w-100">
       </div>
    </div>
 
    </div>
  </form>

    </div>
 

  <div class="card bg-dark text-white w-50 mt-3" >
    <div class="card-body">


    <?php
        function sum($a,$b){
            $sum = $a + $b;

            echo "The sum of $a and $b is : $sum<br>";  
        }

        function diff($a,$b){
            $diff = $a - $b;

            echo "The difference of $a and $b is : $diff<br>";  
        }

        function prod($a,$b){
            $prod = $a * $b;

            echo "The prod of $a and $b is : $prod<br>";  
        }

        function quotient($a,$b){
            $quotient = $a / $b;

            echo "The quotient of $a and $b is : $quotient<br>";  
        }


        if (isset($_POST['btn_submit'])){
            $first_number = $_POST['first_number'];
            $second_number = $_POST['second_number'];

            echo "1st number:" . $first_number."<br>";
            echo "2nd number:" . $second_number."<br>";

            echo "<hr>";


            sum($first_number, $second_number);
            diff($first_number, $second_number);
            prod($first_number, $second_number);
            quotient($first_number, $second_number);
        }
    
    ?>

   </div>
  </div>
   </div>


    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>