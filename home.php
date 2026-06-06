<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AgriVibes | Smart Agriculture Platform</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700;800&display=swap" rel="stylesheet">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins', sans-serif;
}

/* ✅ ALLOW SCROLL */
body{
overflow-x:hidden;
}

/* HEADER */
header{
position:absolute;
top:0;
left:0;
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:rgba(0,0,0,0.4);
color:white;
z-index:10;
}

nav a{
color:white;
margin-left:25px;
text-decoration:none;
font-weight:500;
}

/* HERO */
.hero{
position:relative;
width:100%;
min-height:100vh; /* ✅ allow content expand */
padding-bottom:80px; /* space for footer */
}

/* IMAGE */
.hero img{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
object-fit:cover;
}

/* OVERLAY */
.overlay{
position:absolute;
width:100%;
height:100%;
background:linear-gradient(to right, rgba(0,60,20,0.85) 35%, rgba(0,0,0,0.3));
}

/* CONTENT */
.hero-content{
position:relative; /* ✅ changed */
top:120px;         /* push below header */
left:8%;
color:white;
max-width:600px;
z-index:2;
}

/* TITLE */
.hero-content h2{
font-size:50px;
font-weight:800;
line-height:1.3;
margin-bottom:25px; /* ✅ more space */
}

/* TAMIL LINE */
.hero-content > span{
display:block;
font-size:20px;
margin-bottom:25px; /* ✅ spacing */
color:#c8e6c9;
}

/* PARAGRAPH */
.hero-content p{
margin-top:15px;
line-height:1.9;
font-size:15px;
margin-bottom:25px; /* ✅ spacing before buttons */
}

/* BUTTONS */
.role-buttons{
margin-top:20px;
}

.role-buttons a{
display:inline-block;
padding:16px 40px;
border-radius:50px;
text-decoration:none;
font-weight:600;
margin-right:15px;
transition:0.3s;
text-align:center;
min-width:260px;
}

/* BUTTON TEXT */
.role-buttons a span{
display:block;
font-size:13px;
margin-top:6px;
font-weight:400;
}

/* ADMIN */
.admin-btn{
background:white;
color:#1b5e20;
}

.admin-btn:hover{
transform:scale(1.05);
background:#c8e6c9;
}

/* FARMER */
.farmer-btn{
background:linear-gradient(45deg,#00c853,#64dd17);
color:white;
}

.farmer-btn:hover{
transform:scale(1.05);
}

/* FOOTER */
footer{
position:relative; /* ✅ not fixed */
width:100%;
background:#1b5e20;
color:white;
text-align:center;
padding:15px;
font-size:14px;
}

/* MOBILE */
@media(max-width:768px){

.hero-content{
left:5%;
right:5%;
top:100px;
text-align:center;
}

.hero-content h2{
font-size:28px;
}

.role-buttons a{
display:block;
margin:10px auto;
}
}
</style>
</head>

<body>

<header>
<h1>🌿 AgriVibes | அக்ரிவைப்</h1>
<nav>
<a href="home.php">Home | முகப்பு</a>
<a href="about.php">About | பற்றி</a>
</nav>
</header>

<section class="hero">

<img src="farmer.jpg" alt="">

<div class="overlay"></div>

<div class="hero-content">

<h2>
Transforming Agriculture Through Innovation
</h2>

<span>புதுமையின் மூலம் விவசாயத்தை மாற்றுகின்றோம்</span>

<p>
AgriVibes is a smart agriculture platform that integrates technology, 
market insights, crop guidance, and farmer support to build a 
sustainable farming ecosystem. <br><br>

அக்ரிவைப் என்பது நவீன தொழில்நுட்பம், சந்தை தகவல், பயிர் வழிகாட்டல் 
மற்றும் விவசாயி ஆதரவு ஆகியவற்றை ஒருங்கிணைக்கும் 
புத்திசாலி விவசாய தளம் ஆகும்.
</p>

<div class="role-buttons">

<a href="admin_login.php" class="admin-btn">
Admin Portal
<span>நிர்வாகி நுழைவு</span>
</a>

<a href="register.php" class="farmer-btn">
Farmer Registration
<span>விவசாயி பதிவு</span>
</a>

</div>

</div>

</section>

<footer>
© 2026 AgriVibes | Smart Farming • Sustainable Future 🌾 <br>
2026 அக்ரிவைப் | புத்திசாலி விவசாயம் • நிலைத்த எதிர்காலம்
</footer>

</body>
</html>