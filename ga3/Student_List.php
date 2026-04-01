<?php 
require "DBConnection.php";
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="header.css">
    <style>
        button.A {
        background-color: #2b302c; 
        border: none;
        color: white;
        padding: 10px 28px;
        text-decoration: underline;
        font-size: 20px;
        display: block;
        margin-left: 80%;
        }

        button {
        cursor: pointer;
        }

        body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        padding-bottom: 80px;
        min-height: 100vh;
        position: relative;
        }

        .content {
        padding: 16px;
        }

        table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
        margin-left: 0;
        margin-right: 0;
        }

        td, th {
        border: 1px solid #dddddd;
        text-align: center;
        padding: 8px;
        }

        tr:nth-child(even) {
        background-color: #dddddd;
        }

        h1{
        text-align: center;
        }

        .mini td, .mini th{
        border: 0px;
        }

        a:link{
        text-decoration: none;
        }

        .logout{
        height: 20px;
        background-color: black;
        color: black;
        }

        .checkbox{
        visibility: hidden;
        }

        .btn{
            float: right;
            margin-right: 20px;
            margin-bottom: 20px;
            width: 100px;
            height: 50px;
            font-size: x-large;
            colour: black;

        }

        .savebtn{
            width: 70px;
            height: 35px;
            font-size: large;
            text-align:center;
        }

        input{
            border: none;
            outline:none;
            background-color: transparent;
            text-align: center;
            font-size:medium;
        }

    </style>
    <script>
      window.onscroll = function() {myFunction()};

      var header = document.getElementById("myHeader");
      var sticky = header.offsetTop;

      function myFunction() {
        if (window.pageYOffset > sticky) {
          header.classList.add("sticky");
        } else {
          header.classList.add("sticky");
        }
      }

      function confirmation(){
        option = confirm("Are you sure you want to delete this row")
        if (option){
          return true
        }
        else{
          return false
        }
      }

      function confirmation_logout(){
        option = confirm("Are you sure you want to logout")
        if (option){
          return true
        }
        else{
          return false
        }
      }

      function editColumn(columnIndex) {
        const table = document.getElementById('Student_List');

        for (let i = 0; i < table.rows.length; i++) {
            const row = table.rows[i];
            const cell = row.cells[columnIndex];

            // Create input field and set initial value
            const input = document.createElement('input');
            input.type = 'text';
            input.value = cell.textContent;

            // Replace cell content with input field
            cell.innerHTML = '';
            cell.appendChild(input);
        }
    }

      function negative(id) {
      var elements = document.getElementsByClassName(id);
      for (var i = 0; i < elements.length; i++) {
        var value = elements[i].value;
        if (value < 0) {
          alert("You've entered a negative number");
          elements[i].value = '';
        }
      }
      }

    </script>
</head>
<body>
<?php
      if ($_SESSION['user'] == 'mark123' || $_SESSION['user'] == 'ziyang123' || $_SESSION['user'] == 'jun123' || $_SESSION['user'] == 'nicholas123' || $_SESSION['user'] == 'quan123'){
        echo "<nav class='navbar'>
        <div class='left-section'>
            <div class= 'logo'>
                <img class='logo' src='logo.jpg' alt='Logo'>
            </div>
            <h1 class='title'>Sri Utama <br>Student</h1>
        </div>
        <ul>
            <li><a href='about.php'>Home</a></li>
            <li><a href='Student_info.php'>Info</a></li>
            <li><a href='developers.php'>About us</a></li>
            <li><a href='logout.php'>Logout</a></li>
        </ul>
    </nav>";
      }else{
        echo "<nav class='navbar'>
        <div class='left-section'>
            <div class= 'logo'>
                <img class='logo' src='logo.jpg' alt='Logo'>
            </div>
            <h1 class='title'>Sri Utama <br>Staff</h1>
        </div>
        <ul>
            <li><a href='about.php'>Home</a></li>
            <li><a href='Staff_info.php'>Info</a></li>
            <li><a href='Student_list.php'>Student List</a></li>
            <li><a href='logout.php'>Log Out</a></li>
        </ul>
    </nav>";
      }
  ?>
</body>

<div class="content">
  <h1>Student List</h1>
 
  <button class="btn"><a href="signup.php">Add</a></button>

    <table id="student-list">
    <tr>
      <th>Student ID</th>
      <th>Student Name</th>
      <th>NRIC Number</th>
      <th>Gender</th>
      <th>Student Email</th>
      <th>Contact Number</th>
      <th>Programme</th>
      <th>Username</th>
      <th>Password</th>
      <th>Edit</th>
      <th>Remove</th>
    </tr>
    <form action='updateList.php' method='post'>
    <?php
    $sql = "SELECT * from `student_info`;";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0){
      while ($row = $result->fetch_assoc()){
        echo "<tr>
        <td>". $row['Student_ID']. "</td>
        <td>". $row['Student_Name']. "</td>
        <td>". $row['NRIC_Number']. "</td>
        <td>". $row['Gender']. "</td>
        <td>". $row['Email']. "</td>
        <td>". $row['Contact_number']. "</td>
        <td>". $row['Programme']. "</td>
        <td>". $row['Username']. "</td>
        <td>". $row['Password_Student']. "</td>
        <td><a href='updateList.php?student_id=".$row['Student_ID']."'>Edit</a></form>
        <td> <form method='POST' action='delete.php' onsubmit='return confirmation()'><button type='submit' name='delete' value='". $row['Student_ID']. "'>Delete</button></td></form>
        ";
        }
    }
    ?>
    <tr>
    </tr>
    </table>

</body>
</html>
