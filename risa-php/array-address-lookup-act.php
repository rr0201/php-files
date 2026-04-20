<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array-address</title>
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
      <form action="#" method="post">
      <div class="card w-50">
       <div class="card-header bg-success">
         <h3>Welcome to the Green Pages</h3>
       </div>

       <div class="card-body">
        <div class="row w-100">
          <div class="col">
            <select name="address" id="address">
              <option value="hidden">Select Name</option> 
              <?php
              $friends = ["Mark" => "New York", "Chris" => "London", "Marie" => "Paris", "Kenzo" => "Japan", "Troye" => "China"];
               foreach($friends as $friend => $value){
                echo "<option value='$friend lives in $value'>$friend</option>";
               }
              ?>
            
            </select>
          </div>  
        </div>
        <div class="row mt-2">
            <div class="col">
              <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
            </div>
         </div>
        </div>
       </div>
      </div>  
      </form>  
    </div>

    <?php
     if(isset($_POST['btn_submit'])){
       $address = $_POST['address'];
       echo $address;

     }
    ?>



  <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>