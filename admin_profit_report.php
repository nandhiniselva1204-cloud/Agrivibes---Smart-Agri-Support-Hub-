<?php
session_start();

/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ================= SESSION CHECK ================= */
if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$farmer = $_SESSION['farmer'];

/* ================= PAGINATION SETTINGS ================= */
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* ================= TOTAL RECORD COUNT (FARMER ONLY) ================= */
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM profit_calculations WHERE farmer_name=?");
$stmt->bind_param("s",$farmer);
$stmt->execute();
$count_result = $stmt->get_result();
$count_row = $count_result->fetch_assoc();
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $limit);
$stmt->close();

/* ================= FETCH PAGINATED DATA ================= */
$stmt = $conn->prepare("SELECT * FROM profit_calculations 
                        WHERE farmer_name=? 
                        ORDER BY created_at DESC 
                        LIMIT ? OFFSET ?");
$stmt->bind_param("sii",$farmer,$limit,$offset);
$stmt->execute();
$result = $stmt->get_result();

/* ================= SUMMARY (FARMER ONLY) ================= */
$stmt = $conn->prepare("SELECT net_profit FROM profit_calculations WHERE farmer_name=?");
$stmt->bind_param("s",$farmer);
$stmt->execute();
$summary_result = $stmt->get_result();

$total_profit = 0;
$total_loss = 0;

while($row = $summary_result->fetch_assoc()){
    if($row['net_profit'] >= 0){
        $total_profit += $row['net_profit'];
    } else {
        $total_loss += $row['net_profit'];
    }
}
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Premium Profit Reports</title>

<style>
/* GOOGLE FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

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
overflow-x:hidden;
}

/* HEADER */
.header{
background:linear-gradient(135deg,#1b5e20,#43a047);
color:white;
padding:18px 30px;
font-size:20px;
font-weight:600;
display:flex;
align-items:center;
gap:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
animation:fadeDown .6s ease;
}

.header a{
color:white;
text-decoration:none;
font-size:22px;
transition:0.3s;
}

.header a:hover{
transform:scale(1.2);
}

/* MAIN */
.main{
padding:40px 50px;
animation:fadeUp .7s ease;
}

/* SUMMARY CARDS */
.summary{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
margin-bottom:30px;
}

.box{
padding:25px;
border-radius:20px;
color:white;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
position:relative;
overflow:hidden;
transition:0.4s;
}

.box:hover{
transform:translateY(-8px) scale(1.03);
}

.box::before{
content:'';
position:absolute;
width:150%;
height:150%;
background:rgba(255,255,255,0.1);
top:-50%;
left:-50%;
transform:rotate(25deg);
}

.box h3{
font-size:15px;
opacity:0.9;
}

.box p{
font-size:26px;
margin-top:10px;
font-weight:700;
}

.green{ background:linear-gradient(135deg,#43a047,#2e7d32); }
.red{ background:linear-gradient(135deg,#e53935,#c62828); }
.blue{ background:linear-gradient(135deg,#1e88e5,#1565c0); }

/* CARD */
.card{
background:rgba(255,255,255,0.85);
backdrop-filter:blur(12px);
padding:30px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

/* TITLE */
.card h2{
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

th{
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
padding:14px;
font-weight:600;
}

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

/* PROFIT / LOSS */
.profit{
color:#2e7d32;
font-weight:700;
}

.loss{
color:#d32f2f;
font-weight:700;
}

/* NO DATA */
.no-data{
text-align:center;
padding:25px;
color:#888;
font-size:16px;
}

/* PAGINATION */
.pagination{
margin-top:30px;
text-align:center;
}

.pagination a{
display:inline-block;
padding:8px 14px;
margin:4px;
border-radius:20px;
text-decoration:none;
background:#e0e0e0;
color:#333;
transition:0.3s;
}

.pagination a:hover{
background:#c8e6c9;
}

.pagination a.active{
background:#1b5e20;
color:white;
}

.pagination a.nav{
background:#2e7d32;
color:white;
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

/* MOBILE */
@media(max-width:768px){
.main{ padding:20px; }
}
</style>

</head>
<body>

<div class="header">
    <a href="admin_dashboard.php">←</a>
    📊 Premium Farmer Profit Reports
</div>

<div class="main">

<div class="summary">
    <div class="box blue">
        <h3>Total Records</h3>
        <p><?php echo $total_records; ?></p>
    </div>

    <div class="box green">
        <h3>Total Profit</h3>
        <p>₹ <?php echo number_format($total_profit,2); ?></p>
    </div>

    <div class="box red">
        <h3>Total Loss</h3>
        <p>₹ <?php echo number_format($total_loss,2); ?></p>
    </div>
</div>

<div class="card">

<h2>📋 Profit History</h2>

<?php if($result->num_rows > 0){ ?>

<table>
<tr>
<th>Farmer</th>
<th>Crop</th>
<th>Land (Acre)</th>
<th>Total Cost</th>
<th>Income</th>
<th>Profit</th>
<th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
<td><?php echo htmlspecialchars($row['crop_name']); ?></td>
<td><?php echo $row['land_area_acre']; ?></td>
<td>₹ <?php echo number_format($row['total_cost'],2); ?></td>
<td>₹ <?php echo number_format($row['expected_income'],2); ?> /-</td>
<td class="<?php echo ($row['net_profit'] >= 0) ? 'profit' : 'loss'; ?>">
<strong>
₹ <?php echo number_format($row['net_profit'],2); ?>
</strong>
</td>
₹ <?php echo number_format($row['net_profit'],2); ?>
</td>
<td><?php echo date("d-m-Y", strtotime($row['created_at'])); ?></td>
</tr>
<?php } ?>

</table>

<!-- PAGINATION -->
<?php if($total_pages > 1){ ?>
<div class="pagination">

<?php if($page > 1){ ?>
<a class="nav" href="?page=<?php echo $page-1; ?>">← Prev</a>
<?php } ?>

<?php for($i=1; $i <= $total_pages; $i++){ ?>
<a class="<?php echo ($i==$page)?'active':''; ?>" 
   href="?page=<?php echo $i; ?>">
   <?php echo $i; ?>
</a>
<?php } ?>

<?php if($page < $total_pages){ ?>
<a class="nav" href="?page=<?php echo $page+1; ?>">Next →</a>
<?php } ?>

</div>
<?php } ?>

<?php } else { ?>

<div class="no-data">
⚠ No Profit Records Found
</div>

<?php } ?>

</div>
</div>

</body>
</html>