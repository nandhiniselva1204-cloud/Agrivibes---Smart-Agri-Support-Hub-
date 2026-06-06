<?php
$conn = mysqli_connect("localhost","root","","agrivibes_db");
if(!$conn){
    die("DB Connection Failed");
}

$selectedProduct = $_GET['product'] ?? '';

$where = "";
if($selectedProduct != ''){
    $where = "WHERE product_name = '$selectedProduct'";
}

$query = mysqli_query($conn,"
SELECT 
    product_name,

    MAX(CASE WHEN market_name='Oddanchathiram' THEN min_price END) AS odd_min,
    MAX(CASE WHEN market_name='Oddanchathiram' THEN max_price END) AS odd_max,

    MAX(CASE WHEN market_name='Udumalpet' THEN min_price END) AS udu_min,
    MAX(CASE WHEN market_name='Udumalpet' THEN max_price END) AS udu_max,

    MAX(updated_date) AS updated_date

FROM market_prices
$where
GROUP BY product_name
ORDER BY product_name
");

$products = mysqli_query($conn,"
    SELECT DISTINCT product_name 
    FROM market_prices 
    ORDER BY product_name
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Market Comparison | சந்தை ஒப்பீடு</title>

<style>
body{
    font-family:"Segoe UI", Arial;
    background:linear-gradient(120deg,#e8f5e9,#f4f7f6);
    margin:0;
    animation:fadePage 0.8s ease;
}

/* HEADER */
.header{
    display:flex;
    align-items:center;
    gap:15px;
    padding:20px 28px;
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    animation:slideDown 0.8s ease;
}

.header a{
    color:white;
    font-size:24px;
    text-decoration:none;
}

/* CONTAINER */
.container{
    width:88%;
    margin:35px auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
    animation:popUp 0.8s ease;
}

/* FILTER */
.filter{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

select{
    padding:10px 14px;
    border-radius:8px;
    border:1px solid #ccc;
    transition:0.3s;
}

select:hover{
    border-color:#2e7d32;
    box-shadow:0 0 10px rgba(46,125,50,0.3);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#e8f5e9;
    color:#1b5e20;
    padding:16px;
    position:sticky;
    top:0;
}

td{
    padding:16px;
    text-align:center;
    border-bottom:1px solid #eee;
}

/* APPLY ANIMATION ONLY TO DATA ROWS */
tbody tr{
    opacity:0;
    transform:translateX(-40px);
    animation:rowWave 0.6s ease forwards;
}

/* dynamic delay */
tbody tr:nth-child(odd){ animation-delay:0.3s; }
tbody tr:nth-child(even){ animation-delay:0.6s; }

tbody tr:hover{
    background:#f1f8f4;
}

/* PRICE */
.price{
    font-weight:600;
    color:#1b5e20;
    background:#e8f5e9;
    border-radius:8px;
    padding:8px 12px;
    display:inline-block;
    min-width:150px;
    transition:0.3s;
}

.price:hover{
    transform:scale(1.08);
    box-shadow:0 0 15px rgba(46,125,50,0.5);
}

/* HIGHEST */
.highest{
    background:#2e7d32;
    color:white;
    animation:crownGlow 1.5s infinite alternate;
}

.date{
    font-size:13px;
    color:#555;
}

.badge{
    background:#2e7d32;
    color:white;
    padding:4px 12px;
    border-radius:20px;
    font-size:12px;
    display:inline-block;
    margin-bottom:6px;
}

/* ANIMATIONS */
@keyframes fadePage{
    from{opacity:0;}
    to{opacity:1;}
}

@keyframes slideDown{
    from{transform:translateY(-100%);}
    to{transform:translateY(0);}
}

@keyframes popUp{
    from{transform:scale(0.9); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

@keyframes rowWave{
    60%{transform:translateX(10px);}
    100%{opacity:1; transform:translateX(0);}
}

@keyframes crownGlow{
    from{box-shadow:0 0 10px rgba(46,125,50,0.6);}
    to{box-shadow:0 0 25px rgba(46,125,50,0.9);}
}

/* BACKGROUND BLOBS */
body::before, body::after{
    content:'';
    position:fixed;
    width:260px;
    height:260px;
    border-radius:50%;
    background:rgba(46,125,50,0.08);
    z-index:-1;
    animation:floatMove 10s infinite alternate;
}

body::before{ top:-80px; left:-80px; }
body::after{ bottom:-80px; right:-80px; }

@keyframes floatMove{
    from{transform:translate(0,0);}
    to{transform:translate(80px,80px);}
}
</style>
</head>

<body>

<div class="header">
    <a href="dashboard.php">←</a>
    <h2>Market Comparison | சந்தை ஒப்பீடு</h2>
</div>

<div class="container">

<div class="filter">
<form method="get">
    <select name="product" onchange="this.form.submit()">
        <option value="">🌾 All Products | அனைத்து பொருட்கள்</option>
        <?php while($p = mysqli_fetch_assoc($products)){ ?>
            <option value="<?php echo $p['product_name']; ?>"
                <?php if($selectedProduct == $p['product_name']) echo "selected"; ?>>
                <?php echo $p['product_name']; ?>
            </option>
        <?php } ?>
    </select>
</form>
</div>

<table>
<thead>
<tr>
    <th>🌾 Product<br>பொருள்</th>
    <th><span class="badge">Oddanchathiram</span><br>Market Price</th>
    <th><span class="badge">Udumalpet</span><br>Market Price</th>
    <th>🕒 Updated</th>
</tr>
</thead>

<tbody>
<?php while($row = mysqli_fetch_assoc($query)){ 

    $oddMax = $row['odd_max'];
    $uduMax = $row['udu_max'];

    $oddClass = "";
    $uduClass = "";

    if($oddMax !== null && $uduMax !== null){
        if($oddMax > $uduMax){
            $oddClass = "highest";
        }elseif($uduMax > $oddMax){
            $uduClass = "highest";
        }
    }
?>
<tr>
    <td><?php echo $row['product_name']; ?></td>

    <td>
        <span class="price <?php echo $oddClass; ?>">
            ₹ <?php echo $row['odd_min'] ?? '-'; ?> – ₹ <?php echo $row['odd_max'] ?? '-'; ?>
            <?php if($oddClass) echo " 👑 அதிக விலை"; ?>
        </span>
    </td>

    <td>
        <span class="price <?php echo $uduClass; ?>">
            ₹ <?php echo $row['udu_min'] ?? '-'; ?> – ₹ <?php echo $row['udu_max'] ?? '-'; ?>
            <?php if($uduClass) echo " 👑 அதிக விலை"; ?>
        </span>
    </td>

    <td class="date">
        <?php echo date("d M Y", strtotime($row['updated_date'])); ?>
    </td>
</tr>
<?php } ?>
</tbody>

</table>

</div>

</body>
</html>