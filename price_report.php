<?php
$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){ die("DB Error"); }

/* GET FILTER */
$market  = $_GET['market']  ?? '';
$product = $_GET['product'] ?? '';

/* DROPDOWN DATA */
$markets  = $conn->query("SELECT DISTINCT market_name FROM market_prices");
$products = $conn->query("SELECT DISTINCT product_name FROM market_prices");

/* FILTER QUERY */
$where=[];
if($market)  $where[]="market_name='".$conn->real_escape_string($market)."'";
if($product) $where[]="product_name='".$conn->real_escape_string($product)."'";
$whereSql = $where ? "WHERE ".implode(" AND ",$where) : "";

/* MAIN TABLE */
$list = $conn->query("
SELECT market_name, product_name, min_price, max_price, updated_date
FROM market_prices
$whereSql
ORDER BY market_name, product_name
");

/* GRAPH DATA */
$wDates=$wPrices=[];
$mDates=$mPrices=[];

if($market && $product){

$week = $conn->query("
SELECT DATE(price_date) d,
ROUND(AVG((min_price+max_price)/2),2) p
FROM market_price_history
WHERE market_name='$market'
AND product_name='$product'
AND price_date >= CURDATE() - INTERVAL 6 DAY
GROUP BY DATE(price_date)
ORDER BY d
");

while($r=$week->fetch_assoc()){
    $wDates[]=$r['d'];
    $wPrices[]=$r['p'];
}

$month = $conn->query("
SELECT DATE(price_date) d,
ROUND(AVG((min_price+max_price)/2),2) p
FROM market_price_history
WHERE market_name='$market'
AND product_name='$product'
AND price_date >= CURDATE() - INTERVAL 30 DAY
GROUP BY DATE(price_date)
ORDER BY d
");

while($r=$month->fetch_assoc()){
    $mDates[]=$r['d'];
    $mPrices[]=$r['p'];
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📊 Product Price Report</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* 🌈 ANIMATED BACKGROUND */
body{
background:linear-gradient(-45deg,#e8f5e9,#c8e6c9,#ffffff,#e0f2f1);
background-size:400% 400%;
animation:bgMove 15s ease infinite;
min-height:100vh;
}

@keyframes bgMove{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

/* 🔝 HEADER */
.header{
background:rgba(46,125,50,0.85);
backdrop-filter:blur(12px);
color:white;
padding:18px 25px;
display:flex;
align-items:center;
gap:15px;
font-size:22px;
box-shadow:0 10px 30px rgba(0,0,0,.3);
animation:slideDown .7s ease;
}

.header a{
color:white;
text-decoration:none;
font-size:26px;
transition:.3s;
}
.header a:hover{transform:scale(1.2);}

@keyframes slideDown{
from{transform:translateY(-80px);opacity:0}
to{transform:none;opacity:1}
}

/* 📦 CONTAINER */
.container{
padding:25px;
animation:fadeIn 1s ease;
}

@keyframes fadeIn{
from{opacity:0}
to{opacity:1}
}

/* 🧊 GLASS CARD */
.box{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(15px);
padding:22px;
border-radius:20px;
margin-bottom:25px;
box-shadow:0 15px 40px rgba(0,0,0,.2);
transition:.4s;
animation:fadeUp .8s ease;
}

.box:hover{
transform:translateY(-10px) scale(1.02);
box-shadow:0 20px 50px rgba(0,0,0,.3);
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(40px)}
to{opacity:1;transform:none}
}

/* 🎛 FILTER */
.filter{
display:flex;
gap:20px;
flex-wrap:wrap;
align-items:center;
}

select{
padding:12px 18px;
border-radius:12px;
border:none;
background:white;
box-shadow:0 6px 15px rgba(0,0,0,.1);
transition:.3s;
}

select:hover{
transform:scale(1.05);
}

/* 🔘 BUTTON */
button{
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
border:none;
padding:12px 25px;
border-radius:30px;
cursor:pointer;
font-weight:600;
transition:.3s;
position:relative;
overflow:hidden;
}

button:hover{
transform:scale(1.1);
box-shadow:0 10px 25px rgba(0,0,0,.3);
}

/* SHINE EFFECT */
button::after{
content:'';
position:absolute;
top:0;
left:-100%;
width:100%;
height:100%;
background:linear-gradient(120deg,transparent,rgba(255,255,255,.6),transparent);
transition:.6s;
}
button:hover::after{left:100%;}

/* 📊 TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:10px;
border-radius:15px;
overflow:hidden;
}

th{
background:linear-gradient(135deg,#2e7d32,#43a047);
color:white;
padding:14px;
font-size:15px;
}

td{
padding:13px;
text-align:center;
font-size:14px;
}

tr{
background:white;
transition:.3s;
}

tr:hover{
background:#e8f5e9;
transform:scale(1.01);
}

/* 💰 PRICE TAG */
.price{
background:linear-gradient(135deg,#c8e6c9,#e8f5e9);
color:#1b5e20;
padding:8px 14px;
border-radius:20px;
font-weight:600;
display:inline-block;
box-shadow:0 4px 10px rgba(0,0,0,.1);
transition:.3s;
}

.price:hover{
transform:scale(1.1);
}

/* 🔗 VIEW BUTTON */
a{
text-decoration:none;
color:#2e7d32;
font-weight:600;
transition:.3s;
}

a:hover{
color:#1b5e20;
}

/* 📈 CHART */
.chart-wrap{
display:grid;
grid-template-columns:1fr 1fr;
gap:25px;
margin-top:10px;
}

.chart-box{
background:rgba(255,255,255,0.85);
backdrop-filter:blur(12px);
padding:20px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,.2);
transition:.4s;
animation:fadeUp .9s ease;
}

.chart-box:hover{
transform:translateY(-10px) scale(1.03);
}

/* 📱 MOBILE */
@media(max-width:768px){
.chart-wrap{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<!-- 🔥 HERO HEADER -->
<div class="header" style="justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:15px;">
        <a href="admin_dashboard.php">←</a>
        <div>
            <div style="font-size:22px;font-weight:700;">📊 Product Price Report</div>
            <small style="opacity:.8;">Track market trends & analytics</small>
        </div>
    </div>

    <div style="font-size:14px;">
        📅 <?php echo date("d M Y"); ?>
    </div>
</div>

<div class="container">

<!-- 🎛 FILTER CARD -->
<div class="box" style="position:relative;overflow:hidden;">
    
    <div style="font-size:18px;font-weight:600;margin-bottom:10px;color:#2e7d32;">
        🔍 Filter Market Data
    </div>

    <form method="get" class="filter">

        <div>
            <label style="font-size:12px;color:#666;">Market</label><br>
            <select name="market">
                <option value="">All Markets</option>
                <?php while($m=$markets->fetch_assoc()){ ?>
                <option value="<?=$m['market_name']?>" <?=($market==$m['market_name'])?'selected':''?>>
                    <?=$m['market_name']?>
                </option>
                <?php } ?>
            </select>
        </div>

        <div>
            <label style="font-size:12px;color:#666;">Product</label><br>
            <select name="product">
                <option value="">All Products</option>
                <?php while($p=$products->fetch_assoc()){ ?>
                <option value="<?=$p['product_name']?>" <?=($product==$p['product_name'])?'selected':''?>>
                    <?=$p['product_name']?>
                </option>
                <?php } ?>
            </select>
        </div>

        <div style="align-self:flex-end;">
            <button>🚀 Apply</button>
        </div>

    </form>

</div>

<!-- 📋 TABLE SECTION -->
<div class="box">

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <h3 style="color:#2e7d32;">📋 Market Price List</h3>
    <span style="font-size:13px;color:#666;">
        Total Records: <?php echo $list->num_rows; ?>
    </span>
</div>

<table>
<tr>
<th>🏬 Market</th>
<th>🌾 Product</th>
<th>💰 Price</th>
<th>📅 Date</th>
<th>⚡ Action</th>
</tr>

<?php while($r=$list->fetch_assoc()){
$avg=round(($r['min_price']+$r['max_price'])/2);
?>
<tr>
<td><strong><?=$r['market_name']?></strong></td>
<td><?=$r['product_name']?></td>

<td>
<span class="price">
₹ <?=$avg?>
</span>
</td>

<td><?=$r['updated_date']?></td>

<td>
<a class="view-btn" href="?market=<?=$r['market_name']?>&product=<?=$r['product_name']?>">
📈 View
</a>
</td>

</tr>
<?php } ?>

</table>

</div>

<!-- 📊 CHART SECTION -->
<?php if($market && $product){ ?>

<div class="box">

<div style="margin-bottom:15px;">
    <h3 style="color:#1b5e20;">
        📊 Trend Analysis
    </h3>
    <small style="color:#666;">
        <?=$market?> → <?=$product?>
    </small>
</div>

<div class="chart-wrap">

<div class="chart-box">
    <h4 style="color:#2e7d32;margin-bottom:10px;">📅 Weekly Trend</h4>
    <canvas id="weeklyChart"></canvas>
</div>

<div class="chart-box">
    <h4 style="color:#2e7d32;margin-bottom:10px;">📆 Monthly Trend</h4>
    <canvas id="monthlyChart"></canvas>
</div>

</div>

</div>

<script>
const wLabels = <?=json_encode($wDates)?>;
const wData   = <?=json_encode($wPrices)?>;

const mLabels = <?=json_encode($mDates)?>;
const mData   = <?=json_encode($mPrices)?>;

if(wLabels.length){
new Chart(document.getElementById("weeklyChart"),{
type:'line',
data:{
labels:wLabels,
datasets:[{
label:'Weekly Price',
data:wData,
borderWidth:3,
tension:0.4,
fill:true
}]
},
options:{
responsive:true,
animation:{duration:1500}
}
});
}

if(mLabels.length){
new Chart(document.getElementById("monthlyChart"),{
type:'line',
data:{
labels:mLabels,
datasets:[{
label:'Monthly Price',
data:mData,
borderWidth:3,
tension:0.4,
fill:true
}]
},
options:{
responsive:true,
animation:{duration:1500}
}
});
}
</script>

<?php } ?>

</div>

</body>
</html>