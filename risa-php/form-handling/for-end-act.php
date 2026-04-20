<form action="#" method="post">
    <h3>Enter value:</h3>
    <input type="number" name="value">
    <br>
    <button type="submit" name="btn_submit">Submit</button>
    <br>


    <?php
    if (isset($_POST['btn_submit'])) {
        $value = $_POST['value'];
        displayNumber($value);

        // for ($x = 1; $x <= $value; $x++) {
        //     echo  $x;
        //     echo "<br>";
        // }
    }


    function displayNumber($value)
    {

        for ($x = 1; $x <= $value; $x++) {
            echo  $x . " ";
            //echo "<br>";
        }
    }


    ?>

</form>