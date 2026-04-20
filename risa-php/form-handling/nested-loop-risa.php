<?php
   //nested loop

    //outer loop
    for($row = 1; $row<=5;$row++){
        //inner loop/nested loop
        for($col = 1;$col <=3; $col++){
            echo "Data";
        }
        echo "<br>";
    }

    echo "<h2>table element</h2>";

      echo "<table border='1'>";
       for($row = 1;$row<=7;$row++){
        echo"<tr>";
         for($col =1;$col<=5; $col++){
            echo "<th> *Data* </th>";
         }
         echo "</tr>";
       }

       echo "</table>";


?>