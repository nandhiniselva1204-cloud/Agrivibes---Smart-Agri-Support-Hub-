<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","agrivibes_db");
if(!$conn){ die("DB Connection Failed"); }

/* Fetch Feedback */
$result = mysqli_query($conn,"SELECT * FROM farmer_feedback ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Feedback Management</title>

<style>
/* GOOGLE FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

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

/* HEADER */
.header{
background:linear-gradient(135deg,#1b5e20,#43a047);
color:white;
padding:18px 25px;
display:flex;
align-items:center;
justify-content:space-between;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
border-bottom-left-radius:15px;
border-bottom-right-radius:15px;
animation:fadeDown 0.6s ease;
}

.header h1{
font-size:20px;
letter-spacing:1px;
margin:0;
}

/* BACK BUTTON */
.back-btn{
color:white;
text-decoration:none;
background:rgba(255,255,255,0.2);
padding:8px 18px;
border-radius:25px;
font-size:14px;
transition:0.3s;
}

.back-btn:hover{
background:white;
color:#1b5e20;
transform:scale(1.05);
}

/* CONTAINER */
.container{
width:92%;
margin:40px auto;
}

/* CARD */
.card{
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
padding:25px;
border-radius:18px;
box-shadow:0 15px 40px rgba(0,0,0,0.15);
animation:fadeUp 0.7s ease;
}

/* TITLE */
.card h2{
text-align:center;
color:#1b5e20;
margin-bottom:15px;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:15px;
border-radius:12px;
overflow:hidden;
}

/* HEADER */
th{
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
padding:14px;
font-size:14px;
}

/* ROWS */
td{
padding:12px;
text-align:center;
border-bottom:1px solid #eee;
font-size:14px;
transition:0.3s;
}

tr:hover{
background:#f1f8e9;
transform:scale(1.01);
}

/* STAR RATING */
.star{
color:#ffb300;
font-size:16px;
}

/* FEEDBACK TEXT */
td:nth-child(5){
text-align:left;
max-width:250px;
}

/* COMMENT */
td:nth-child(6){
text-align:left;
max-width:250px;
color:#555;
}

/* DATE */
td:nth-child(7){
font-size:13px;
color:#777;
}

/* EMPTY STATE */
.empty{
text-align:center;
padding:25px;
color:#777;
font-weight:600;
}

/* ANIMATION */
@keyframes fadeUp{
from{opacity:0; transform:translateY(30px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes fadeDown{
from{opacity:0; transform:translateY(-20px);}
to{opacity:1; transform:translateY(0);}
}

/* MOBILE */
@media(max-width:768px){

table, thead, tbody, th, td, tr{
display:block;
}

tr{
margin-bottom:15px;
background:white;
padding:10px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th{
display:none;
}

td{
text-align:left;
padding:8px;
}

td::before{
content:attr(data-label);
font-weight:bold;
display:block;
color:#1b5e20;
}
}
</style>


</head>

<body>

<!-- HEADER -->
<div class="header">
    <a href="admin_dashboard.php" class="back-btn">← Back</a>
    <h1>Agrivibes - Feedback Management</h1>
</div>

<div class="container">
<div class="card">

<h2>Farmer Feedback List</h2>

<table>
<thead>
<tr>
<th>ID</th>
<th>Farmer Name</th>
<th>Module</th>
<th>Rating</th>
<th>Feedback</th>
<th>Comment</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td data-label="ID"><?php echo $row['id']; ?></td>

<td data-label="Farmer Name">
<?php echo htmlspecialchars($row['farmer_name']); ?>
</td>

<td data-label="Module">
<?php echo htmlspecialchars($row['module']); ?>
</td>

<td data-label="Rating">
<?php
for($i=1;$i <= $row['rating']; $i++){
    echo "<span class='star'>★</span>";
}
?>
</td>

<td data-label="Feedback">
<?php echo htmlspecialchars($row['feedback_text']); ?>
</td>

<td data-label="Comment">
<?php echo htmlspecialchars($row['comment']); ?>
</td>

<td data-label="Date">
<?php echo date("d-m-Y", strtotime($row['created_at'])); ?>
</td>

</tr>

<?php
    }
}else{
?>

<tr>
<td colspan="7" class="empty">No Feedback Available</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>