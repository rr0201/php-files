<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vowel-act</title>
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
                <h4>Consonant or Vowel</h4>
            </div>

            <div class="card-body">
                <form action="#" method="post">
                    <div class="row">
                        <div class="col">
                            <input type="text" name="letter" class="form-control" placeholder="Enter a letter">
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
        $letter = strtolower($_POST['letter']);
     
     //vowel
     if($letter == 'a' || $letter =='i' || $letter =='u' || $letter =='e' || $letter =='o'){
        echo "<div class=' w-50 mt-3 fs-2'>Vowel</div>";
     //number
     }elseif(is_numeric($letter)){
        echo "<div class=' w-50 mt-3 text-danger '>Error.You entered a number.</div>";
     //word
     }elseif(strlen($letter)> 1){
        echo "<div class=' w-50 mt-3 fs-2'>Error.Not a single character.</div>";
     //consonant  
     }else{
        echo "<div class=' w-50 mt-3 text-danger '>Consonant</div>";
     }

     }
    
    ?>
    </div>

   



    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>