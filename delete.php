<?php 
include "db.php";


$id = 11;

$stmt = $connection->prepare(
    "delete from students where id = ?"
);

$stmt->bind_param("i",$id);

if($stmt->execute())
    echo "deleted successfully";
$stmt->close();
$connection->close();









?>