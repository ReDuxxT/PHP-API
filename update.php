<?php 
include "db.php";

$id = 13;
$name  = "Joan Mirugi";
$email = "mirugi@gmail.com";



$stmt = $connection->prepare(
    "UPDATE students SET name =? ,email =? WHERE id = ?"
);


$stmt->bind_param("ssi",$name,$email, $id);

if ($stmt -> execute())
    echo "record updaterd successfully";

$stmt->close();



$connection->close();







?>