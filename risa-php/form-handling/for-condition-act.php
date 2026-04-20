<?php
 $start = 1;
 $end = 10;

 for(;$start <= $end; $start++){
    if($start % 2 ==1){
        echo "$start-";
    }elseif($start % 2 ==0){
        if($start !=10){
            echo "$start.";
        }else{
            echo "$start";
        }
    }
 }
?>