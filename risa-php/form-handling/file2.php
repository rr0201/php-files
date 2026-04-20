<?php

      if(isset($_POST['btn_submit'])){
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];

        echo "First Name:" . $first_name;
        echo "<br>";
        echo "Last Name:" . $last_name;
        echo "<br>";
        echo "Email:" . $email;
   }





?>