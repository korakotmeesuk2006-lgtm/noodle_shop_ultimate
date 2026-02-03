<?php
include 'config.php';

// query ตารางโต๊ะ (ชื่อที่ถูกต้อง)
$sql = "SELECT * FROM tables_list";
$result = $conn->query($sql);

// เช็กก่อนว่า query ผ่านไหม
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ผังโต๊ะ</title>
<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#6dd5fa,#a1eafb);
}
h1{
    text-align:center;
    padding:20px;
    color:#034078;
}
.container{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(180px,1fr));
    gap:20px;
    padding:40px;
}
.table-card{
    background:#fff;
    border-radius:16px;
    padding:20px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}
.table-card.free{
    border-top:6px solid #2ecc71;
}
.table-card.busy{
    border-top:6px solid #e74c3c;
}
.status{
    margin-top:10px;
    font-weight:bold;
}
</style>
</head>

<body>
<h1>🍜 ผังโต๊ะร้านก๋วยเตี๋ยว</h1>

<div class="container">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="table-card <?php echo $row['status']=='ว่าง'?'free':'busy'; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <div class="status">
            สถานะ: <?php echo $row['status']; ?>
        </div>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
