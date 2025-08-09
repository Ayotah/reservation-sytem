<?php

//connecting to the database
require "../conn/conn.php";



//defining initial values for variables


$place = $date = $members = "";
$placeErr = $dateErr = $membersErr = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
   // process form data

   if(empty($_POST["place"])){
       $placeErr = "Place is required";
   } else {
       $place = test_input($_POST["place"]);
   }

   if(empty($_POST["date"])){
       $dateErr = "Date is required";
   } else {
       $date = test_input($_POST["date"]);
   }

   if(empty($_POST["members"])){
       $membersErr = "Number of members is required";
   } else {
       $members = test_input($_POST["members"]);
   }

}
// $place = "yaounde";
// $date = "2023-10-10";
// $members = 2;

 $stmt = $conn->prepare("INSERT INTO reservation (place, date, members) VALUES(?,?,?)");
    $stmt->bind_param("ssi", $place, $date, $members);
if($stmt->execute() == true){
    header("Location: ../success.php");
} else {
    echo "Failed to submit data.";
 }


// Close the connection
$stmt->close();




function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    
}
?>