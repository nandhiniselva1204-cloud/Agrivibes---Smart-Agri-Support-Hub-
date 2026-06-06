<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['farmer_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "agrivibes_db");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

function getCount($conn, $query) {
    $result = $conn->query($query);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'] ?? 0;
    }
    return 0;
}

$marketCount    = getCount($conn, "SELECT COUNT(DISTINCT market_name) AS total FROM market_prices");
$productCount   = getCount($conn, "SELECT COUNT(DISTINCT product_name) AS total FROM market_prices");
$todayCount     = getCount($conn, "SELECT COUNT(*) AS total FROM market_prices WHERE DATE(updated_date)=CURDATE()");
$monthlyReport  = getCount($conn, "SELECT COUNT(DISTINCT DATE_FORMAT(updated_date,'%Y-%m')) AS total FROM market_prices");
$equipmentCount = getCount($conn, "SELECT COUNT(*) AS total FROM equipment");

$farmerName = $_SESSION['farmer'] ?? "Farmer";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AgriVibes | Farmer Dashboard - விவசாயி கட்டுப்பாட்டு பலகம்</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#e8f5e9,#f1f8e9);
    min-height:100vh;
    animation:fadeIn 1s ease-in-out;
}

/* FADE PAGE */
@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

/* HEADER */
.header{
    height:75px;
    background:linear-gradient(135deg,#1b5e20,#2e7d32);
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 40px;
    box-shadow:0 8px 25px rgba(0,0,0,.25);
}

.header h2{
    font-size:22px;
}

.header .user{
    display:flex;
    align-items:center;
    gap:15px;
}

.header a{
    background:rgba(255,255,255,0.2);
    padding:8px 18px;
    border-radius:25px;
    text-decoration:none;
    color:white;
    transition:0.3s;
}

.header a:hover{
    background:white;
    color:#2e7d32;
}

/* LAYOUT */
.main{
    display:flex;
}

/* SIDEBAR */
.nav{
    width:250px;
    background:white;
    padding:25px;
    box-shadow:4px 0 18px rgba(0,0,0,.08);
}

.nav h3{
    text-align:center;
    color:#2e7d32;
    margin-bottom:20px;
}

.nav a{
    display:block;
    padding:12px 15px;
    margin-bottom:12px;
    border-radius:12px;
    text-decoration:none;
    color:#1b5e20;
    font-weight:600;
    transition:.3s;
}

.nav a:hover{
    background:#2e7d32;
    color:white;
    transform:translateX(5px);
}

/* DASHBOARD AREA */
.dashboard{
    flex:1;
    padding:30px;
}

/* TITLE SECTION */
.page-title{
    font-size:30px;
    font-weight:bold;
    color:#1b5e20;
    margin-bottom:10px;
    animation:slideDown 0.8s ease-in-out;
}

.page-subtitle{
    color:#555;
    margin-bottom:30px;
    animation:slideDown 1s ease-in-out;
}

@keyframes slideDown{
    from{transform:translateY(-20px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    margin-bottom:35px;
}

.stat{
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 12px 28px rgba(0,0,0,.1);
    transition:.4s;
    animation:fadeUp 1s ease forwards;
}

.stat:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 35px rgba(0,0,0,.2);
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.stat span{
    font-size:30px;
    display:block;
    margin-bottom:10px;
}

.stat h2{
    color:#2e7d32;
    margin-bottom:5px;
}

/* TOOLS */
.tools h3{
    margin-bottom:18px;
    color:#1b5e20;
}

.tool-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:22px;
}

.tool{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
    text-align:center;
    transition:.4s;
}

.tool:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 35px rgba(0,0,0,.2);
}

.tool h4{
    color:#2e7d32;
    margin-bottom:10px;
}

.tool p{
    font-size:14px;
    color:#555;
}

.tool a{
    display:inline-block;
    margin-top:12px;
    background:#2e7d32;
    color:white;
    padding:8px 20px;
    border-radius:25px;
    text-decoration:none;
    transition:0.3s;
}

.tool a:hover{
    background:#1b5e20;
}

@media(max-width:900px){
    .main{flex-direction:column;}
    .nav{width:100%;}
}
/* ===== FLOATING BACKGROUND ===== */
body::before, body::after{
    content:'';
    position:fixed;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(46,125,50,0.1);
    z-index:0;
    animation:floatMove 10s infinite alternate;
}

body::before{
    top:-80px;
    left:-80px;
}

body::after{
    bottom:-80px;
    right:-80px;
    animation-delay:4s;
}

@keyframes floatMove{
    from{ transform:translate(0,0); }
    to{ transform:translate(80px,80px); }
}

/* ===== HEADER SLIDE ===== */
.header{
    animation:slideTop 0.8s ease;
}

@keyframes slideTop{
    from{ transform:translateY(-100%); }
    to{ transform:translateY(0); }
}

/* ===== SIDEBAR SLIDE ===== */
.nav{
    animation:slideLeft 1s ease;
}

@keyframes slideLeft{
    from{ transform:translateX(-100%); opacity:0; }
    to{ transform:translateX(0); opacity:1; }
}

/* ===== STAGGER ANIMATION FOR STATS ===== */
.stat{
    opacity:0;
    transform:translateY(30px);
    animation:fadeUp 0.8s ease forwards;
}

.stat:nth-child(1){ animation-delay:0.2s; }
.stat:nth-child(2){ animation-delay:0.4s; }
.stat:nth-child(3){ animation-delay:0.6s; }
.stat:nth-child(4){ animation-delay:0.8s; }
.stat:nth-child(5){ animation-delay:1s; }

/* ===== TOOL CARDS STAGGER ===== */
.tool{
    opacity:0;
    transform:translateY(40px);
    animation:fadeUp 0.8s ease forwards;
}

.tool:nth-child(1){ animation-delay:0.3s; }
.tool:nth-child(2){ animation-delay:0.5s; }
.tool:nth-child(3){ animation-delay:0.7s; }
.tool:nth-child(4){ animation-delay:0.9s; }
.tool:nth-child(5){ animation-delay:1.1s; }

/* ===== HOVER GLOW EFFECT ===== */
.stat:hover, .tool:hover{
    box-shadow:0 20px 40px rgba(46,125,50,0.25);
}

/* ===== BUTTON PULSE ===== */
.tool a{
    position:relative;
    overflow:hidden;
}

.tool a::after{
    content:'';
    position:absolute;
    width:0;
    height:0;
    background:rgba(255,255,255,0.4);
    border-radius:50%;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    transition:0.5s;
}

.tool a:active::after{
    width:200px;
    height:200px;
}

/* ===== TITLE GLOW ===== */
.page-title{
    text-shadow:0 0 10px rgba(46,125,50,0.4);
}
</style>
</head>
<body>

<div class="header">
    <h2>🌾 AgriVibes</h2>
    <div class="user">
        👨‍🌾 <?php echo htmlspecialchars($farmerName); ?>
    </div>
</div>

<div class="main">

<div class="nav">
    <h3>Farmer Panel (விவசாயி பகுதி)</h3>
    <a href="market_prices.php">🏪 Market Prices (சந்தை விலை)</a>
    <a href="market_comparison.php">📈 Comparison (ஒப்பீடு)</a>
    <a href="profile.php">👤 Profile (சுயவிவரம்)</a>
    <a href="settings.php">⚙️ Settings (அமைப்புகள்)</a>
</div>

<div class="dashboard">

    <div class="page-title">
        📊 Farmer Dashboard (விவசாயி கட்டுப்பாட்டு பலகம்)
    </div>

    <div class="page-subtitle">
        Welcome, <?php echo htmlspecialchars($farmerName); ?> 👋 <br>
        நல்வரவு! உங்கள் விவசாய வளர்ச்சி இங்கே ஆரம்பமாகிறது 🌱
    </div>

<div class="stats">
    <div class="stat">
        <span>🏪</span>
        <h2><?php echo $marketCount; ?></h2>
        Markets (சந்தைகள்)
    </div>
    <div class="stat">
        <span>🌾</span>
        <h2><?php echo $productCount; ?></h2>
        Products (பொருட்கள்)
    </div>
    <div class="stat">
        <span>⏱️</span>
        <h2><?php echo $todayCount; ?></h2>
        Updated Today (இன்றைய புதுப்பிப்பு)
    </div>
    <div class="stat">
        <span>📅</span>
        <h2><?php echo $monthlyReport; ?></h2>
        Monthly Reports (மாத அறிக்கை)
    </div>
    <div class="stat">
        <span>🚜</span>
        <h2><?php echo $equipmentCount; ?></h2>
        Equipment (உபகரணங்கள்)
    </div>
</div>

<div class="tools">
<h3>🌱 Smart Farming Tools (சிறந்த விவசாய கருவிகள்)</h3>

<div class="tool-grid">

<div class="tool">
<h4>🌾 Crop Recommendation</h4>
<p>Best crop suggestions based on soil & season (மண் மற்றும் பருவத்திற்கான சிறந்த பயிர்)</p>
<a href="crop_recommend.php">Open</a>
</div>

<div class="tool">
<h4>🏛️ Government Schemes</h4>
<p>Subsidies & farmer benefits (அரசு நலத்திட்டங்கள்)</p>
<a href="farmer_schemes.php">View</a>
</div>

<div class="tool">
<h4>💰 Profit Calculator</h4>
<p>Calculate expected cost & profit (லாப கணக்கீடு)</p>
<a href="farmer_profit_calculator.php">Calculate</a>
</div>

<div class="tool">
<h4>🚜 Equipment Rental</h4>
<p>Rent tractors & tools (வாடகை உபகரணங்கள்)</p>
<a href="farmer_equipment.php">View</a>
</div>

<div class="tool">
<h4>⭐ Feedback</h4>
<p>Share your experience (உங்கள் கருத்து)</p>
<a href="farmer_feedback.php">Give Feedback</a>
</div>

        </div>
    </div>

</div>
</div>

</body>
</html>