<?php
session_start();
include 'config.php';

if(isset($_POST['u'])){
  $u=$_POST['u'];
  $p=md5($_POST['p']);
  $q=$conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
  if($q->num_rows>0){
    $_SESSION['admin']=1;
    header("location:admin.php");
  }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="assets/style.css"></head>
<body>

<h2>🔐 เข้าสู่ระบบ</h2>
<form method="post">
<input name="u" placeholder="Username"><br><br>
<input name="p" type="password" placeholder="Password"><br><br>
<button>Login</button>
</form>
<p>admin / 1234</p>

</body>
</html>
