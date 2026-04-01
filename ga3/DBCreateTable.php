<?php

require "DBConnection.php";

$tableName = "Student_info";

$tableCheckQuery = "SHOW TABLES LIKE '$tableName'";
$tableCheckResult = $conn->query($tableCheckQuery);

if ($tableCheckResult->num_rows === 0) {
    $sql = "CREATE TABLE Student_info (
        Student_ID int(50) UNSIGNED AUTO_INCREMENT PRIMARY KEY NOT NULL,
        Student_Name VARCHAR(50) NOT NULL,
        NRIC_Number VARCHAR(14) NOT NULL,
        Gender VARCHAR(50) NOT NULL,
        Email VARCHAR(500) NOT NULL,
        Contact_number VARCHAR(12) NOT NULL,
        Programme VARCHAR(50) NOT NULL,
        Username VARCHAR(500) NOT NULL,
        Password_Student VARCHAR(50) NOT NULL
    )";

    if ($conn->query($sql)) {
        echo "Table 'Student_info' created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}

$sql = "ALTER TABLE Student_info AUTO_INCREMENT = 3001";
$conn->query($sql);

$tableName = "Staff_info";

$tableCheckQuery = "SHOW TABLES LIKE '$tableName'";
$tableCheckResult = $conn->query($tableCheckQuery);

if ($tableCheckResult->num_rows === 0) {
    $sql = "CREATE TABLE Staff_info (
        Staff_ID int(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY NOT NULL,
        Username VARCHAR(500) NOT NULL,
        Password_Staff VARCHAR(50) NOT NULL,
        Staff_Name VARCHAR(255) NOT NULL,
        Gender VARCHAR(50) NOT NULL,
        Email VARCHAR(500) NOT NULL
    )";

    if ($conn->query($sql)) {
        echo "Table 'Staff_info' created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}

$sql = "ALTER TABLE Staff_info AUTO_INCREMENT = 1001";
if ($conn->query($sql) === TRUE) {
    echo "Table 'Staff_info' altered successfully";
} else {
    echo "Error altering table 'Staff_info': " . $conn->error;
}

$tableName = "record";

$tableCheckQuery = "SHOW TABLES LIKE '$tableName'";
$tableCheckResult = $conn->query($tableCheckQuery);

if ($tableCheckResult->num_rows === 0) {
    $sql = "CREATE TABLE `Record` (
        Student_ID INT(50) AUTO_INCREMENT PRIMARY KEY,
        Student_Name VARCHAR(50) NOT NULL,
        NRIC_Number VARCHAR(14) NOT NULL,
        Programme VARCHAR(50) NOT NULL,
        Record_status VARCHAR(7) NOT NULL
    );";

    if ($conn->query($sql) === TRUE) {
        echo "Table 'Record' created successfully";
    } else {
        echo "Error creating table 'Record': " . $conn->error;
    }
}
?>