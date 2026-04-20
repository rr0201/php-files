<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Country Activity</title>
    <!-- CDN CSS Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
    crossorigin="anonymous">
    <!-- CDN FontAwesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <form action="" method="post">
        <label for="num_countries">How many countries have you been to?</label><br>
        <input type="number" name="num_countries" id="num_countries">
        <button type="submit" name="btn_set">Set</button>
    </form>
 <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>

<?php
If (isset($_POST['btn_set'])){
    $num_countries = $_POST['num_countries'];

    echo "<form method='post'>";
     for ($i = 1;$i<= $num_countries;$i++){
        echo "Country $i: <input type='text' name='countries[]'><br>";  //[]←countries = ['usa','japan','korea']
     }
        echo "<button type='submit' name='btn_save'>Save</button>";
    echo "</form>";    
}

If(isset($_POST['btn_save'])){
    $countries = $_POST['countries']; //$countries is an array

    echo "You have been to:  <br>";

    foreach($countries as $country){
        echo "$country <br>";
    }
}
?>