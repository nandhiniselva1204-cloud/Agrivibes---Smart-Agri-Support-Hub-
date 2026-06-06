<?php
$conn = new mysqli("localhost", "root", "", "agrivibes_db");
if ($conn->connect_error) {
    die("Connection failed");
}

$product = "Tomato";

/* ---------- WEEKLY DATA (LAST 7 DAYS ONLY) ---------- */
$weekQuery = "
SELECT 
    DATE(price_date) AS price_date,
    ROUND(AVG((min_price + max_price)/2), 2) AS avg_price
FROM market_price_history
WHERE product_name = '$product'
AND price_date BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
GROUP BY DATE(price_date)
ORDER BY price_date ASC
";


$weekResult = $conn->query($weekQuery);

$weekDates = [];
$weekPrices = [];

while ($row = $weekResult->fetch_assoc()) {
    $weekDates[]  = $row['price_date'];
    $weekPrices[] = $row['avg_price'];
}

/* ---------- MONTHLY DATA (CURRENT MONTH EXCEPT LAST 7 DAYS) ---------- */
$monthQuery = "
SELECT 
    DATE(price_date) AS price_date,
    ROUND(AVG((min_price + max_price)/2), 2) AS avg_price
FROM market_price_history
WHERE product_name = '$product'
AND MONTH(price_date) = MONTH(CURDATE())
AND YEAR(price_date) = YEAR(CURDATE())
AND price_date < CURDATE() - INTERVAL 6 DAY
GROUP BY DATE(price_date)
ORDER BY price_date
";

$monthResult = $conn->query($monthQuery);

$monthDates = [];
$monthPrices = [];

while ($row = $monthResult->fetch_assoc()) {
    $monthDates[]  = $row['price_date'];
    $monthPrices[] = $row['avg_price'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tomato Price Graph</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    font-family: Arial;
    background:#eef8ef;
    padding:30px;
}
h2{
    color:#2e7d32;
    text-align:center;
}
canvas{
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    margin-bottom:40px;
}

/* 🔙 Back button style */
.back-btn{
    display:inline-block;
    padding:10px 18px;
    background:#2e7d32;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:20px;
}
.back-btn:hover{
    background:#1b5e20;
}
/* ===== PAGE FADE ===== */
body{
    animation:fadePage 1s ease-in-out;
}
@keyframes fadePage{
    from{opacity:0;}
    to{opacity:1;}
}

/* ===== TITLE ANIMATION ===== */
h2{
    animation:slideDown 0.8s ease;
}
@keyframes slideDown{
    from{transform:translateY(-20px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

/* ===== CANVAS FLOAT ===== */
canvas{
    transition:0.4s;
    animation:fadeUp 1s ease;
}

@keyframes fadeUp{
    from{transform:translateY(40px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

canvas:hover{
    transform:scale(1.02);
    box-shadow:0 12px 30px rgba(0,0,0,0.25);
}

/* ===== BACK BUTTON ANIMATION ===== */
.back-btn{
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.back-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

/* ripple effect */
.back-btn::after{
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

.back-btn:active::after{
    width:200px;
    height:200px;
}

/* ===== FLOATING BACKGROUND ===== */
body::before, body::after{
    content:'';
    position:fixed;
    width:220px;
    height:220px;
    border-radius:50%;
    background:rgba(46,125,50,0.1);
    z-index:-1;
    animation:floatMove 10s infinite alternate;
}

body::before{
    top:-60px;
    left:-60px;
}
body::after{
    bottom:-60px;
    right:-60px;
    animation-delay:4s;
}

@keyframes floatMove{
    from{transform:translate(0,0);}
    to{transform:translate(70px,70px);}
}
options:{
    responsive:true,
    animation:{
        duration:2000,
        easing:'easeOutQuart'
    },
    scales:{
        y:{
            beginAtZero:true
        }
    }
}
options:{
    responsive:true,
    animation:{
        duration:2000,
        easing:'easeOutQuart'
    },
    scales:{
        y:{
            beginAtZero:true
        }
    }
}
</style>
</head>

<body>

<!-- 🔙 BACK BUTTON -->
<a href="dashboard.php" class="back-btn">⬅ Back</a>

<h2>🍅 Weekly Price Graph (Last 7 Days)</h2>
<canvas id="weekChart"></canvas>

<h2>🍅 Monthly Price Graph (Current Month)</h2>
<canvas id="monthChart"></canvas>

<script>
/* WEEKLY GRAPH – GREEN */
new Chart(document.getElementById('weekChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($weekDates); ?>,
        datasets: [{
            label: 'Weekly Avg Price (₹/kg)',
            data: <?php echo json_encode($weekPrices); ?>,
            borderColor: '#2e7d32',
            backgroundColor: 'rgba(46,125,50,0.2)',
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    }
});

/* MONTHLY GRAPH – ORANGE */
new Chart(document.getElementById('monthChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($monthDates); ?>,
        datasets: [{
            label: 'Monthly Avg Price (₹/kg)',
            data: <?php echo json_encode($monthPrices); ?>,
            borderColor: '#ef6c00',
            backgroundColor: 'rgba(239,108,0,0.25)',
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    }
});
</script>

</body>
</html>
