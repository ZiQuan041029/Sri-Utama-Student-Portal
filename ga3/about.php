<?php 
session_start();
require "DBConnection.php";
if (isset($_SESSION['user'])){
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="about.css">


 <script>
    var carousel = document.querySelector('.carousel');
    var prevButton = document.querySelector('.prev-arrow');
    var nextButton = document.querySelector('.next-arrow');

    prevButton.addEventListener('click', function () {
      carousel.style.animationDirection = 'reverse';
    });

    nextButton.addEventListener('click', function () {
      carousel.style.animationDirection = 'normal';
    });
  </script>
</body>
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

  <div class="carousel-container">
    <div class="carousel">
      <div class="slide">
        <img src="sriutama.jpg" alt="Image 1" class="img1">
      </div>
      <div class="slide">
        <img src="school.jpg" alt="Image 2" class="img1">
      </div>
      <div class="slide">
        <img src="lake.png" alt="Image 3" class="img1">
      </div>
    </div>
    <button class="carousel-arrow prev-arrow">&#8249;</button>
    <button class="carousel-arrow next-arrow">&#8250;</button>
  </div>
  <div class="carousel-text">
    <h1 class="intro">INTRODUCTION OF SRI UTAMA</h1>
    <h2>Since 2000, Sri Utama College has established itself as the Best Pre-University in Malaysia, in academic excellence and track records for placing students into top universities of their choice. Sri Utama College offers several programmes, including Cambridge A Level, South Australian Certifcate of Education International, Foundation, Diploma and Professional programmes.</h2>
    <br>
    <br>
    <div class="top1">
      <center><img src="top1.png" class="Photo" height="500" width="600"></center>
    </div>
    <h3>RANKING #1</h3>
    <center><img src="view.jpg" class="view" height="500" width="1500"></center>
  </div>
    
  <script>
      var carousel = document.querySelector('.carousel');
      var prevButton = document.querySelector('.prev-arrow');
      var nextButton = document.querySelector('.next-arrow');

      prevButton.addEventListener('click', function () {
        carousel.style.animationDirection = 'reverse';
      });

      nextButton.addEventListener('click', function () {
        carousel.style.animationDirection = 'normal';
      });
    </script>
</body>
</html>
<?php
  require 'footer.php';
?>
<?php

}
?>
