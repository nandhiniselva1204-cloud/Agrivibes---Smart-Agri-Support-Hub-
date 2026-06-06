<?php
session_start();
include 'db.php';

if (!isset($_SESSION['farmer_id'])) {
    header("Location: login.php");
    exit();
}

$farmer_id = $_SESSION['farmer_id'];

/* Secure Prepared Statement */
$stmt = $conn->prepare("SELECT * FROM farmers WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Farmer not found.");
}

$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile | என் சுயவிவரம் | AgriVibes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
    min-height:100vh;
    animation:fadeIn 1s ease-in-out;
}

/* PAGE FADE */
@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

/* TOP BAR */
.topbar{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:18px 30px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 6px 18px rgba(0,0,0,0.3);
}

.topbar .left{
    display:flex;
    align-items:center;
    gap:15px;
}

.topbar a{
    color:white;
    text-decoration:none;
    font-size:24px;
    transition:0.3s;
}

.topbar a:hover{
    transform:translateX(-4px);
}

/* CENTER WRAPPER */
.wrapper{
    display:flex;
    justify-content:center;
    padding:50px 20px;
}

/* PROFILE CARD */
.profile-card{
    width:100%;
    max-width:950px;
    background:rgba(255,255,255,0.95);
    padding:45px;
    border-radius:28px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
    backdrop-filter:blur(8px);
    animation:slideUp 0.8s ease;
}

/* CARD ANIMATION */
@keyframes slideUp{
    from{transform:translateY(40px);opacity:0;}
    to{transform:translateY(0);opacity:1;}
}

/* PROFILE HEADER */
.profile-header{
    text-align:center;
    margin-bottom:40px;
}

.avatar{
    width:170px;
    height:170px;
    border-radius:50%;
    background:linear-gradient(135deg,#43a047,#1b5e20);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:75px;
    color:white;
    margin:0 auto 20px;
    box-shadow:0 12px 25px rgba(0,0,0,0.3);
    transition:0.4s;
}

.avatar:hover{
    transform:scale(1.05);
}

.profile-header h3{
    font-size:32px;
    color:#1b5e20;
    margin-bottom:10px;
}

.profile-header small{
    background:#2e7d32;
    color:white;
    padding:6px 20px;
    border-radius:20px;
    font-size:14px;
}

/* INFO GRID */
.info{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

/* INFO ROW */
.row{
    display:flex;
    gap:15px;
    background:#f1f8e9;
    padding:22px;
    border-radius:18px;
    align-items:center;
    transition:0.4s;
}

.row:hover{
    transform:translateY(-6px);
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.icon{
    width:55px;
    height:55px;
    background:#2e7d32;
    color:white;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}

.text small{
    font-size:13px;
    color:#33691e;
}

.text b{
    font-size:18px;
    color:#1b5e20;
}

/* BUTTON AREA */
.actions{
    margin-top:45px;
    display:flex;
    gap:20px;
}

.edit-btn{
    flex:1;
    padding:14px;
    background:linear-gradient(90deg,#43a047,#2e7d32);
    color:white;
    text-decoration:none;
    border-radius:14px;
    font-size:16px;
    text-align:center;
    transition:0.3s;
}

.edit-btn:hover{
    background:#1b5e20;
    box-shadow:0 6px 18px rgba(27,94,32,0.5);
}

.logout{
    flex:1;
    padding:14px;
    background:linear-gradient(90deg,#c62828,#d32f2f);
    color:white;
    text-decoration:none;
    border-radius:14px;
    font-size:16px;
    text-align:center;
    transition:0.3s;
}

.logout:hover{
    background:#b71c1c;
    box-shadow:0 6px 18px rgba(183,28,28,0.5);
}

/* RESPONSIVE */
@media(max-width:768px){
    .info{
        grid-template-columns:1fr;
    }
    .profile-card{
        padding:30px;
    }
    .actions{
        flex-direction:column;
    }
}
body::before, body::after{
    content:'';
    position:fixed;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(46,125,50,0.08);
    z-index:-1;
    animation:floatMove 12s infinite alternate;
}

body::before{
    top:-100px;
    left:-100px;
}
body::after{
    bottom:-100px;
    right:-100px;
    animation-delay:5s;
}

@keyframes floatMove{
    from{transform:translate(0,0);}
    to{transform:translate(80px,80px);}
}
.avatar{
    animation:pulseGlow 2s infinite alternate;
}

@keyframes pulseGlow{
    from{
        box-shadow:0 0 15px rgba(67,160,71,0.6);
    }
    to{
        box-shadow:0 0 35px rgba(27,94,32,0.9);
    }
}
.profile-header h3{
    animation:fadeSlide 1s ease;
}

@keyframes fadeSlide{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
.row{
    opacity:0;
    transform:translateY(30px);
    animation:cardEntry 0.6s ease forwards;
}

/* delay for each card */
.row:nth-child(1){ animation-delay:0.2s; }
.row:nth-child(2){ animation-delay:0.4s; }
.row:nth-child(3){ animation-delay:0.6s; }
.row:nth-child(4){ animation-delay:0.8s; }

@keyframes cardEntry{
    to{
        opacity:1;
        transform:translateY(0);
    }
}
.edit-btn, .logout{
    position:relative;
    overflow:hidden;
}

.edit-btn::after, .logout::after{
    content:'';
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.2);
    transition:0.4s;
}

.edit-btn:hover::after,
.logout:hover::after{
    left:100%;
}
.topbar{
    position:relative;
    overflow:hidden;
}

.topbar::after{
    content:'';
    position:absolute;
    top:0;
    left:-100%;
    width:50%;
    height:100%;
    background:rgba(255,255,255,0.15);
    transform:skewX(-20deg);
    animation:shine 3s infinite;
}

@keyframes shine{
    0%{ left:-100%; }
    50%{ left:120%; }
    100%{ left:120%; }
}
</style>
</head>
<body>

<div class="topbar">
    <div class="left">
        <a href="dashboard.php">←</a>
        <span>என் சுயவிவரம் | My Profile</span>
    </div>
</div>

<div class="wrapper">
    <div class="profile-card">

        <div class="profile-header">
            <div class="avatar">👩‍🌾</div>
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <small>பதிவு செய்யப்பட்ட விவசாயி | Registered Farmer</small>
        </div>

        <div class="info">
            <div class="row">
                <div class="icon">📧</div>
                <div class="text">
                    <small>மின்னஞ்சல் | Email</small>
                    <b><?php echo htmlspecialchars($row['email']); ?></b>
                </div>
            </div>

            <div class="row">
                <div class="icon">📱</div>
                <div class="text">
                    <small>தொலைபேசி | Phone</small>
                    <b><?php echo htmlspecialchars($row['phone']); ?></b>
                </div>
            </div>

            <div class="row">
                <div class="icon">🏡</div>
                <div class="text">
                    <small>கிராமம் | Village</small>
                    <b><?php echo htmlspecialchars($row['village']); ?></b>
                </div>
            </div>

            <div class="row">
                <div class="icon">📍</div>
                <div class="text">
                    <small>மாவட்டம் | District</small>
                    <b><?php echo htmlspecialchars($row['district']); ?></b>
                </div>
            </div>
        </div>s

        <div class="actions">
            <a href="edit_profile.php" class="edit-btn">✏️ திருத்து | Edit Profile</a>
            <a href="logout.php" class="logout">🚪 வெளியேறு | Logout</a>
        </div>

    </div>
</div>

</body>
</html>