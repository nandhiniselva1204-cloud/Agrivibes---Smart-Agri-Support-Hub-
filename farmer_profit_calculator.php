<?php
session_start();

/* DATABASE CONNECTION */
$conn = new mysqli("localhost","root","","agrivibes_db");

if($conn->connect_error){
    die("Database Connection Failed: ".$conn->connect_error);
}

/* SESSION CHECK */
if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$farmer = $_SESSION['farmer'];
$message = "";

/* DEFAULT VALUES */
$total_cost = $total_production = $adjusted_production = $expected_income = $net_profit = 0;

/* CALCULATION */
if(isset($_POST['calculate'])){

    $crop   = trim($_POST['crop_name']);
    $season = $_POST['season'];

    $land   = floatval($_POST['land_area_acre']);
    $seed   = floatval($_POST['seed_cost']);
    $fert   = floatval($_POST['fertilizer_cost']);
    $labor  = floatval($_POST['labor_cost']);
    $other  = floatval($_POST['other_cost']);

    $yield  = floatval($_POST['yield_per_acre']);
    $price  = floatval($_POST['price_per_kg']);
    $risk   = floatval($_POST['risk_percentage']);

    if(empty($crop) || $land <= 0){
        $message = "<div class='error'>⚠ Crop name and land area required | பயிர் பெயர் மற்றும் நில அளவு அவசியம்</div>";
    }
    else{

        /* TOTAL COST PER ACRE */
        $cost_per_acre = $seed + $fert + $labor + $other;

        /* TOTAL COST */
        $total_cost = $cost_per_acre * $land;

        /* TOTAL PRODUCTION */
        $total_production = $yield * $land;

        /* RISK ADJUSTED PRODUCTION */
        $adjusted_production = $total_production - ($total_production * $risk / 100);

        /* EXPECTED INCOME */
        $expected_income = $adjusted_production * $price;

        /* NET PROFIT */
        $net_profit = $expected_income - $total_cost;

        $stmt = $conn->prepare("INSERT INTO profit_calculations
        (farmer_name,crop_name,season,land_area_acre,
        seed_cost,fertilizer_cost,labor_cost,other_cost,
        yield_per_acre,price_per_kg,risk_percentage,
        total_cost,expected_income,net_profit)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

        $stmt->bind_param("ssdddddddddddd",
            $farmer,$crop,$season,$land,
            $seed,$fert,$labor,$other,
            $yield,$price,$risk,
            $total_cost,$expected_income,$net_profit
        );

        if($stmt->execute()){
            $message = "<div class='success'>✅ Profit calculated and saved successfully</div>";
        }else{
            $message = "<div class='error'>❌ Failed to save data</div>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Farmer Profit Calculator | விவசாய லாப கணிப்பான்</title>

<style>

body{
margin:0;
font-family:'Segoe UI',sans-serif;
background:linear-gradient(135deg,#c8e6c9,#e8f5e9,#ffffff);
overflow-x:hidden;
}

/* ANIMATED BACKGROUND */
body::before{
content:"";
position:fixed;
width:200%;
height:200%;
background:radial-gradient(circle,#a5d6a7 10%,transparent 10%);
background-size:60px 60px;
animation:bgMove 25s linear infinite;
z-index:-1;
opacity:0.3;
}

@keyframes bgMove{
0%{transform:translate(0,0);}
100%{transform:translate(-250px,-250px);}
}

/* HEADER */
.header{
background:linear-gradient(90deg,#1b5e20,#2e7d32);
color:white;
padding:18px 30px;
display:flex;
align-items:center;
font-size:20px;
font-weight:bold;
animation:slideDown 0.7s ease;
}

.header a{
color:white;
text-decoration:none;
font-size:22px;
margin-right:15px;
transition:0.3s;
}

.header a:hover{
transform:translateX(-5px);
}

/* MAIN */
.main{
display:flex;
justify-content:center;
padding:40px 20px;
}

/* CARD */
.card{
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
padding:30px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,0.2);
width:100%;
max-width:650px;
animation:fadeUp 0.8s ease;
}

.card h3{
color:#2e7d32;
margin-bottom:20px;
text-align:center;
animation:fadeIn 1s ease;
}

/* LABEL */
label{
font-weight:600;
display:block;
margin-bottom:5px;
color:#1b5e20;
}

/* INPUT */
input,select{
width:100%;
padding:12px;
margin-bottom:15px;
border-radius:10px;
border:1px solid #c8e6c9;
font-size:14px;
transition:0.3s;
}

input:focus,select:focus{
border-color:#2e7d32;
outline:none;
box-shadow:0 0 12px rgba(46,125,50,0.4);
transform:scale(1.02);
}

/* BUTTON */
button{
width:100%;
padding:14px;
background:linear-gradient(90deg,#2e7d32,#66bb6a);
color:white;
border:none;
border-radius:25px;
font-size:16px;
cursor:pointer;
transition:0.4s;
}

button:hover{
transform:scale(1.08);
box-shadow:0 10px 25px rgba(46,125,50,0.4);
}

/* RESULT BOX */
.result{
background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
padding:20px;
border-radius:15px;
margin-top:20px;
animation:fadeUp 0.8s ease;
}

.result h3{
text-align:center;
color:#1b5e20;
}

.result p{
margin:8px 0;
font-weight:500;
animation:fadeIn 1s ease;
}

/* SUCCESS */
.success{
background:#e8f5e9;
padding:12px;
border-radius:8px;
color:#2e7d32;
margin-bottom:15px;
text-align:center;
animation:fadeIn 0.8s ease;
}

/* ERROR */
.error{
background:#ffebee;
padding:12px;
border-radius:8px;
color:#c62828;
margin-bottom:15px;
text-align:center;
animation:shake 0.5s;
}

/* ANIMATIONS */
@keyframes fadeUp{
from{opacity:0; transform:translateY(40px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes fadeIn{
from{opacity:0;}
to{opacity:1;}
}

@keyframes slideDown{
from{transform:translateY(-100%);}
to{transform:translateY(0);}
}

@keyframes shake{
0%,100%{transform:translateX(0);}
25%{transform:translateX(-5px);}
75%{transform:translateX(5px);}
}

</style>
</head>

<body>

<div class="header">
<a href="dashboard.php">←</a>
🌾 Farmer Profit Calculator | விவசாய லாப கணிப்பான்
</div>

<div class="main">

<div class="card">

<h3>💰 Add Profit Calculation | லாப கணக்கீடு</h3>

<?= $message ?>

<form method="POST">

<label>Crop Name | பயிர் பெயர்</label>
<input type="text" name="crop_name" required>

<label>Season | காலம்</label>
<select name="season" required>
<option value="">Select | தேர்வு</option>
<option value="Winter">Winter | குளிர்காலம்</option>
<option value="Summer">Summer | கோடைக்காலம்</option>
<option value="Monsoon">Monsoon | மழைக்காலம்</option>
</select>

<label>Land Area (Acre) | நில அளவு</label>
<input type="number" step="0.01" name="land_area_acre" required>

<label>Seed Cost ₹ | விதை செலவு</label>
<input type="number" step="0.01" name="seed_cost" required>

<label>Fertilizer Cost ₹ | உரம் செலவு</label>
<input type="number" step="0.01" name="fertilizer_cost" required>

<label>Labor Cost ₹ | தொழிலாளர் செலவு</label>
<input type="number" step="0.01" name="labor_cost" required>

<label>Other Cost ₹ | பிற செலவு</label>
<input type="number" step="0.01" name="other_cost" required>

<label>Yield per Acre (kg) | ஏக்கருக்கு விளைச்சல்</label>
<input type="number" step="0.01" name="yield_per_acre" required>

<label>Price per kg ₹ | கிலோ விலை</label>
<input type="number" step="0.01" name="price_per_kg" required>

<label>Risk Percentage | அபாயம்</label>
<select name="risk_percentage">
<option value="0">0%</option>
<option value="5">5%</option>
<option value="10">10%</option>
<option value="15">15%</option>
<option value="20">20%</option>
<option value="25">25%</option>
</select>

<button type="submit" name="calculate">
Calculate Profit | லாபம் கணக்கிட
</button>

</form>

<?php if(isset($_POST['calculate'])){ ?>

<div class="result">

<h3>📊 Calculation Result | முடிவு</h3>

<p>💸 <b>Total Cost:</b> ₹ <?= number_format($total_cost,2) ?></p>

<p>🌾 <b>Total Production:</b> <?= number_format($total_production,2) ?> kg</p>

<p>⚖ <b>Adjusted Production:</b> <?= number_format($adjusted_production,2) ?> kg</p>

<p>💰 <b>Expected Income:</b> ₹ <?= number_format($expected_income,2) ?></p>

<p>📈 <b>Net Profit:</b> ₹ <?= number_format($net_profit,2) ?></p>
</div>

<?php } ?>

</div>
</div>

</body>
</html> 