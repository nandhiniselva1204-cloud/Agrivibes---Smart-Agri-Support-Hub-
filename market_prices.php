<!DOCTYPE html>
<html>
<head>
<title>Select Market | AgriVibes</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#f1f8e9);
    min-height:100vh;
    overflow:hidden;
}

/* Soft animated background */
body::before{
    content:'';
    position:fixed;
    inset:0;
    background:
      radial-gradient(circle at 20% 30%, #c8e6c9 0%, transparent 40%),
      radial-gradient(circle at 80% 70%, #a5d6a7 0%, transparent 45%);
    z-index:-1;
    animation:floatBg 10s ease-in-out infinite alternate;
}
@keyframes floatBg{
    from{ transform:translateY(0); }
    to{ transform:translateY(-20px); }
}

/* TOP BAR */
.topbar{
    height:70px;
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:14px 26px;
    display:flex;
    align-items:center;
    gap:18px;
    box-shadow:0 4px 12px rgba(0,0,0,0.25);
}
.back{
    color:white;
    text-decoration:none;
    font-size:26px;
}

/* PAGE */
.page{
    position:relative;
    min-height:calc(100vh - 70px);
}

/* TITLE */
.title-box{
    position:absolute;
    top:15px; /* 🔧 MOVED SLIGHTLY UP */
    left:50%;
    transform:translateX(-50%);
    background:rgba(255,255,255,0.9);
    padding:12px 22px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}
.title-box h3{
    margin:0;
    color:#1b5e20;
    font-weight:600;
}

/* GRID – PERFECT CENTER */
.grid{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:35px;
    width:100%;
    max-width:720px;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(12px);
    border-radius:24px;
    padding:32px 22px;
    text-align:center;
    text-decoration:none;
    color:#1b5e20;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
    transition:all 0.35s ease;
    position:relative;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.45);
}

/* Glow sweep */
.card::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(120deg,transparent,#c8e6c9,transparent);
    opacity:0;
    transition:0.4s;
}
.card:hover::before{
    opacity:1;
}

/* Outer glow */
.card::after{
    content:'';
    position:absolute;
    inset:0;
    border-radius:24px;
    box-shadow:0 0 0 rgba(76,175,80,0.5);
    transition:0.4s;
}
.card:hover::after{
    box-shadow:0 0 40px rgba(76,175,80,0.45);
}

.card:hover{
    transform:translateY(-10px) scale(1.04);
    box-shadow:0 20px 45px rgba(0,0,0,0.25);
}

.card h3{
    font-size:24px;
    margin:6px 0;
    font-weight:600;
    letter-spacing:0.3px;
}

.card span{
    font-size:14px;
    color:#555;
    opacity:0.85;
}

/* ICON */
.market-icon{
    font-size:50px;
    margin-bottom:14px;
    display:block;
    animation:pulse 2.5s infinite;
}
@keyframes pulse{
    0%{ transform:scale(1); }
    50%{ transform:scale(1.08); }
    100%{ transform:scale(1); }
}

/* MOBILE */
@media(max-width:600px){
    .grid{
        max-width:90%;
        gap:25px;
    }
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

<div class="topbar">
    <a href="dashboard.php" class="back">←</a>
    <h2>AgriVibes</h2>
</div>

<div class="page">

    <div class="title-box">
        <h3>🌾 Select Market (சந்தையை தேர்ந்தெடுக்கவும்)</h3>
    </div>

    <div class="grid">

        <a href="market_view.php?market=Oddanchathiram" class="card">
            <span class="market-icon">🏪</span>
            <h3>Oddanchathiram</h3>
            <span>Vegetable Wholesale Market<br>காய்கறி மொத்த சந்தை</span>
        </a>

        <a href="market_view.php?market=Udumalpet" class="card">
            <span class="market-icon">🏪</span>
            <h3>Udumalpet</h3>
            <span>Vegetable Wholesale Market<br>காய்கறி மொத்த சந்தை</span>
        </a>

    </div>

</div>

</body>
</html>