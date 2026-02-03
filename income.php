<?php
include 'config.php';

if(isset($_POST['amount'])){
    $amount = $_POST['amount'];
    $conn->query("INSERT INTO income (amount) VALUES ('$amount')");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>บันทึกรายได้</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#6dd5fa,#a1eafb);
}

.card{
    background:#ffffff;
    width:360px;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,.25);
    text-align:center;
}

.card h2{
    margin-bottom:20px;
    color:#034078;
}

.card input{
    width:100%;
    padding:12px;
    font-size:18px;
    border-radius:12px;
    border:1px solid #ccc;
    margin-bottom:20px;
    text-align:center;
}

.card button{
    width:100%;
    padding:12px;
    font-size:18px;
    border:none;
    border-radius:12px;
    background: linear-gradient(135deg,#38bdf8,#2563eb);
    color:#fff;
    cursor:pointer;
}

.card button:hover{
    opacity:.9;
}
</style>
</head>

<body>

<div class="card">
    <h2>💰 บันทึกรายได้</h2>
    <form method="post">
        <input type="number" name="amount" placeholder="กรอกจำนวนเงิน (บาท)" required>
        <button type="submit">บันทึก</button>
    </form>
</div>

</body>
</html>
