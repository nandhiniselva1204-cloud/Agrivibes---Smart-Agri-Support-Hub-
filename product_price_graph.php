<?php
include "db.php";

$market  = $_GET['market']  ?? '';
$product = $_GET['product'] ?? '';
$type    = $_GET['type']    ?? 'week';

$market  = mysqli_real_escape_string($conn, $market);
$product = mysqli_real_escape_string($conn, $product);

$labels = [];
$prices = [];

/* WEEKLY - LAST 7 DAYS */
if ($type === "week") {

    $sql = "
    SELECT DATE(price_date) AS price_date,
           ROUND(AVG((min_price + max_price)/2),2) AS avg_price
    FROM market_price_history
    WHERE market_name='$market'
      AND LOWER(product_name)=LOWER('$product')
      AND price_date BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
    GROUP BY DATE(price_date)
    ORDER BY price_date ASC
    ";

} else {

    /* MONTHLY - LAST 30 DAYS */
    $sql = "
    SELECT DATE(price_date) AS price_date,
           ROUND(AVG((min_price + max_price)/2),2) AS avg_price
    FROM market_price_history
    WHERE market_name='$market'
      AND LOWER(product_name)=LOWER('$product')
      AND price_date >= CURDATE() - INTERVAL 30 DAY
    GROUP BY DATE(price_date)
    ORDER BY price_date ASC
    ";
}

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['price_date'];
    $prices[] = $row['avg_price'];
}

/* COLORS */
$lineColor = ($type === "week") ? "#2e7d32" : "#1e88e5";
$bgColor   = ($type === "week") ? "rgba(46,125,50,0.25)" : "rgba(30,136,229,0.25)";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title><?php echo ucfirst($product); ?> விலை வரைபடம் | Price Graph</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{ box-sizing:border-box; }

body{
    margin:0;
    font-family:'Segoe UI', Arial, sans-serif;
    background:linear-gradient(-45deg,#e8f5e9,#f1f8e9,#e0f2f1,#f9fff9);
    background-size:400% 400%;
    animation:bgMove 12s ease infinite;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* HEADER */
.header{
    background:rgba(46,125,50,0.9);
    backdrop-filter:blur(10px);
    color:white;
    padding:20px 30px;
    font-size:22px;
    font-weight:600;
    letter-spacing:.5px;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);

    animation:slideDown .6s ease;
}

@keyframes slideDown{
    from{transform:translateY(-60px);opacity:0}
    to{transform:translateY(0);opacity:1}
}

/* CARD */
.box{
    max-width:950px;
    margin:40px auto;
    background:rgba(255,255,255,0.8);
    backdrop-filter:blur(15px);
    padding:30px;
    border-radius:22px;
    box-shadow:0 20px 50px rgba(0,0,0,0.2);

    animation:fadeUp .8s ease;
    transition:.4s;
}

.box:hover{
    transform:translateY(-8px) scale(1.01);
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(50px)}
    to{opacity:1;transform:none}
}

/* BUTTONS */
.btns{
    text-align:center;
    margin-bottom:25px;
}

.btns a{
    padding:12px 24px;
    text-decoration:none;
    border-radius:30px;
    margin:0 6px;
    font-weight:600;
    color:white;
    display:inline-block;
    transition:.3s;
    position:relative;
    overflow:hidden;
}

/* BUTTON COLORS */
.week{ background:linear-gradient(135deg,#2e7d32,#66bb6a); }
.month{ background:linear-gradient(135deg,#1e88e5,#42a5f5); }

/* HOVER EFFECT */
.btns a:hover{
    transform:translateY(-3px) scale(1.05);
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

/* SHINE EFFECT */
.btns a::before{
    content:"";
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,0.6),transparent);
    transition:.5s;
}
.btns a:hover::before{
    left:100%;
}

/* ACTIVE BUTTON */
.active{
    box-shadow:0 0 0 3px rgba(0,0,0,0.2);
    transform:scale(1.05);
}

/* CHART */
canvas{
    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0}
    to{opacity:1}
}

/* EMPTY DATA */
.nodata{
    text-align:center;
    color:#777;
    font-size:18px;
    padding:40px 0;
    animation:fadeIn 1s ease;
}

/* BACK BUTTON */
.back-center{
    text-align:center;
    margin:30px 0 50px;
}

.back-center a{
    background:linear-gradient(135deg,#2e7d32,#66bb6a);
    color:white;
    padding:12px 28px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
    display:inline-block;
}

.back-center a:hover{
    transform:scale(1.08);
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

/* MOBILE */
@media(max-width:768px){
    .box{margin:20px}
    .btns a{margin:5px}
}
</style>
</head>

<body>

<div class="header">
📈 <?php echo ucfirst(htmlspecialchars($product)); ?> – <?php echo htmlspecialchars($market); ?>  
<span style="font-weight:400;font-size:16px;">
(விலை வரைபடம் | Price Graph)
</span>
</div>

<div class="box">

<div class="btns">
<a class="week <?php if($type=='week') echo 'active'; ?>"
   href="?market=<?php echo urlencode($market); ?>&product=<?php echo urlencode($product); ?>&type=week">
   வாராந்திரம் | Weekly
</a>

<a class="month <?php if($type=='month') echo 'active'; ?>"
   href="?market=<?php echo urlencode($market); ?>&product=<?php echo urlencode($product); ?>&type=month">
   மாதாந்திரம் | Monthly
</a>
</div>

<?php if(empty($labels)): ?>
    <div class="nodata">
        📭 விலை தரவு இல்லை | No price data available
    </div>
<?php else: ?>
    <canvas id="priceChart" height="120"></canvas>
<?php endif; ?>

</div>

<div class="back-center">
   <a href="market_view.php?market=<?php echo urlencode($market); ?>">
    ⬅ திரும்ப செல்ல | Back
   </a>
</div>

<?php if(!empty($labels)): ?>
<script>
const ctx = document.getElementById('priceChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'சராசரி விலை (₹/கிலோ) | Average Price (₹/kg)',
            data: <?php echo json_encode($prices); ?>,
            borderColor: "<?php echo $lineColor; ?>",
            backgroundColor: "<?php echo $bgColor; ?>",
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 5,
            pointBackgroundColor: "#fff"
        }]
    },
    options: {
        responsive: true,
        plugins:{
            legend:{ display:true }
        },
        scales: {
            y: {
                beginAtZero: false,
                grid:{ color:"rgba(0,0,0,0.05)" }
            },
            x:{
                grid:{ display:false }
            }
        }
    }
});
</script>
<?php endif; ?>

</body>
</html>