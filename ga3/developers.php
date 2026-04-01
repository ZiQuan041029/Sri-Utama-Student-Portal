<?php 
session_start();
  require "DBConnection.php";
  if (isset($_SESSION['user'])){
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us</title>
  <link rel="stylesheet" href="developers.css">
  <link rel="stylesheet" href="header.css">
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
  <h1 class="heading">THE DEVELOPERS</h1>
  <br>
  <br>
  <br>
  <div class="container">
    <div class="member">
      <img src="marklee.jpeg" class="photo" height="400" width="500">
      <div class="member-details">
        <p class="text">Name: Lee Jun Hao</p>
        <p class="text">Student ID: 0357050</p>
        <p class="text">Hello, I'm 19 years old. I'm a student in Taylor's College, currently studying in Foundation in Computing. I'm a passionate individual with diverse interests and skills. I enjoy exploring various fields and expressing my creativity through different mediums. Whether it's designing websites, writing code, or pursuing artistic endeavors, I strive to make a positive impact through my work</p>
      </div>
    </div><br>

    <div class="member">
      <div class="member-details-left">
        <p class="text">Name: Wong Jun</p>
        <p class="text">Student ID: 0356109</p>
        <p class="text">Hello! My name is Wong Jun and I am currently 19 years old taking Foundation in Computing in Taylors. I enjoy doing coding for now and a huge fan for problem solving. Not to mention, I also enjoy traveling the world so I study Computing to work from home :D</p>
      </div>
      <div class="photo-container">
        <img src="wongjun.jpeg" class="photo" height="400" width="500">
      </div>
    </div><br>

    <div class="member">
      <img src="nicholas.jpeg" class="photo" height="400" width="500">
      <div class="member-details">
        <p class="text">Name: Han Yong Ting</p>
        <p class="text">Student ID: 0357487</p>
        <p class="text">Hi, My name is Han Yong Ting, and I am a student at Taylor's College. At the age of 19, I am in the last semester of Foundation in Computing. I consider myself to be an energetic and inquisitive person. I appreciate having fun with my friends and studying during the three semesters. Personally, I believe I have an optimistic attitude, which is beneficial when dealing with challenges.</p>
      </div>
    </div><br>

    <div class="member">
      <div class="member-details">
        <p class="text">Name: Chew Zi Yang</p>
        <p class="text">Student ID: 0357487</p>
        <p class="text">Hi, I am a 19 years old teenager. I am studying in Taylors College now with course Foundation In Computing. I enjoy playing basketball and study. </p>
      </div>
      <img src="ziyang.jpeg" class="photo" height="400" width="500">
      </div><br>

      <div class="member">
        <img src="ziquan.jpeg" class="photo" height="400" width="500">
        <div class="member-details">
          <p class="text">Name: Ong Zi Quan</p>
          <p class="text">Student ID: </p>
          <p class="text">HI! I'm Zi Quan, a 19-year-old student currently pursuing the Foundations in Computing course at Taylor University. When I'm not immersed in the world of technology and coding, you can often find me on the basketball court or enjoying a game of snooker.</p>
        </div>
      </div><br>
  </div>

<?php
  include_once 'footer.php';
?>

</body>
</html>

<?php
  }
?>