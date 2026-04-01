<?php

require "DBConnection.php";

$id = $_POST['delete'];

$selectQuery = "SELECT * FROM `Student_info` WHERE `Student_ID` = " . $id;
$result = $conn->query($selectQuery);
$student = $result->fetch_assoc();

$deleteQuery = "DELETE FROM `Student_info` WHERE `Student_ID` = " . $id;
$deleteResult = $conn->query($deleteQuery);

if ($deleteResult) {
    $stmt = $conn->prepare(
        "INSERT INTO `record` (Student_ID, Student_Name, NRIC_Number, Programme, Record_status) VALUES (?,?,?,?,?)"
    );

    $StudentID = $student['Student_ID'];
    $StudentName = $student['Student_Name'];
    $NRICNum = $student['NRIC_Number'];
    $Programme = $student['Programme'];
    $Status = 'removed';

    $stmt->bind_param("sssss", $StudentID, $StudentName, $NRICNum, $Programme, $Status);
    $stmt->execute();

    header("Location: Student_List.php");
    exit();
} else {
    echo "Error deleting item";
}

?>
