<?php 

$connection = new mysqli(
     "localhost",
     "root",
     "",
     "school"

);

if($connection->connect_error){
    die("connection faileeed:".$connection->connect_error);
}

//echo " database connected successfully";



?>