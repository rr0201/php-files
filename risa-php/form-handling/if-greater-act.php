<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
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
    <div class="card-header">
        <h5>Which number is greater?</h5>
    </div>

    <div class="card-body">
        <form action="#" method="post">
            <div class="row">
                <div class="col">
                    <input type="number" name="first_number" id="first_number" class="form-control" placeholder="First Number">
                </div>
            </div>  
            <div class="row mt-1">
                <div class="col">
                    <input type="number" name="second_number" id="second_number" class="form-control" placeholder="Second Number">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col">
                    <input type="submit" value="Submit" name="btn_submit" class="btn btn-primary w-100">
                </div>
            </div>
        </form>
    </div>

    <?php
    
     if(isset($_POST['btn_submit'])){

        $first_number = $_POST['first_number'];
        $second_number = $_POST['second_number'];

        echo "<div class='card-footer'>";

        if($first_number > $second_number){
        
            echo "<div class='float-start h2'>$first_number</div>";
            echo "<div class='float-end h5'>$second_number</div>";
        } elseif($first_number == $second_number){
            echo "Same value";
        }
        else {
            echo "<div class='float-start h2'>$second_number</div>";
            echo "<div class='float-end h5'>$first_number</div>";
        }
     }
    
    
    
    ?>


  </div>
  </div>



    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>