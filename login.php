
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
           body{
                 padding:20px;
                 justify-content =center;
                 width: 100%;
                 background-color:lightblue;
           }

           .container2{
                 justify-content :center;
                 align-items:center;
                 padding:10px;
                 background-color:lightblue;
                 margin:5px;

           }
           input[text],input[email]{
                   
           padding:5px;
           margin:5px;
 

           }

    </style>
</head>
<body> 

<div class = "container">

    <form action="login.php" method="post">
        <div class = "container2">

       Name<input type="text" placeholder = "enter username" name ="username" required> <br>
       Email<input type="email" placeholder = "enter email" name ="email" required><br>
                         <button type ="submit" >Submitted</button>
            
        </div>
        
        <div class = "container2">
            <a href="dashboard.php">View Students</a>
        </div>
    </form>    
</div>


</body>
</html>








<?php 
include "db.php";
$name =trim( $_POST['username']??"");
$email =trim( $_POST['email']??"");
if ($name === "") {
    http_response_code(422);
    exit("Name is required.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    exit("Enter a valid email address.");
}//

$stmt = $connection->prepare(
"insert into students(name,email) values(?,?)"
);

$stmt->bind_param("ss",$name,$email);

if ($stmt->execute())
    echo "student registered successfully";

$stmt->close();
$connection->close();



?>