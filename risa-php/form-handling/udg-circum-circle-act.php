<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>circle-act</title>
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
      <div class="card-header bg-secondary">
        <form action="#" method="post">
          <h2>Circumference of a Circle</h2>
      </div>

      <div class="card-body">
        <div class="row">
           <div class="col">
            <input type="number" name="radius" id="num1" class="form-control" placeholder="Radius">
           </div> 
        </div>

        <div class="row">
           <div class="col">
             <input type="submit" value="Submit" name="btn_submit" class="btn btn-primary mt-2 w-100">
           </div> 
        </div>
      </div>
      </form>

      <?php
       function computecircum($radius){
            $computecircum = 2 * pi() * $radius;
            return $computecircum;   

       }
      
      
      function displaycircum($circum,$radius){

        echo "$circum = 2 * pi() * " . $radius ;  

      }

      if(isset($_POST['btn_submit'])){
        $radius = $_POST['radius'];
        $circum  = computecircum($radius);
        displaycircum(round($circum,3),$radius);
        // displaycircum($circum,$radius);


      }
      
      ?>


        



    </div>



  </div>



    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>