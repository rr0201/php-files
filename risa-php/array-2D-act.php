<?php

$japanregion = array(
    "Hokkaido" => array("Hokkaido" => "Sapporo"),
    "Chubu" => array("Ishikawa" => "Kanazawa","Shizuoka" =>"Fuji","Toyama" => "Toyama","Aichi" =>"Nagoya"),
    "Chugoku" => array("Yamaguchi" =>"Shimonoseki","Tottori"=>"Tottori"),
);

foreach($japanregion as $region =>$prefecture){
    echo "<h2>$region</h2>";
    echo "<table>
           <tr>
            <th>Prefecture</th>
            <th>City</th>
           </tr>";

   //foreach($region as $prefecture =>$city)        
}



?>




<h2>Hokkaido</h2>

<table>
    <tr>
        <th>Prefecture</th>
        <th>City</th>
    </tr>
</table>