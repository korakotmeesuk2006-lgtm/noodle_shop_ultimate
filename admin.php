<?php
session_start();
if(!isset($_SESSION['admin'])){
  header("location:login.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="assets/style.css"></head>
<body>

<header>
<h1>Dashboard ร้านก๋วยเตี๋ยว</h1>
<nav>
<a href="tables.php">ผังโต๊ะ</a>
<a href="income.php">รายได้</a>
<a href="logout.php">ออก</a>
</nav>
</header>

</body>
</html>
