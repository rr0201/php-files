<?php
  echo "Hello,World!";
  echo "<br>";
  echo 'My name is John Smith';
  echo "<br>";

  //print
  print"Hello,World!";
  print"<br>";

  //Display with arguments
  print"Apple";

  //concatenanion
  echo"<br>";
  echo"My name" . "John" . "Smith.";

  echo"<hr>";

  //Variables
  $first_name = "John";
  $last_name = "Smith";
  $age = 21;

  echo"My name is $first_name $last_name.I am $age years old.";

  echo"<hr>";
  // Data Types
  //(1) String
  var_dump($first_name);
  $username = "john_82";
  echo "<br>";
  var_dump($username);

  //(2) Integer
  echo "<br>";
  var_dump($age);
  $x = -4;
  echo "<br>";
  var_dump($x);

  //(3) Float
  $distance = 4501.4;
  echo "<br>";
  var_dump($distance);

  //(4)Boolean-- true or false / 0:false; 1:true(used for making decisions)
  echo "<br>";
  $paid_bill = true;
  $paid_fare = false;
  $salary = 100;

  /* 
     true = 1 = has value
     false = 0 = no value/empty/null
  */    

     if($salary){
        echo "congtras! you have salary!<br>";
     }

     var_dump($paid_bill);
     echo "<br>";
     var_dump($paid_fare);
     echo"<br><br>";

   //  Operations
   /* 
      Arithmetic
        addition         +
        subtraction      -
        multiplication   *
        division         /
        modulo           %
    */
     
        $num1 = 13;
        $num2 = 2;

      #addition(+)
      $sum = $num1 + $num2;
      echo "The sum is : " . $sum . "<br>";
      echo "The sum is : " . $num1 + $num2 . "<br>";  

      #subtraction(-)
      $diff = $num1 - $num2;
      echo "The difference is : " . $diff . "<br>";

      #multiplication(*)
      $prod = $num1 * $num2;
      echo "The product is : " . $prod . "<br>";

      #division(/)
      $quotient = $num1 / $num2;
      echo "The quotient is : " . $quotient . "<br>";

      #modulo(%) -- gives the remainder of the two or more value
      $mod = $num1 % $num2;
      echo "The modulo is :" . $mod . "<br>";
      echo "<br><br>";
     

      #assignment operator
      $n1 = 5;
      $n2 = 10;

      //$n1(new value) = $n1 + $n2;
      $n1 += $n2;
      echo $n1 . "<br>";
      echo "<br><br>";

      //Comparison Operator
      $a = 5;
      $b = 5;

      #Equal(==)  --if equal in value
      if($a == $b){
         echo "$a and $b are equal";
      }
       echo "<br><br>";

      #Identical (===) equal in value and the same data type
      $c = 10;
      $d = 10;
      if($c === $d){
        echo "$c and $d are equal in value and the same data type";
      }

      //--Increment(++) and Decrement(--)
      echo "<h2>Increment(++) and Decrement(--)</h2>";

      echo "<h3>Preincrement</h3>";
           $num3 = 10;

           echo $num3; 
           echo ++$num3;
           echo ++$num3;

      echo "<h3>Postincrement</h3>";
            $num4 = 20;
            
            echo $num4;
            echo $num4++;
            echo $num4++;

      echo "<h3>Predecrement</h3>";
            $num5 = 10;
             
            echo $num5;
            echo --$num5;
            echo --$num5;

      echo "<h3>Postdecrement</h3>";
             $num6 = 20;
             
            echo $num6;
            echo $num6--;
            echo $num6--;


      echo "<h3>Logical Operators</h3>";
              $c = 20;
              $d = 15;
              $e = 10;
              $f = 5;
              
              echo "<h4>AND(&&)</h4>";
              if($c > $d && $e > $f && $c > $e){
                 echo "True";
              }

              echo "<h4>OR(||)</h4>";
              if($c > $d || $e < $f || $c < $e){
                 echo "True";
              }

?>