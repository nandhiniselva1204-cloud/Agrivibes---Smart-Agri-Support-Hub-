<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){ die("DB Failed"); }

/* DELETE (optional) */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM recommendation_history WHERE id=$id");
}

/* FETCH DATA */
$result = $conn->query("SELECT * FROM recommendation_history ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Farmer Recommendation History</title>

<style>
/* GLOBAL */
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#e8f5e9,#ffffff);
min-height:100vh;
}

/* CONTAINER */
.container{
max-width:1200px;
margin:30px auto;
padding:0 15px;
}

/* TOP BAR */
.top-bar{
background:linear-gradient(135deg,#1b5e20,#43a047);
color:#fff;
padding:18px 25px;
border-radius:15px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
animation:fadeDown 0.6s ease;
}

.top-bar h2{
font-size:22px;
}

/* BACK BUTTON */
.back-btn{
background:#fff;
color:#2e7d32;
padding:8px 16px;
border-radius:20px;
text-decoration:none;
font-weight:600;
transition:0.3s;
}

.back-btn:hover{
background:#c8e6c9;
transform:scale(1.05);
}

/* TABLE CARD */
.table-box{
margin-top:25px;
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
padding:20px;
border-radius:18px;
box-shadow:0 15px 40px rgba(0,0,0,0.15);
animation:fadeUp 0.7s ease;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
overflow:hidden;
border-radius:12px;
}

/* HEADER */
th{
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:#fff;
padding:14px;
font-weight:600;
}

/* ROWS */
td{
padding:12px;
text-align:center;
border-bottom:1px solid #eee;
transition:0.3s;
}

tr:hover{
background:#f1f8e9;
transform:scale(1.01);
}

/* CROP NAME */
td b{
color:#1b5e20;
font-size:15px;
}

/* RISK COLORS */
.low{
color:#2e7d32;
font-weight:700;
}

.medium{
color:#f57c00;
font-weight:700;
}

.high{
color:#d32f2f;
font-weight:700;
}

/* SCORE BADGE */
.score{
background:#e8f5e9;
color:#1b5e20;
padding:6px 12px;
border-radius:20px;
font-weight:600;
}

/* DATE */
.date{
font-size:13px;
color:#777;
}

/* DELETE BUTTON */
.btn-delete{
background:linear-gradient(135deg,#e53935,#c62828);
color:#fff;
padding:6px 14px;
border-radius:20px;
text-decoration:none;
font-size:13px;
transition:0.3s;
}

.btn-delete:hover{
transform:scale(1.1);
box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

/* EMPTY STATE */
.empty{
text-align:center;
padding:30px;
color:#777;
font-size:16px;
}

/* ANIMATIONS */
@keyframes fadeDown{
from{opacity:0; transform:translateY(-20px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes fadeUp{
from{opacity:0; transform:translateY(30px);}
to{opacity:1; transform:translateY(0);}
}
</style>

</head>
<body>

<div class="container">

<div class="top-bar">
    <a href="admin_crop_rules.php" class="back-btn">← Back</a>
    <h2>📊 Farmer Recommendation History</h2>
</div>

<div class="table-box">
<table>

<tr>
<th>ID</th>
<th>Farmer</th>
<th>Soil</th>
<th>Season</th>
<th>Water</th>
<th>Suggested Crop</th>
<th>Risk</th>
<th>Score</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php if($result->num_rows > 0): ?>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['farmer_name'] ?></td>
<td><?= $row['soil_type'] ?></td>
<td><?= $row['season'] ?></td>
<td><?= $row['water_level'] ?></td>

<td><b><?= $row['suggested_crop'] ?></b></td>

<td class="<?= strtolower($row['risk_level']) ?>">
<?= $row['risk_level'] ?>
</td>

<td class="score"><?= $row['total_score'] ?></td>
<td class="date"><?= $row['created_at'] ?></td>

<td>
<a class="btn-delete"
href="?delete=<?= $row['id'] ?>"
onclick="return confirm('Delete record?')">
Delete
</a>
</td>

</tr>
<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="10" class="empty">
📭 No recommendation history available
</td>
</tr>

<?php endif; ?>

</table>
</div>
</div>
</body>
</html>