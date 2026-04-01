<?php 
require "DBConnection.php";

if(isset($_POST["submit"])){
    $student_name = $_POST['name'];
    $student_ic= $_POST['ic'];
    $student_gender= $_POST['gender'];
    $student_email= $_POST['email'];
    $student_number= $_POST['number'];
    $student_programme=$_POST['programme'];
    $student_username= $_POST['username'];
    $student_password= $_POST['psw'];

    $stmt= $conn->prepare(
        "INSERT INTO `student_info` (`Student_Name`, `NRIC_Number`, `Gender`,`Email`,`Contact_number`,`Programme`,`Username`,`Password_Student`) VALUES
                (?,?,?,?,?,?,?,?);"
    );

    $stmt->bind_param("ssssssss", $student_name, $student_ic,  $student_gender, $student_email,$student_number,$student_programme, $student_username, $student_password);
    $stmt->execute();

    header("Location: Student_List.php");
    exit();

} else echo "Error inserting record: ". $conn->error;

?>