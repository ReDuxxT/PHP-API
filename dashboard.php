<?php 

include "db.php";


$result = $connection -> query("select * from students");

if ($result->num_rows>0){
    $i = 0;

       while($row = $result->fetch_assoc()){
        $i++;
        echo $i." ";
        echo $row["name"]."  "."(". $row["email"].")"."<br>";
        
       }

}


//


?>