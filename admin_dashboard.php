<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","agrivibes_db");
if(!$conn){ die("Database Connection Failed"); }

/* SAFE COUNT FUNCTION */
function getCount($conn,$query){
    $res = @mysqli_query($conn,$query); // avoid crash
    if($res){
        $row = mysqli_fetch_assoc($res);
        return $row['total'] ?? 0;
    }
    return 0;
}

/* FETCH COUNTS */
$marketCount    = getCount($conn,"SELECT COUNT(DISTINCT market_name) AS total FROM market_prices");
$productCount   = getCount($conn,"SELECT COUNT(DISTINCT product_name) AS total FROM market_prices");
$todayCount     = getCount($conn,"SELECT COUNT(*) AS total FROM market_prices WHERE updated_date = CURDATE()");
$feedbackCount  = getCount($conn,"SELECT COUNT(*) AS total FROM farmer_feedback"); // safe now
$equipmentCount = getCount($conn,"SELECT COUNT(*) AS total FROM equipment");
$profitCount    = getCount($conn,"SELECT COUNT(*) AS total FROM profit_calculations");

$monthlyReports = getCount($conn,"
SELECT COUNT(*) AS total FROM profit_calculations 
WHERE MONTH(created_at)=MONTH(CURDATE()) 
AND YEAR(created_at)=YEAR(CURDATE())
");

$serverTime = date("d M Y , h:i A");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | AgriVibes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* GLOBAL TYPOGRAPHY SYSTEM */
body{
    background:linear-gradient(135deg,#e8f5e9,#f1f8e9);
    min-height:100vh;
    line-height:1.6;
    color:#333;
}

/* HEADINGS */
h1{font-size:32px;font-weight:600;}
h2{font-size:24px;font-weight:600;}
h3{font-size:20px;font-weight:500;}
h4{font-size:16px;font-weight:500;}
small{font-size:13px;color:#666;}

/* FLOATING BG */
body::before, body::after{
    content:'';
    position:fixed;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(46,125,50,0.08);
    z-index:0;
    animation:floatMove 10s infinite alternate;
}
body::before{ top:-80px; left:-80px; }
body::after{ bottom:-80px; right:-80px; }

@keyframes floatMove{
    from{ transform:translate(0,0); }
    to{ transform:translate(60px,60px); }
}

/* HEADER */
.topbar{
    height:70px;
    background:linear-gradient(135deg,#1b5e20,#2e7d32);
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
    box-shadow:0 6px 20px rgba(0,0,0,.2);
}

.topbar h2{
    font-size:20px;
    font-weight:600;
}

.topbar small{
    display:block;
    font-size:13px;
    opacity:0.9;
}

.topbar div:last-child{
    display:flex;
    align-items:center;
    gap:12px;
}

/* TIME */
.topbar span{
    background:rgba(255,255,255,0.15);
    padding:5px 12px;
    border-radius:20px;
    font-size:13px;
}

/* LOGOUT */
.topbar a{
    background:white;
    color:#2e7d32;
    padding:7px 16px;
    border-radius:20px;
    text-decoration:none;
    font-size:13px;
    font-weight:500;
}
.topbar a:hover{
    background:#1b5e20;
    color:white;
}

/* LAYOUT */
.layout{ display:flex; }

/* SIDEBAR */
.sidebar{
    width:240px;
    background:white;
    padding:20px;
    box-shadow:3px 0 15px rgba(0,0,0,.08);
}

/* PROFILE */
.profile{
    text-align:center;
    padding:18px;
    background:#f5faf5;
    border-radius:12px;
    margin-bottom:20px;
}

.profile h3{
    font-size:16px;
    font-weight:500;
    margin-bottom:4px;
}

/* MENU */
.menu a{
    display:block;
    padding:10px 12px;
    margin-bottom:10px;
    border-radius:10px;
    text-decoration:none;
    color:#1b5e20;
    font-size:14px;
    font-weight:500;
    transition:.2s;
}

.menu a:hover,
.menu a.active{
    background:#2e7d32;
    color:white;
}

/* CONTENT */
.content{
    flex:1;
    padding:25px;
}

/* TITLE */
.welcome{
    font-size:24px;
    font-weight:600;
    color:#1b5e20;
    margin-bottom:20px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:18px;
}

.card{
    background:white;
    padding:20px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

/* ICON */
.card .icon{
    font-size:26px;
    margin-bottom:8px;
}

/* TITLE */
.card h4{
    font-size:15px;
    font-weight:500;
    color:#444;
}

/* VALUE */
.card .value{
    font-size:26px;
    font-weight:600;
    color:#2e7d32;
    margin-top:5px;
}

/* STATUS */
.status-strip{
    margin-top:20px;
    background:white;
    padding:12px 20px;
    border-radius:14px;
    display:flex;
    justify-content:space-between;
    font-size:14px;
    box-shadow:0 6px 15px rgba(0,0,0,0.08);
}

/* SECTION */
.section{
    margin-top:30px;
}

.section h3{
    font-size:18px;
    margin-bottom:12px;
}

/* TOOLS GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:18px;
}

/* TOOL BOX */
.box{
    background:white;
    padding:18px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.box:hover{
    transform:translateY(-5px);
}

/* TOOL TITLE */
.box h4{
    font-size:15px;
    font-weight:500;
    color:#2e7d32;
}

/* BUTTON */
.box a{
    display:inline-block;
    margin-top:10px;
    background:#2e7d32;
    color:white;
    padding:7px 16px;
    border-radius:20px;
    font-size:13px;
    text-decoration:none;
}

.box a:hover{
    background:#1b5e20;
}

/* MOBILE */
@media(max-width:900px){
    .layout{flex-direction:column;}
    .sidebar{width:100%;}
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <div>
        <h2>🌾 AgriVibes Admin</h2>
    </div>

   <div style="display:flex; align-items:center; gap:15px;">
    <a href="admin_logout.php">Logout</a>
</div>
</div>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="profile">
        <h3>👤 <?php echo htmlspecialchars($_SESSION['admin']); ?></h3>
        <small>Administrator</small>
    </div>

    <div class="menu">
        <a href="#" class="active">🏠 Dashboard</a>
        <a href="add_market_price.php">➕ Add/Update Products</a>
        <a href="price_report.php">📊 View Reports</a>
        <a href="manage_farmers.php">👨‍🌾 Mangae Farmers</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="content">

<!-- TITLE -->
<div class="welcome">
📊 Dashboard Overview
</div>

<!-- STATS CARDS -->
<div class="cards">

<div class="card">
    <div class="icon">🏪</div>
    <h4>Total Markets</h4>
    <div class="value"><?php echo $marketCount; ?></div>
</div>

<div class="card">
    <div class="icon">🥕</div>
    <h4>Total Products</h4>
    <div class="value"><?php echo $productCount; ?></div>
</div>

<div class="card">
    <div class="icon">⏱</div>
    <h4>Today Updates</h4>
    <div class="value"><?php echo $todayCount; ?></div>
</div>

<div class="card">
    <div class="icon">📄</div>
    <h4>Monthly Reports</h4>
    <div class="value"><?php echo $monthlyReports; ?></div>
</div>

<div class="card">
    <div class="icon">💰</div>
    <h4>Profit Records</h4>
    <div class="value"><?php echo $profitCount; ?></div>
</div>

<div class="card">
    <div class="icon">⭐</div>
    <h4>User Feedback</h4>
    <div class="value"><?php echo $feedbackCount; ?></div>
</div>

<div class="card">
    <div class="icon">🚜</div>
    <h4>Equipment</h4>
    <div class="value"><?php echo $equipmentCount; ?></div>
</div>

</div>

<!-- STATUS BAR -->
<div class="status-strip">
    <div>🟢 System Running</div>
    <div>🗄 Database Connected</div>
    <div>🔄 Sync: Today</div>
</div>
<!-- SMART TOOLS -->
<div class="section">
<h3>🤖 Smart Farming Tools</h3>

<div class="grid">

<div class="box">
<h4>🌱 Crop Recommendation</h4>
<a href="admin_crop_rules.php">Manage</a>
</div>

<div class="box">
<h4>🏛 Government Schemes</h4>
<a href="admin_schemes.php">Manage</a>
</div>

<div class="box">
<h4>💰 Profit Analysis</h4>
<a href="admin_profit_report.php">View</a>
</div>

<div class="box">
<h4>🚜 Equipment Rental</h4>
<a href="admin_manage_equipment.php">View</a>
</div>

<div class="box">
<h4>⭐ Feedback System</h4>
<a href="admin_feedback.php">Open</a>
</div>

</div>
</div>
</div>
</div>

</body>
</html>