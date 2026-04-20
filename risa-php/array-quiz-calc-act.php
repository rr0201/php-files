<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array-quiz-act</title>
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
         <div class="card-header">
            <h4>array-quiz-calc-act</h4>
         </div>
         <div class="card-body">
           <div class="row">
             <div class="col-12">
               <input type="number" name="number" class="form-control mb-3">
             </div> 
             <div class="col-12">
                <button type="submit" name="btn_submit" class="btn btn-danger w-100" placeholder="Enter number of quizes">Submit</button>
             </div>
           </div>  
         </div>
       </div> 
      </form>   
    </div>

  <?php
  if(isset($_POST['btn_submit'])){
    $numbers = $_POST['number'];

   echo "<form method ='post'>" ;
    for($i=1;$i<=$numbers;$i++){
        echo "Quiz Results $i: <input type='number' name='score[]'><br>";
    }
        echo "<button type='submit' name='btn_save'>average</button>";
    echo "</form>";    
  }

  if(isset($_POST['btn_save'])){
    $scores = $_POST['score'];
    $average = 0;

    echo "Quiz Result : <br>";

    foreach($scores as $score){
        echo "$score<br>";
        $average = $average + $score;

    }
    echo "Average is: ". $average/count($scores);
  }
  
  
  
  ?>  


 <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>