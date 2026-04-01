<?php

require "DBConnection.php";

$sql = "INSERT INTO `Student_info` (`Student_Name`, `NRIC_Number`, `Gender`, `Contact_number`, `Programme`, `Email`, `Username`, `Password_Student`) VALUES
                ('Mark', '040803-10-8888', 'Male', '012-3456789', 'Foundation In Computing', 'mark@gmail.com', 'mark123', 'student123')";

$conn->query($sql);

$sql = "INSERT INTO `Student_info` (`Student_Name`, `NRIC_Number`, `Gender`, `Contact_number`, `Programme`, `Email`, `Username`, `Password_Student`) VALUES
                ('Zi Yang', '040623-10-5568', 'Male', '012-3485768', 'Foundation In Arts', 'ziyang@gmail.com', 'ziyang123', 'student123')";

$conn->query($sql);

$sql = "INSERT INTO `Student_info` (`Student_Name`, `NRIC_Number`, `Gender`, `Contact_number`, `Programme`, `Email`, `Username`, `Password_Student`) VALUES
                ('Wong Jun', '041125-10-1234', 'Male', '012-7456789', 'Foundation In Business', 'wongjun@gmail.com', 'jun123', 'student123')";

$conn->query($sql);

$sql = "INSERT INTO `Student_info` (`Student_Name`, `NRIC_Number`, `Gender`, `Contact_number`, `Programme`, `Email`, `Username`, `Password_Student`) VALUES
                ('Nicholas', '040715-10-5628', 'Male', '012-5453846', 'Foundation In Science', 'nicholas@gmail.com', 'nicholas123', 'student123')";

$conn->query($sql);

$sql = "INSERT INTO `Student_info` (`Student_Name`, `NRIC_Number`, `Gender`, `Contact_number`, `Programme`, `Email`, `Username`, `Password_Student`) VALUES
                ('Zi Quan', '041022-10-5282', 'Male', '012-3473549', 'Foundation In Engineering', 'ziquan@gmail.com', 'quan123', 'student123')";

$conn->query($sql);

$sql = "INSERT INTO `Staff_info` (`Username`, `Password_Staff`, `Staff_Name`, `Gender`, `Email`) VALUES
        ('alicia123', 'admin123', 'Alicia', 'Female', 'alicia@gmail.com')";

$conn->query($sql);

$sql = "INSERT INTO `Staff_info` (`Username`, `Password_Staff`, `Staff_Name`, `Gender`, `Email`) VALUES
        ('jessica123', 'admin123', 'Jessica', 'Female', 'jessica@gmail.com')";

$conn->query($sql);

$sql = "INSERT INTO `Staff_info` (`Username`, `Password_Staff`, `Staff_Name`, `Gender`, `Email`) VALUES
        ('lewis123', 'admin123', 'Lewis', 'Male', 'lewis@gmail.com')";

$conn->query($sql);

$sql = "INSERT INTO `Staff_info` (`Username`, `Password_Staff`, `Staff_Name`, `Gender`, `Email`) VALUES
        ('nelson123', 'admin123', 'Nelson', 'Male', 'nelson@gmail.com')";

$conn->query($sql);

$sql = "INSERT INTO `Staff_info` (`Username`, `Password_Staff`, `Staff_Name`, `Gender`, `Email`) VALUES
        ('steven123', 'admin123', 'Steven', 'Male', 'steven@gmail.com')";

$conn->query($sql);

?>