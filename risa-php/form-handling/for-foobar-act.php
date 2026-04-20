<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>foobar</title>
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
           <h5>Foo Bar</h5>
         </div>

         <div class="card-body">
           <form action="#" method="post">
            <div class="row">
              <div class="col">
                <input type="number" name="first_number" class="form-control" placeholder="Start">
              </div>
            </div>

            <div class="row mt-2">
              <div class="col">
                <input type="number" name="second_number" class="form-control" placeholder="End">
              </div>
            </div>

            <div class="row mt-2">
              <div class="col">
                <button type="submit" name="btn_submit" class="btn btn-primary w-100">Submit</button>
              </div>
            </div>
           </form>
         </div>
      </div>
   </div>

   <?php
    if(isset($_POST['btn_submit'])){
        $num1 = $_POST['first_number'];
        $num2 = $_POST['second_number'];

    for($i = $num1; $i <= $num2; $i++){
      if($i % 3 ==0 && $i % 5 ==0){
        echo " FooBar "; 
       }elseif($i % 3 ==0){
        echo " Foo ";
       }elseif($i % 5 ==0){
        echo " Bar ";
       }else{
        echo "$i ";
       }
      }
    }


    
   
   
   ?>




  <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>