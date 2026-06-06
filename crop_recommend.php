<?php
session_start();

/* ================= DATABASE ================= */
$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ================= DEMO FARMER ================= */
if(!isset($_SESSION['farmer'])){
    $_SESSION['farmer'] = "Demo Farmer";
}

$results = [];
$message = "";
$weather_note = "";

/* ================= ARRAYS ================= */
$soil_types = [
    "Alluvial Soil"=>"அல்லூவியல் மண்",
    "Black Soil"=>"கருப்பு மண்",
    "Red Soil"=>"சிவப்பு மண்",
    "Loamy Soil"=>"லோமி மண்",
    "Sandy Soil"=>"மணல் மண்",
    "Clay Soil"=>"களிமண்"
];

$seasons = [
    "Winter"=>"குளிர்காலம்",
    "Summer"=>"கோடைக்காலம்",
    "Monsoon"=>"மழைக்காலம்"
];

$water_levels = [
    "High"=>"அதிகம்",
    "Medium"=>"நடுத்தரம்",
    "Low"=>"குறைவு"
];

/* ================= FORM SUBMISSION ================= */
if(isset($_POST['recommend'])){

    $soil   = trim($_POST['soil_type'] ?? '');
    $season = trim($_POST['season'] ?? '');
    $water  = trim($_POST['water_level'] ?? '');

    if(!$soil || !$season || !$water){
        $message = "<div class='error'>⚠ அனைத்து விவரங்களையும் தேர்வு செய்யவும் | Please select all fields</div>";
    } else {

        /* ================= WEATHER NOTE ================= */
        $weather_map = [
            "Summer"=>"☀ Summer – Millets Suitable | கோடை – கேழ்வரகு பொருத்தம்",
            "Winter"=>"❄ Winter – Wheat Suitable | குளிர்காலம் – கோதுமை பொருத்தம்",
            "Monsoon"=>"🌧 Monsoon – Rice Suitable | மழைக்காலம் – நெல் பொருத்தம்"
        ];
        $weather_note = $weather_map[$season] ?? "";

        /* ================= CROP QUERY ================= */
        // Weighted score: Soil 30%, Season 20%, Water 20%, Profit 30%
        $stmt = $conn->prepare("
        SELECT *,
        (
            (CASE WHEN soil_type=? THEN soil_score ELSE 0 END)*0.3 +
            (CASE WHEN season=? THEN season_score ELSE 0 END)*0.2 +
            (CASE WHEN water_level=? THEN water_score ELSE 0 END)*0.2 +
            profit_score*0.3
        ) AS ai_score
        FROM crop_rules
        WHERE is_active=1
        ORDER BY ai_score DESC
        LIMIT 10
        ");

        $stmt->bind_param("sss",$soil,$season,$water);
        $stmt->execute();
        $query = $stmt->get_result();

        if($query && $query->num_rows > 0){

            $risk_map = [
                "Low" => "Low Risk | குறைந்த அபாயம்",
                "Medium" => "Medium Risk | நடுத்தர அபாயம்",
                "High" => "High Risk | அதிக அபாயம்"
            ];

         $uniqueCrops = [];
$results = [];

while($row = $query->fetch_assoc()){

    // Skip duplicate crops
    if(isset($uniqueCrops[$row['crop_name']])){
        continue;
    }

    $uniqueCrops[$row['crop_name']] = true;

    // Convert score to percentage
    $score = round(min(100,(float)$row['ai_score']*10),2); 
    $row['ai_score'] = $score;

    // Risk label
    $row['risk_display'] = $risk_map[$row['risk_level']] ?? $row['risk_level'];

    $results[] = $row;

    // ✅ Stop at BEST 3
    if(count($results) === 3){
        break;
    }
}

            /* ================= SAVE TOP CROP TO HISTORY ================= */
            if(!empty($results)){
                $top = $results[0];
$insert = $conn->prepare("
INSERT INTO recommendation_history
(farmer_name, soil_type, season, water_level, suggested_crop, risk_level, total_score)
VALUES (?,?,?,?,?,?,?)
");

$insert->bind_param("ssssssd",
    $_SESSION['farmer'],
    $soil,
    $season,
    $water,
    $top['crop_name'],
    $top['risk_level'],  // string ✅
    $top['ai_score']     // number ✅
);
                $insert->execute();
            }

        } else {
            $message = "<div class='error'>❌ பொருத்தமான பயிர் இல்லை | No crops found</div>";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Crop Recommendation</title>

<style>
/* FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

body{
margin:0;
font-family:'Poppins',sans-serif;
background:linear-gradient(135deg,#c8e6c9,#e8f5e9,#ffffff);
overflow-x:hidden;
}

/* ANIMATED BACKGROUND */
body::before{
content:"";
position:fixed;
width:200%;
height:200%;
background:radial-gradient(circle,#81c784 8%,transparent 8%);
background-size:70px 70px;
animation:moveBg 25s linear infinite;
z-index:-1;
opacity:0.25;
}

@keyframes moveBg{
0%{transform:translate(0,0);}
100%{transform:translate(-250px,-250px);}
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 30px;
background:linear-gradient(135deg,#1b5e20,#43a047);
color:white;
box-shadow:0 8px 25px rgba(0,0,0,0.3);
animation:fadeDown .6s ease;
}

.header h3{
margin:0;
font-weight:600;
}

/* BACK BUTTON */
.back-btn{
text-decoration:none;
background:white;
color:#2e7d32;
padding:8px 18px;
border-radius:25px;
font-weight:600;
transition:0.3s;
}

.back-btn:hover{
transform:scale(1.1);
background:#c8e6c9;
}

/* GLASS CARD */
.container{
max-width:900px;
margin:50px auto;
padding:35px;
border-radius:25px;
background:rgba(255,255,255,0.85);
backdrop-filter:blur(15px);
box-shadow:0 20px 50px rgba(0,0,0,0.2);
animation:fadeUp .7s ease;
}

/* LABEL */
label{
font-weight:600;
color:#1b5e20;
display:block;
margin-top:10px;
}

/* INPUT */
select{
width:100%;
padding:12px;
margin:10px 0 20px;
border-radius:12px;
border:1px solid #c8e6c9;
transition:0.3s;
}

select:focus{
outline:none;
border-color:#2e7d32;
box-shadow:0 0 12px rgba(46,125,50,0.4);
transform:scale(1.02);
}

/* BUTTON */
button{
width:100%;
padding:14px;
border:none;
border-radius:30px;
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
font-weight:600;
}

button:hover{
transform:scale(1.05);
box-shadow:0 10px 30px rgba(46,125,50,0.4);
}

/* WEATHER BOX */
.weather-box{
background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
padding:15px;
border-radius:15px;
margin-bottom:20px;
font-weight:500;
animation:fadeIn .8s ease;
}

/* RESULT TITLE */
h2{
color:#1b5e20;
margin-top:25px;
}

/* RESULT CARD */
.result-card{
margin-top:20px;
padding:18px;
border-radius:18px;
background:white;
display:flex;
gap:18px;
align-items:center;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
transition:0.4s;
animation:fadeUp .6s ease;
}

.result-card:hover{
transform:translateY(-8px) scale(1.02);
box-shadow:0 20px 50px rgba(0,0,0,0.2);
}

/* IMAGE */
.crop-img{
width:90px;
height:90px;
border-radius:15px;
object-fit:cover;
transition:0.4s;
}

.crop-img:hover{
transform:rotate(5deg) scale(1.1);
}

/* PROGRESS BAR */
.progress{
background:#e0f2f1;
border-radius:20px;
overflow:hidden;
height:18px;
margin-top:8px;
}

.progress-bar{
height:18px;
color:white;
text-align:center;
font-size:12px;
font-weight:600;
background:linear-gradient(90deg,#43a047,#2e7d32);
animation:growBar 1.2s ease;
}

/* ERROR */
.error{
background:#ffcdd2;
padding:12px;
border-radius:12px;
color:#b71c1c;
text-align:center;
margin-bottom:15px;
animation:shake .4s;
}

/* ANIMATIONS */
@keyframes fadeUp{
from{opacity:0; transform:translateY(30px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes fadeDown{
from{opacity:0; transform:translateY(-20px);}
to{opacity:1; transform:translateY(0);}
}

@keyframes fadeIn{
from{opacity:0;}
to{opacity:1;}
}

@keyframes growBar{
from{width:0;}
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
<a href="dashboard.php" class="back-btn">⬅ Back</a>
<h3 style="text-align:center;color:#1b5e20;">
🌾 Recommended Crops | பரிந்துரைக்கப்பட்ட பயிர்கள்
</h3>
</div>

<div class="container">

<?= $message ?>

<?php if($weather_note): ?>
<div class="weather-box"><?= $weather_note ?></div>
<?php endif; ?>

<form method="POST">

<!-- SOIL -->
<label>Soil Type | மண் வகை</label>
<select name="soil_type" required>
<option value="">Select | தேர்வு செய்க</option>
<?php foreach($soil_types as $eng=>$tam): ?>
<option value="<?= $eng ?>" <?= ($_POST['soil_type'] ?? '')==$eng?'selected':'' ?>>
<?= $eng ?> | <?= $tam ?>
</option>
<?php endforeach; ?>
</select>

<!-- SEASON -->
<label>Season | காலம்</label>
<select name="season" required>
<option value="">Select | தேர்வு செய்க</option>
<?php foreach($seasons as $eng=>$tam): ?>
<option value="<?= $eng ?>" <?= ($_POST['season'] ?? '')==$eng?'selected':'' ?>>
<?= $eng ?> | <?= $tam ?>
</option>
<?php endforeach; ?>
</select>

<!-- WATER -->
<label>Water Level | நீர் அளவு</label>
<select name="water_level" required>
<option value="">Select | தேர்வு செய்க</option>
<?php foreach($water_levels as $eng=>$tam): ?>
<option value="<?= $eng ?>" <?= ($_POST['water_level'] ?? '')==$eng?'selected':'' ?>>
<?= $eng ?> | <?= $tam ?>
</option>
<?php endforeach; ?>
</select>

<button type="submit" name="recommend">
Get Recommendation | பரிந்துரை பெற
</button>

</form>

<?php if(!empty($results)): ?>
<h2>Recommended Crops | பரிந்துரைக்கப்பட்ட பயிர்கள்</h2>

<?php foreach($results as $i=>$crop): 
$confidence = min(100,$crop['ai_score']);
$imageName = strtolower(str_replace(' ','',$crop['crop_name'])).".jpg";
?>

<div class="result-card">

<img src="uploads/crops/<?= $imageName ?>" 
class="crop-img"
onerror="this.src='uploads/no-image.png';">

<div>
<h4><?= ($i+1).". ".$crop['crop_name'] ?></h4>
<p><?= $crop['risk_display'] ?></p>

<div class="progress">
<div class="progress-bar" style="width:<?= $confidence ?>%">
<?= $confidence ?>%
</div>
</div>

</div>

</div>

<?php endforeach; ?>
<?php endif; ?>

</div>
</body>
</html>