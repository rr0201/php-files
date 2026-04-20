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
        <h5>Leap or Not</h5>
        <p>Enter any year and I will tell if it's a leap year or not.</p>
    </div>

    <div class="card-body">
        <form action="#" method="post">
            <div class="row">
                <div class="col">
                    <input type="number" name="year"  class="form-control" placeholder="Enter year">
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

        $year = $_POST['year'];
     
        if($year % 4 == 0){
            if($year % 100 == 0 ){
                if($year % 400 == 0){
                    echo "$year is a leap year";
                }else{
                    echo "$year is  not a leap year";
                }
            }else{
                echo "$year is a leap year";
            }
        }else{
            echo "$year is not a leap year";
        }
                
     }
    
    
    
    ?>


  </div>
  </div>



    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>