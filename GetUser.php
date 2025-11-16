<?php
$servername = "localhost";
$DbUsername = "root";
$DbPassword = "root";
$DbName = "streamdatabase";

$conn = new mysqli($servername, $DbUsername, $DbPassword, $DbName);
if ($conn->connect_error) {
    die("1"); //1 = connection error
}

$UserID = $_POST["userID"];

$searchQuery = "SELECT * FROM chatterstats WHERE userID = '".$UserID."';";
try{
    $searchUserResult = $conn->query($searchQuery);
    if ($searchUserResult == false) 
    {
        die("2");//failed insert because query didnt work
    }
}
catch(exception $e){
    die("3");//query failure
}

if($searchUserResult->num_rows>0)
    {
        $row = $searchUserResult->fetch_assoc();
        echo($row["Username"]);
    }
else 
    {
        die("4");//No user in table
    }
$conn->close();
?>