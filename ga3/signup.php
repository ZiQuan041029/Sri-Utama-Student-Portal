<?php 
  require "DBConnection.php";
  session_start();
  include_once 'header-staff.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Sign Up Page</title>
  <link rel="stylesheet" href="signup.css">
  <link rel="stylesheet" href="header.css">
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
    <form id="signup-form" method="POST" action="Signconn.php" onsubmit="return validateForm()">
      <div class="form-group">
        <label for="name">Student Name (as per NRIC): </label>
        <input type="text" name="name" id="name" placeholder="Student Name (as per NRIC)"  required><br>

        <label for="name">NRIC Number: </label>
        <input type="text" name="ic" id="ic" placeholder="NRIC number" oninput="validateIC(this)" required><br>  

        <label for="name">Gender: </label>
        <td>
          <select name="gender" required>
          <option value ="" selected disabled>Gender</option>  
          <option value ="male" required>Male</option>
          <option value ="female">Female</option>
          <option value ="none">Prefer not to say</option>
          </select><br>
        </td>

        <label for="name">Student Email: </label>
        <input type="text" name="email" id="email" placeholder="Email-address" oninput="validateEmail(this)" required><br>

        <label for="name">Contact Number: </label>
        <input type="text" name="number" id="number" placeholder="Contact Number" required><br>

        <label for="name">Programme: </label>
        <td>
          <select name="programme" required>
            <option value ="" selected disabled>Choose your programme</option>  
            <option value ="Foundation in Computing">Foundation in Computing</option>
            <option value ="Foundation in Business">Foundation in Business</option>
            <option value ="Foundation in Science">Foundation in Science</option>
            <option value ="Foundation in Arts">Foundation in Arts</option>
          </select><br> 
        </td>
    
        <label for="name">Username: </label>
        <input type="text" name="username" id="username" placeholder="Username" required><br>

        <label for="name">New password: </label>
        <input type="password" name="psw" id="psw" placeholder="Password" required><br>

        <label for="name">Confirm password: </label>
        <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" required><br>
      </div>

      <button type="submit" name="submit" id="button">Sign Up</button>
    </form>

  </div>

<?php
  include_once 'footer.php';
?>

