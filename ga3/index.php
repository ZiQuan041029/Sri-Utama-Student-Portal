<?php 
  include_once 'header-index.php'
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Page</title>
  <link rel="stylesheet" href="index.css">
</head>

<body>
  <h1>SRI UTAMA MANAGEMENT SYSTEM</h1>
  <div class="container">
    <h2>Login</h2>
    <form method="POST" action="login.php">
      <div class="role">
        <label for="role">Logging in as:</label><br>

        <input type="radio" name="role" id="role" required value="Student"> Student
        <input type="radio" name="role" id="role" required value="Staff"> Staff <br>
      </div>

      <div class="form-group">
        <label for="username">Username:</label><br>
        <input type="text" name="username" id="username" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>
      </div>

      <input type="submit" name="submit" value="Login">
    </form>


    <p>Don't have an account yet?</p>
    <a href="signup.php">Sign Up</a>
  </div>

<?php
  require 'footer.php';
?>

</body>
