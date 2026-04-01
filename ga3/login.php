<?php

require "DBConnection.php";

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $success = false;

    if ($role == "Student"){

        $sql = "SELECT * FROM Student_info WHERE Username = '$username' AND Password_Student = '$password';";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0){
            while ($row = $result->fetch_assoc()){
                if ($row['Username'] === $username && $row['Password_Student'] === $password){
                    $success = true;
                    session_start();

                    $_SESSION["user"] = $username;
                    header("Location: about.php");
                }
            }
        }

    }elseif ($role == "Staff"){
        $sql = "SELECT * FROM Staff_info WHERE Username = '$username' AND Password_Staff = '$password';";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0){
            while ($row = $result->fetch_assoc()){
                if ($row['Username'] === $username && $row['Password_Staff'] === $password){
                    $success = true;
                    session_start();

                    $_SESSION["user"] = $username;
                    header("Location: about.php");
    }
}
}
}
    if ($success == false) {
        header("Location: index.php");
        exit();
    }
}
