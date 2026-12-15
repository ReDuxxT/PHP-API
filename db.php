<?php 

$connection = new mysqli(
     "localhost",
     "root",
     "",
     "school"

);//

if($connection->connect_error){
    die("connection faileeed:".$connection->connect_error);
}

//echo " database connected successfully  -       > an error occured while connecting to the database:".$connection->connect_error;



?>