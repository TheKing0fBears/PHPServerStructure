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
$LastVisit = date("y-m-d");
$Hat = (int)$_POST["hat"];
$Color = (int)$_POST["color"];
$Currency = (int)$_POST["currency"];

$RegisterUserQuery = "INSERT INTO chatterstats VALUES ('" . $UserID . "','" . $Username . "','" . $Platform . "', '" . $TimesVisited . "','".$LastVisit."','".$Hat."','".$Color."','".$Currency."');";

try{
    $RegisterUserResult = $conn->query($RegisterUserQuery);
    if ($RegisterUserResult == false) 
    {
        die("2");//failed insert because user in table
    }
}
catch(exception $e){
    die("3");//query failure
}

echo ("User Succesfully added");
$conn->close();
?>