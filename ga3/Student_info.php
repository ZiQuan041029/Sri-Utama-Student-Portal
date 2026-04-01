<?php 
session_start();
  require "DBConnection.php";
  if (isset($_SESSION['user'])){
?>

<!DOCTYPE html>
<html>
<head>
    
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Student Information</title>
    <link rel="stylesheet" href="header.css">
	<link rel="stylesheet" href="Student_Info.css">
    <script>
  function confirmation_logout(){
        option = confirm("Are you sure you want to logout")
        if (option){
          return true
        }
        else{
          return false
        }
      }
  </script>
</head>
<body>
<?php

if ($_SESSION['user'] == 'alicia123' || $_SESSION['user'] == 'jessica123' || $_SESSION['user'] == 'nelson123' || $_SESSION['user'] == 'steven123' || $_SESSION['user'] == 'lewis123') {
  echo "<nav class='navbar'>
  <div class='left-section'>
      <div class='logo'>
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
} else {
  echo "<nav class='navbar'>
  <div class='left-section'>
      <div class='logo'>
          <img class='logo' src='logo.jpg' alt='Logo'>
      </div>
      <h1 class='title'>Sri Utama <br>Student</h1>
  </div>
  <ul>
      <li><a href='about.php'>Home</a></li>
      <li><a href='Student_info.php'>Info</a></li>
      <li><a href='developers.php'>About us</a></li>
      <li><a href='logout.php'>Log Out</a></li>
  </ul>
</nav>";
}
?>
  <h1>Student Information</h1>
    <div class="container">
    <table>
		<?php
		$sql = "SELECT * from `Student_info`;";
		$result = $conn->query($sql);
		if ($result && $result->num_rows > 0){
		while ($row = $result->fetch_assoc()){
			if ($_SESSION['user'] == $row['Username']){
			echo "
			<tr>
				<td>Student ID: </td>
				<td>". $row['Student_ID']. "</td>
			</tr>
			<tr>
				<td>Name: </td>
				<td>". $row['Student_Name']. "</td>
			</tr>
            <tr>
				<td>Programme : </td>
				<td>". $row['Programme']. "</td>
			</tr>
			<tr>
				<td>Gender: </td>
				<td>". $row['Gender']. "</td>
			</tr>
			<tr>
				<td>Email: </td>
				<td>". $row['Email']. "</td>
			</tr>
				";
		}
		}
    ?>
  </table>



</div>
</body>
</html>

<?php
  }
}
?>