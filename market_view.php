<?php
session_start();
include "db.php";

if (!isset($_GET['market']) || empty($_GET['market'])) {
    die("சந்தை தேர்வு செய்யப்படவில்லை | Market not selected");
}

$market = mysqli_real_escape_string($conn, $_GET['market']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title><?php echo htmlspecialchars($market); ?> சந்தை விலை | Market Prices</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

*{ box-sizing:border-box; }

body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#f1f8e9);
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:18px 25px;
    font-size:22px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:15px;
    box-shadow:0 6px 18px rgba(0,0,0,0.25);
}

.header .back-link{
    color:white;
    text-decoration:none;
    font-size:26px;
    line-height:1;
}

/* PAGE */
.page{ padding:30px; }

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));
    gap:30px;
}

.card{
    background:white;
    border-radius:22px;
    padding:18px;
    text-align:center;
    position:relative;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
}

.card::after{
    content:'';
    position:absolute;
    inset:0;
    pointer-events:none;
}

.card img{
    width:100%;
    height:150px;
    object-fit:contain;
}

.card h3{
    color:#1b5e20;
    margin:10px 0;
}

.price{
    color:#2e7d32;
    font-weight:600;
    margin:6px 0;
}

.card a{
    display:inline-block;
    margin-top:10px;
    color:#1b5e20;
    font-weight:600;
    text-decoration:none;
}
/* ===== PAGE FADE ===== */
body{
    animation:fadePage 1s ease-in-out;
}
@keyframes fadePage{
    from{opacity:0;}
    to{opacity:1;}
}

/* ===== HEADER SLIDE ===== */
.header{
    animation:slideDown 0.7s ease;
}
@keyframes slideDown{
    from{transform:translateY(-100%);}
    to{transform:translateY(0);}
}

/* ===== CARD APPEAR (STAGGER) ===== */
.card{
    opacity:0;
    transform:translateY(40px) scale(0.95);
    animation:cardFade 0.8s ease forwards;
}

/* stagger effect */
.card:nth-child(1){ animation-delay:0.2s; }
.card:nth-child(2){ animation-delay:0.4s; }
.card:nth-child(3){ animation-delay:0.6s; }
.card:nth-child(4){ animation-delay:0.8s; }
.card:nth-child(5){ animation-delay:1s; }
.card:nth-child(6){ animation-delay:1.2s; }

@keyframes cardFade{
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

/* ===== CARD HOVER EFFECT ===== */
.card{
    transition:0.4s;
}
.card:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow:0 20px 45px rgba(0,0,0,0.25);
}

/* ===== IMAGE ZOOM ===== */
.card img{
    transition:0.4s;
}
.card:hover img{
    transform:scale(1.1);
}

/* ===== PRICE GLOW ===== */
.price{
    transition:0.3s;
}
.card:hover .price{
    text-shadow:0 0 10px rgba(46,125,50,0.5);
}

/* ===== BUTTON RIPPLE ===== */
.card a{
    position:relative;
    overflow:hidden;
}

.card a::after{
    content:'';
    position:absolute;
    width:0;
    height:0;
    background:rgba(46,125,50,0.3);
    border-radius:50%;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    transition:0.5s;
}

.card a:active::after{
    width:200px;
    height:200px;
}

/* ===== FLOATING BACKGROUND ===== */
body::before, body::after{
    content:'';
    position:fixed;
    width:250px;
    height:250px;
    border-radius:50%;
    background:rgba(46,125,50,0.08);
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
    to{transform:translate(60px,60px);}
}
</style>
</head>

<body>

<div class="header">
    <a href="market_prices.php?market=<?php echo urlencode($market); ?>" class="back-link">
        ⬅
    </a>

    <span>
        <?php echo htmlspecialchars($market); ?> சந்தை விலை  
        <small style="font-weight:400;">| Market Prices</small>
    </span>
</div>

<div class="page">
<div class="grid">

<?php
$sql = "SELECT * FROM market_prices 
        WHERE market_name='$market'
        ORDER BY product_name";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){
    $img = (!empty($row['product_image']) && file_exists("uploads/products/".$row['product_image']))
        ? "uploads/products/".$row['product_image']
        : "uploads/products/default.png";
?>
<div class="card">
    <img src="<?php echo $img; ?>" alt="Product Image">

    <h3>
        <?php echo htmlspecialchars($row['product_name']); ?>
    </h3>

    <div class="price">
        குறைந்த விலை ₹<?php echo $row['min_price']; ?> – 
        அதிக விலை ₹<?php echo $row['max_price']; ?>/கிலோ  
        <br>
        <small>(Min – Max Price / kg)</small>
    </div>

    <a href="product_price_graph.php?market=<?php echo urlencode($market); ?>&product=<?php echo urlencode($row['product_name']); ?>">
        📈 விலை வரைபடம் காண | View Price Graph
    </a>
</div>
<?php } ?>

</div>
</div>

</body>
</html>