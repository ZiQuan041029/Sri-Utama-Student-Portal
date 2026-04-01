<?php
require "DBConnection.php";

if(isset($_GET['student_id'])) {
    $student_id = $_GET['student_id'];


$sql = "SELECT * from `student_info` WHERE Student_ID='$student_id';";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0){
    while ($row = $result->fetch_assoc()){
        $student_id = $row['Student_ID'];
        $student_name = $row['Student_Name'];
        $NRIC_Number = $row['NRIC_Number'];
        $gender = $row['Gender'];
        $email = $row['Email'];
        $contact_number = $row['Contact_number'];
        $programme = $row['Programme'];
        $username = $row['Username'];
        $password_student = $row['Password_Student'];
    }
}}

if(isset($_POST['submit'])) {
    $student_id = $_POST['studentid'];
    $student_name = $_POST['name'];
    $NRIC_Number = $_POST['ic'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $contact_number = $_POST['number'];
    $programme = $_POST['programme'];
    $username = $_POST['username'];
    $password_student = $_POST['psw'];

    $sql = "UPDATE `student_info`
    SET Student_Name= '$student_name', NRIC_Number= '$NRIC_Number', Gender='$gender', Email='$email', Contact_number = '$contact_number', Programme = '$programme', Username= '$username', Password_Student= '$password_student'
    WHERE `Student_ID` = '$student_id';";

    if ($conn->query($sql) === TRUE) {
        echo "Table updated successfully.";
    } else {
        echo "Error updating table: " . $conn->error;
    } 

    header("Location: Student_List.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sign Up Page</title>
  <link rel="stylesheet" href="signup.css">
  <style>
    body {
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    text-align: center;
    justify-content: center;
    align-items: center;
    }

    .box-container{
      text-align: center;
      width: 50%;
      margin:auto;
      border: 1px solid black;
      padding: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }

    .form-group label {
        margin-bottom: 5px;
        text-align: left;
    }

    .form-group input {
        padding: 5px;
        width: 100%;
        align-items: left;
    }
  </style>
  <script>
  function validateForm() {
    var passwordInput = document.getElementById('psw');
    var confirmPasswordInput = document.getElementById('confirmpassword');
    var password = passwordInput.value;
    var confirmPassword = confirmPasswordInput.value;

    if (password !== confirmPassword) {
      alert("Password and Confirm Password must match.");
      return false;
    }

    return true;
  }  
</script>


</head>
<body>
  <h1>SRI UTAMA STUDENT MANAGEMENT SYSTEM</h1>
  <div class="box-container">
    <h2>Sign Up a New Student</h2>
    <form id="signup-form" method="POST" action="updateList.php" onsubmit="return validateForm()">
      <div class="form-group">
        <label for="name">Student ID: </label>
        <input type="text" name="studentid" id="name" placeholder="Student Name (as per NRIC)" value="<?php echo $student_id; ?>" readonly><br>

        <label for="name">Student Name (as per NRIC): </label>
        <input type="text" name="name" id="name" placeholder="Student Name (as per NRIC)" value="<?php echo $student_name; ?>" required><br>

        <label for="name">NRIC Number: </label>
        <input type="text" name="ic" id="ic" placeholder="NRIC number" oninput="validateIC(this)" value="<?php echo $NRIC_Number; ?>" required><br>  

        <label for="name">Gender: </label>
        <td>
          <select name="gender" required>
          <option value ="" selected disabled>Gender</option>  
          <option value ="male" <?php if($gender == "Male") {echo "selected"; } ?>>Male</option>
          <option value ="female" <?php if($gender == "Female") {echo "selected"; } ?>>Female</option>
          <option value ="none" <?php if($gender == "None") {echo "selected"; } ?>>Prefer not to say</option>
          </select><br>
        </td>

        <label for="name">Student Email: </label>
        <input type="text" name="email" id="email" placeholder="Email-address" oninput="validateEmail(this)" value="<?php echo $email; ?>" required><br>

        <label for="name">Contact Number: </label>
        <input type="text" name="number" id="number" placeholder="Contact Number" value="<?php echo $contact_number; ?>" required><br>
        
        <label for="name">Programme: </label>
        <td>
        <select name="programme" required>
          <option value="" selected disabled>Choose your programme</option>
          <option value="Foundation in Computing" <?php if($programme == "Foundation in Computing") {echo "selected"; } ?>>Foundation in Computing</option>
          <option value="Foundation in Business" <?php if($programme == "Foundation in Business") {echo "selected"; } ?>>Foundation in Business</option>
          <option value="Foundation in Science" <?php if($programme == "Foundation in Science") {echo "selected"; } ?>>Foundation in Science</option>
          <option value="Foundation in Arts" <?php if($programme == "Foundation in Arts") {echo "selected"; } ?>>Foundation in Arts</option>
        </select><br>
        </td>
    
        <label for="name">Username: </label>
        <input type="text" name="username" id="username" placeholder="Username" value="<?php echo $username; ?>" required><br>

        <label for="name">New password: </label>
        <input type="text" name="psw" id="psw" placeholder="Password" value="<?php echo $password_student; ?>" required><br>

    </div>

      <button type="submit" name="submit" id="button">Update</button>
    </form>

  </div>

<?php
  include_once 'footer.php';
?>
