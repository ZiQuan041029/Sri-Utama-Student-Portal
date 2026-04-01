<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbName = "myFirstDB";

$conn = new mysqli($servername, $username, $password);

$sql = "CREATE DATABASE $dbName";
$conn->query($sql);

$conn->close()

?>
