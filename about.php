<?php
$conn = new mysqli("localhost", "root", "", "agrivibes_db");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

/* COUNT FARMERS */
$farmer_total = $conn->query("SELECT COUNT(*) AS total FROM farmers")
                     ->fetch_assoc()['total'];

/* COUNT EQUIPMENT */
$equipment_total = $conn->query("SELECT COUNT(*) AS total FROM equipment")
                        ->fetch_assoc()['total'];

$platform_access = "24/7";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About | AgriVibes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700;800&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#f5f9f6;
}

/* HEADER */
header{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    padding:12px 6%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    padding:6px 12px;
    border-radius:6px;
    transition:0.3s;
}

nav a.active,
nav a:hover{
    background:#ffd54f;
    color:#1b5e20;
}

/* HERO */
.about-hero{
    position:relative;
    height:80vh;
}

.about-hero img{
    width:100%;
    height:100%;
    object-fit:cover;
    /* animation removed */
}

@keyframes zoom{
    from{ transform:scale(1); }
    to{ transform:scale(1.1); }
}

.hero-overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:linear-gradient(to bottom,rgba(0,0,0,0.3),rgba(0,0,0,0.8));
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
}

.hero-overlay h2{
    font-size:34px;
    color:#ffd54f;
    text-shadow:0 0 10px rgba(255,213,79,0.8);
}

.hero-overlay span{
    font-size:18px;
}

/* ABOUT */
.about-section{
    padding:40px 8%;
    text-align:center;
}

.about-section h3{
    color:#2e7d32;
}

.about-section p{
    max-width:800px;
    margin:15px auto;
    line-height:1.6;
}

/* STATS */
.stats{
    display:flex;
    gap:20px;
    padding:40px 8%;
    flex-wrap:wrap;
}

.stat-box{
    flex:1;
    min-width:200px;
    background:#f1f8e9;
    padding:20px;
    border-radius:10px;
    text-align:center;
    transition:0.4s;
}

.stat-box:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

.stat-box h3{
    color:#1b5e20;
}

/* MISSION */
.mission-vision{
    display:flex;
    gap:20px;
    padding:40px 8%;
    flex-wrap:wrap;
}

.mv-card{
    flex:1;
    min-width:250px;
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
    transition:0.4s;
}

.mv-card:hover{
    transform:translateY(-10px);
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* FOOTER */
footer{
    background:#1b5e20;
    color:white;
    text-align:center;
    padding:15px;
}

/* ANIMATION */
.fade-in{
    opacity:0;
    transform:translateY(30px);
    animation:fadeInUp 1s ease forwards;
}

.fade-delay-1{ animation-delay:0.3s; }
.fade-delay-2{ animation-delay:0.6s; }
.fade-delay-3{ animation-delay:0.9s; }

@keyframes fadeInUp{
    to{
        opacity:1;
        transform:translateY(0);
    }
}
/* ===== GLASS EFFECT ===== */
.about-section, .mv-card, .stat-box{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
    border:1px solid rgba(255,255,255,0.3);
}

/* ===== SECTION TITLE DESIGN ===== */
.section-title{
    font-size:26px;
    color:#1b5e20;
    margin-bottom:10px;
    position:relative;
    display:inline-block;
}

.section-title::after{
    content:'';
    width:50%;
    height:3px;
    background:#ffd54f;
    position:absolute;
    left:25%;
    bottom:-5px;
}

/* ===== ICON STYLE ===== */
.icon{
    font-size:30px;
    margin-bottom:10px;
}

/* ===== GRADIENT TEXT ===== */
.gradient-text{
    background:linear-gradient(90deg,#2e7d32,#66bb6a);
    -webkit-background-clip:text;
    color:transparent;
}

/* ===== SOFT CARD SHADOW ===== */
.about-section, .mv-card, .stat-box{
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<header>
    <h2>🌿 AgriVibes | அக்ரிவைப்</h2>
    <nav>
        <a href="home.php">Home | முகப்பு</a>
        <a href="about.php" class="active">About | பற்றி</a>
    </nav>
</header>

<!-- HERO -->
<section class="about-hero">
    <img src="about.jpg">
    <div class="hero-overlay">
        <h2 class="fade-in">
            About AgriVibes <br>
            <span>அக்ரிவைப் பற்றி</span>
        </h2>

        <p class="fade-in fade-delay-1">
            Smart Agriculture Platform Connecting Farmers & Technology <br>
            விவசாயிகளையும் தொழில்நுட்பத்தையும் இணைக்கும் புத்திசாலி தளம்
        </p>
    </div>
</section>

<!-- ABOUT -->
<section class="about-section fade-in fade-delay-1">

    <h3 class="section-title gradient-text">
        🌱 Who We Are | நாங்கள் யார்?
    </h3>

    <p>
        AgriVibes is a <b>smart agriculture platform</b> that empowers farmers with 
        crop recommendations, market insights, and equipment access.<br><br>

        அக்ரிவைப் என்பது <b>புத்திசாலி விவசாய தளம்</b> ஆகும். இது விவசாயிகளுக்கு 
        பயிர் பரிந்துரை, சந்தை தகவல் மற்றும் உபகரண சேவைகளை வழங்குகிறது.
    </p>

</section>

<!-- STATS -->
<section class="stats">

    <div class="stat-box fade-in fade-delay-1">
        <div class="icon">👨‍🌾</div>
        <h3><?php echo $farmer_total; ?></h3>
        <p>Farmers <br> விவசாயிகள்</p>
    </div>

    <div class="stat-box fade-in fade-delay-2">
        <div class="icon">🚜</div>
        <h3><?php echo $equipment_total; ?></h3>
        <p>Equipment <br> உபகரணங்கள்</p>
    </div>

    <div class="stat-box fade-in fade-delay-3">
        <div class="icon">⏱</div>
        <h3><?php echo $platform_access; ?></h3>
        <p>Access <br> அணுகல்</p>
    </div>

</section>

<!-- MISSION -->
<section class="mission-vision">

    <div class="mv-card fade-in fade-delay-1">
        <div class="icon">🎯</div>
        <h3 class="gradient-text">Mission | பணி</h3>
        <p>
            Improve farming using smart digital solutions. <br><br>
            நவீன தொழில்நுட்பத்தின் மூலம் விவசாயத்தை மேம்படுத்துவது.
        </p>
    </div>

    <div class="mv-card fade-in fade-delay-2">
        <div class="icon">🌍</div>
        <h3 class="gradient-text">Vision | நோக்கம்</h3>
        <p>
            Build a sustainable future with smart agriculture. <br><br>
            நிலையான விவசாய எதிர்காலத்தை உருவாக்குவது.
        </p>
    </div>

</section>

<footer>
    © 2026 AgriVibes 🌾 <br>
    அக்ரிவைப் - புத்திசாலி விவசாயம்
</footer>

<!-- COUNTER ANIMATION -->
<script>
let counters = document.querySelectorAll('.stat-box h3');

counters.forEach(counter => {
    let target = parseInt(counter.innerText);
    if(isNaN(target)) return;

    let count = 0;

    let update = () => {
        let increment = target / 50;
        if(count < target){
            count += increment;
            counter.innerText = Math.floor(count);
            setTimeout(update, 30);
        } else {
            counter.innerText = target + "+";
        }
    };

    update();
});
</script>

</body>
</html>