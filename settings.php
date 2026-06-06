<?php
session_start();

// Secure session check
if(!isset($_SESSION['farmer']) || empty($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings | அமைப்புகள் - AgriVibes</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

/* BODY */
body{
    background:linear-gradient(135deg,#dcedc8,#a5d6a7,#81c784);
    min-height:100vh;
    display:flex;
    flex-direction:column;
    animation:fadeIn 1s ease-in-out;
}

/* FLOATING BACKGROUND */
body::before, body::after{
    content:'';
    position:fixed;
    width:260px;
    height:260px;
    border-radius:50%;
    background:rgba(46,125,50,0.12);
    z-index:-1;
    animation:floatMove 10s infinite alternate;
}

body::before{
    top:-80px;
    left:-80px;
}
body::after{
    bottom:-80px;
    right:-80px;
    animation-delay:4s;
}

@keyframes floatMove{
    from{transform:translate(0,0);}
    to{transform:translate(70px,70px);}
}

/* TOP BAR */
.topbar{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:18px 22px;
    font-size:20px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.25);
    position:relative;
    overflow:hidden;
    animation:slideDown 0.7s ease;
}

.topbar a{
    color:white;
    font-size:22px;
    text-decoration:none;
    transition:0.3s;
}

.topbar a:hover{
    transform:translateX(-5px);
}

/* SHINE EFFECT */
.topbar::after{
    content:'';
    position:absolute;
    top:0;
    left:-100%;
    width:50%;
    height:100%;
    background:rgba(255,255,255,0.2);
    transform:skewX(-20deg);
    animation:shine 3s infinite;
}

/* WRAPPER */
.wrapper{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px 15px;
}

/* SETTINGS CARD */
.settings-card{
    width:100%;
    max-width:520px;
    background:rgba(255,255,255,0.95);
    backdrop-filter:blur(8px);
    border-radius:22px;
    padding:30px;
    animation:fadeInUp 0.8s ease;
    animation:cardGlow 3s infinite alternate;
}

/* SECTION TITLE */
.section-title{
    font-size:13px;
    font-weight:700;
    color:#1b5e20;
    margin:20px 0 12px;
    text-transform:uppercase;
    letter-spacing:1px;
}

/* ITEMS */
.item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 12px;
    border-radius:14px;
    margin-bottom:10px;
    background:#f1f8e9;
    cursor:pointer;
    transition:0.3s ease;
    opacity:0;
    transform:translateY(30px);
    animation:itemEntry 0.6s ease forwards;
}

.item:hover{
    background:#c8e6c9;
    transform:translateX(5px);
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.item span{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:16px;
    color:#1b5e20;
    font-weight:500;
}

.item i{
    background:#2e7d32;
    color:white;
    padding:10px;
    border-radius:10px;
    font-size:15px;
    transition:0.3s;
}

/* ICON ANIMATION */
.item:hover i{
    transform:scale(1.2) rotate(5deg);
}

/* STAGGER DELAY */
.item:nth-child(2){ animation-delay:0.2s; }
.item:nth-child(3){ animation-delay:0.4s; }
.item:nth-child(5){ animation-delay:0.6s; }

/* LOGOUT */
.logout-btn{
    display:block;
    margin-top:30px;
    text-align:center;
    padding:14px;
    background:linear-gradient(90deg,#c62828,#e53935);
    color:white;
    font-weight:600;
    font-size:17px;
    border-radius:14px;
    text-decoration:none;
    transition:0.3s;
    animation:logoutPulse 2s infinite;
}

.logout-btn:hover{
    background:#b71c1c;
    transform:scale(1.05);
    box-shadow:0 8px 20px rgba(183,28,28,0.4);
}

/* ANIMATIONS */
@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

@keyframes slideDown{
    from{transform:translateY(-100%);}
    to{transform:translateY(0);}
}

@keyframes fadeInUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes itemEntry{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes shine{
    0%{ left:-100%; }
    50%{ left:120%; }
    100%{ left:120%; }
}

@keyframes cardGlow{
    from{
        box-shadow:0 10px 30px rgba(0,0,0,0.2);
    }
    to{
        box-shadow:0 20px 50px rgba(46,125,50,0.4);
    }
}

@keyframes logoutPulse{
    0%{ transform:scale(1); }
    50%{ transform:scale(1.05); }
    100%{ transform:scale(1); }
}

/* RESPONSIVE */
@media(max-width:500px){
    .settings-card{
        padding:22px;
    }
}

</style>
</head>

<body>

<div class="topbar">
    <a href="dashboard.php"><i class="fa-solid fa-arrow-left"></i></a>
    Settings | அமைப்புகள்
</div>

<div class="wrapper">
    <div class="settings-card">

        <!-- ACCOUNT SECTION -->
        <div class="section-title">Account | கணக்கு</div>

        <div class="item" onclick="location.href='edit_profile.php'">
            <span>
                <i class="fa-solid fa-user-pen"></i>
                Edit Profile | சுயவிவரம் திருத்து
            </span>
            <i class="fa-solid fa-chevron-right"></i>
        </div>

        <div class="item" onclick="location.href='change_password.php'">
            <span>
                <i class="fa-solid fa-key"></i>
                Change Password | கடவுச்சொல் மாற்று
            </span>
            <i class="fa-solid fa-chevron-right"></i>
        </div>

        <!-- SUPPORT SECTION -->
        <div class="section-title">Support | உதவி</div>

        <div class="item" onclick="location.href='about.php'">
            <span>
                <i class="fa-solid fa-circle-info"></i>
                About AgriVibes | எங்களை பற்றி
            </span>
            <i class="fa-solid fa-chevron-right"></i>
        </div>

     

        <!-- LOGOUT -->
        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> 
            Logout | வெளியேறு
        </a>

    </div>
</div>

</body>
</html>   