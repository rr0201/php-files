<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>search-act</title>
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
            <h4>for-search-char-act</h4>
         </div>

         <div class="card-body">
            <form action="#" method="post">
                <div class="row">
                    <div class="col">
                        <input type="text" name="word" class="form-control" placeholder="Enter Word">
                    </div>
                </div>

                <div class="row">
                   <div class="col">
                     <button type="submit" name="btn_submit" class="btn btn-danger w-100 mt-3" >Submit</button>
                   </div>
                </div>
            </form>
         </div>
       </div> 
    </div>

    <?php
    if(isset($_POST['btn_submit'])){
        $word = strtolower($_POST['word']);
        $count = 0;
        
        for($i = 0;$i < strlen($word);$i++){
            $vowel = substr($word,$i,1);
          
          if($vowel == "a" || $vowel =="i" || $vowel =="u" || $vowel =="e" || $vowel =="o"){
            $count++; 
             echo "<div class='text-center w-50'>$vowel </div> ";
          }
        }
         echo "<h2 class='text-center w-50'>Total vowel : $count</h2>"; 
    }
    
    
    ?>







 <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>