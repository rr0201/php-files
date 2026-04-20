<?php

//Indexed Array
//     ↓array name    0(個々)        1        2
       $fruits = ['Apple','Banana','Orange'];

//Note:the numbers are used to identify value;index numbers.

echo "First Fruit: " . $fruits[0];
echo "<br>";
echo "Second Fruit: " . $fruits[1];
echo "<br>";
echo "Third Fruit: " . $fruits[2];
echo "<br>";

echo "<hr>";

foreach($fruits as $fruit){
    echo "Fruits: " . $fruit . "<br>";
}

  //Associative Array
  $friends = ["name1" =>"John","name2" =>"Peter",
  "name3" =>"Mary","name4" => "Jane"];  //name =key,John =value

  echo "<hr>";
  echo "Display the array using print_r <br>";
  print_r($friends);
   // displays the keys and value of an array
   // it prints human readable information

   echo "<hr>";
   echo "Individual Display <br>";
   echo $friends["name4"];
   echo "<br>";
   echo $friends["name1"];

   echo "<hr>";
   echo "Display all using loop <br>";
   foreach($friends as $key => $value){
     echo "$key is $value <br>";
   }

   $market = array(
     "round"   => array("fruit" => "Orange","fruit2" => "Grapes"),
     "yellow" =>  array("fruit3" =>"Banana","fruit4"=>"Mango")
   );

 //Display fruit

 echo $market['round']['fruit'];
 echo "<br>";

 //Display using foreach loop
 foreach($market as $description => $fruits){
   echo "<h3> Fruits: </h3>";

  foreach($fruits as $key =>$value){
    echo "$description: $key = $value " . "<br>";
  }
  echo "<hr>";

    }
?>