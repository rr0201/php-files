<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>grading-act</title>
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
                <h4>Enter the grade of the student</h4>
            </div>

            <div class="card-body">
                <form action="#" method="post">
                    <div class="row">
                        <div class="col">
                            <input type="number" name="grade" class="form-control" placeholder="Grade">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <button type="submit" name="btn_submit" class="btn btn-primary w-100 mt-3">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
 <?php
     if(isset($_POST['btn_submit'])){
        $grade = $_POST['grade'];
     

     if(100 >= $grade && $grade > 90 ){
        echo "<div class='bg-danger w-50 mt-3'> Grade:$grade Excellent </div>";
     }elseif(89 >= $grade && $grade > 85){
        echo "<div class='bg-warning w-50 mt-3'> Grade:$grade Good </div>";
     }elseif(84 >= $grade && $grade > 80){
        echo "<div class='bg-info w-50 mt-3'> Grade:$grade Fair </div>";
     }elseif(79 >= $grade && $grade > 75){
        echo "<div class='bg-light w-50 mt-3'> Grade:$grade Poor </div>";
     }elseif(74 >= $grade && $grade > 60){
        echo "<div class='bg-success w-50 mt-3'> Grade:$grade Fail </div>";
     }else{
        echo "<div class='bg-danger w-50 mt-3'> Grade:$grade Invalid </div>";
     }
     }
    
    ?>
    </div>

   



    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>