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
$Username = $_POST["username"];
$Platform = (int)$_POST["platform"];
$TimesVisited = (int)$_POST["timesvisit"];
$timezone = new DateTimeZone('America/Los_Angeles');
$datetime  = new DateTime("now",$timezone);
$LastVisit = $datetime->format("y-m-d");
$Hat = (int)$_POST["hat"];
$Color = (int)$_POST["color"];
$Currency = (int)$_POST["currency"];

$UpdateUserQuery = "UPDATE chatterstats SET TimesVisited = '".$TimesVisited."', lastVisit = '".$LastVisit."', Hat = '".$Hat."' , color ='".$Color."', currency = '".$Currency."' WHERE userID = '".$UserID."';";

try{
    $UpdateUserResult = $conn->query($UpdateUserQuery);
    if ($UpdateUserResult == false) 
    {
        die("2");//failed insert because user in table
    }
}
catch(exception $e){
    die("3");//query failure
}

echo ("User Succesfully updated");
$conn->close();
?>