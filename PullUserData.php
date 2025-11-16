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

$json_array = array();

if($searchUserResult->num_rows>0)
    {
        while($row = $searchUserResult->fetch_assoc())
        {
             $json_array[] = $row;
        }
        echo json_encode($json_array);
    }
else 
    {
        die("4");//No user in table
    }
$conn->close();
?>