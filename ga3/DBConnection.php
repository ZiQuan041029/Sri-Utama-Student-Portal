<?php 

$servername = "localhost";
$username = "root";
$password = "";
$dbName = "myFirstDB";

$conn = new mysqli($servername, $username, $password, $dbName);

if ($conn->connect_errno){
    die("Connection failed: ". $conn->connect_error);
}

?>