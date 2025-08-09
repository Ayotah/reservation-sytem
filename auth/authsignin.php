<?php
require "../conn/conn.php";
session_start();

$_email = $_password = "";
$_emailErr =  $_passwordErr = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){



    if(empty($_POST["email"])){
        $_emailErr = "email is required";
    } else{
        $_email= test_input($_POST["email"]);
    }

    if(empty($_POST["password"])){
        $_passwordErr = "Password is required";
    } else{
        $_password= test_input($_POST["password"]);
    }

$sql= "SELECT * FROM users WHERE email = '$_email'";
$result = $conn->query($sql);
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    if(password_verify($password,$row['password'])){
        $_SESSION['user_id']=$row['id'];
        $_SESSION['user_name']=$row['name'];
        $_SESSION['user_email']=$row['email'];

          
        header('Location: ../dashboard/index.php');
        exit();
}else{
     $_passwordErr= "Invalid password";
}
}
else{
    $_emailErr="email not found!!!";
}


}
function test_input($data){
$data=trim($data);
$data=stripslashes($data);
$data=htmlspecialchars($data);
}
 $conn->close();
?>
  