<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
   <title>Odd or Even Activity</title>
</head>

<body>
   <form action="" method="post">
      <div class="card mt-5 mx-auto w-25">
         <div class="card-header">
            <h1 class="h5">Odd or Even</h1>
         </div>
         <div class="card-body">
            <input type="number" name="value" class="form-control my-1" placeholder="Enter value">
            <button type="submit" name="btn_submit" class="btn btn-primary my-3">Submit</button>
         </div>
         <?php
         if (isset($_POST['btn_submit'])) {
            getInput();
         }

         function getInput(){
            $value = $_POST['value'];

            checkOddEven($value);
         }
         
         function checkOddEven($value){
            if ($value % 2 == 0) {
               // Blue background color
               echo "<div class='card-footer bg-primary p-5 text-white'><p class='h2'>$value: EVEN</p></div>";
            } else {
               // Red background color
               echo "<div class='card-footer bg-danger p-5 text-white'><p class='h2'>$value: ODD</p></div>";
            }
         }
         ?>
      </div>
   </form>
</body>

</html>
