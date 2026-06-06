<?php
include 'db.php';

$message = "";
$message_type = "";

if (isset($_POST['register'])) {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']); 
    $password = $_POST['password'];
    $village  = trim($_POST['village']);
    $district = trim($_POST['district']);

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($village) || empty($district)) {
        $message = "All fields are required! (அனைத்து புலங்களும் அவசியம்)";
        $message_type = "error";
    } else {

        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM farmers WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already registered! (மின்னஞ்சல் ஏற்கனவே பதிவு செய்யப்பட்டுள்ளது)";
            $message_type = "error";
        } else {

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert securely
            $stmt = $conn->prepare("INSERT INTO farmers(name,email,phone,password,village,district) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("ssssss", $name, $email, $phone, $hashed_password, $village, $district);

            if ($stmt->execute()) {
                echo "<script>alert('Registered Successfully! (பதிவு வெற்றிகரமாக முடிந்தது)');window.location='login.php';</script>";
                exit();
            } else {
                $message = "Registration Failed! Try Again. (பதிவு தோல்வியடைந்தது)";
                $message_type = "error";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Farmer Registration | AgriVibes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    margin:0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#c8e6c9,#f1f8e9);
}

/* CARD */
.card{
    width:400px;
    padding:30px;
    border-radius:20px;
    background:white;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
    text-align:center;
    animation:fadeIn 0.6s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

.logo{
    font-size:40px;
    color:#2e7d32;
}

.card h2{
    margin:10px 0 15px;
    color:#2e7d32;
}

/* MESSAGE */
.message{
    padding:10px;
    border-radius:8px;
    margin-bottom:12px;
    font-size:13px;
}

.error{
    background:#ffebee;
    color:#c62828;
}

/* INPUT */
.input-group{
    position:relative;
    margin-bottom:12px;
}

.input-group i{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#777;
}

.input-group input{
    width:100%;
    padding:12px 12px 12px 38px;
    border-radius:10px;
    border:1px solid #ccc;
    font-size:14px;
    transition:0.3s;
}

.input-group input:focus{
    outline:none;
    border-color:#2e7d32;
    box-shadow:0 0 0 2px rgba(46,125,50,0.2);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2e7d32,#43a047);
    color:white;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(46,125,50,0.3);
}

/* LINKS */
.links{
    margin-top:15px;
    font-size:14px;
}

.links a{
    color:#2e7d32;
    text-decoration:none;
    font-weight:500;
}

.links a:hover{
    text-decoration:underline;
}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    margin-top:10px;
    font-size:13px;
    color:#555;
    text-decoration:none;
}

.back-btn:hover{
    text-decoration:underline;
}
/* ===== BACKGROUND ANIMATION ===== */
body::before, body::after{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background:rgba(46,125,50,0.15);
    animation:move 10s infinite alternate;
}

body::before{
    top:-50px;
    left:-50px;
}

body::after{
    bottom:-50px;
    right:-50px;
    animation-delay:3s;
}

@keyframes move{
    from{ transform:translate(0,0); }
    to{ transform:translate(80px,80px); }
}

/* ===== CARD ENTRY ===== */
.card{
    animation:popUp 0.8s ease;
    position:relative;
    overflow:hidden;
}

@keyframes popUp{
    from{
        opacity:0;
        transform:scale(0.8);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

/* ===== INPUT FLOAT LABEL ===== */
.input-group{
    position:relative;
}

.input-group input{
    padding:14px 12px 14px 38px;
}

.input-group label{
    position:absolute;
    left:38px;
    top:50%;
    transform:translateY(-50%);
    font-size:13px;
    color:#777;
    pointer-events:none;
    transition:0.3s;
    background:white;
    padding:0 5px;
}

.input-group input:focus + label,
.input-group input:valid + label{
    top:-8px;
    font-size:11px;
    color:#2e7d32;
}

/* ===== INPUT GLOW EFFECT ===== */
.input-group input:focus{
    border-color:#43a047;
    box-shadow:0 0 10px rgba(67,160,71,0.4);
}

/* ===== BUTTON RIPPLE ===== */
button{
    position:relative;
    overflow:hidden;
}

button::after{
    content:'';
    position:absolute;
    width:0;
    height:0;
    background:rgba(255,255,255,0.4);
    border-radius:50%;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    transition:0.5s;
}

button:active::after{
    width:200px;
    height:200px;
}

/* ===== HOVER FLOAT ===== */
.card:hover{
    transform:translateY(-5px);
    transition:0.4s;
}

/* ===== LOGO ANIMATION ===== */
.logo{
    animation:spinGlow 4s infinite linear;
}

@keyframes spinGlow{
    0%{ transform:rotate(0deg); }
    100%{ transform:rotate(360deg); }
}
.input-group{
    position:relative;
    margin-bottom:18px;
}

/* INPUT */
.input-group input{
    width:100%;
    padding:14px 40px 14px 12px;
    border-radius:10px;
    border:1px solid #ccc;
    font-size:14px;
    outline:none;
    transition:0.3s;
}

/* LABEL */
.input-group label{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    background:white;
    padding:0 5px;
    color:#777;
    font-size:13px;
    pointer-events:none;
    transition:0.3s;
}

/* FLOAT EFFECT */
.input-group input:focus + label,
.input-group input:valid + label{
    top:-8px;
    font-size:11px;
    color:#2e7d32;
}

/* ICON */
.input-group i{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    color:#777;
    transition:0.3s;
}

/* INPUT FOCUS EFFECT */
.input-group input:focus{
    border-color:#43a047;
    box-shadow:0 0 10px rgba(67,160,71,0.3);
}

/* ICON ANIMATION */
.input-group input:focus ~ i{
    color:#2e7d32;
    transform:translateY(-50%) scale(1.2);
}
.input-group{
    margin-bottom:20px;
}
.input-group input:focus + label,
.input-group input:valid + label{
    top:-8px;
    font-size:11px;
    color:#2e7d32;
}
</style>
</head>

<body>

<div class="card">
    <div class="logo">🌾</div>
    <h2>Farmer Registration <br>(விவசாயி பதிவு)</h2>

    <?php if(!empty($message)){ ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

  <form method="post">

    <div class="input-group">
        <i class="fa fa-user"></i>
        <input type="text" name="name" required>
        <label>👤 Full Name (முழுப் பெயர்)</label>
    </div>

    <div class="input-group">
        <i class="fa fa-envelope"></i>
        <input type="email" name="email" required>
        <label>📧 Email Address (மின்னஞ்சல்)</label>
    </div>

    <div class="input-group">
        <i class="fa fa-phone"></i>
        <input type="text"
               name="phone"
               pattern="[6-9]{1}[0-9]{9}"
               title="Enter valid 10 digit mobile number"
               required>
        <label>📱 Phone Number (மொபைல் எண்)</label>
    </div>

    <div class="input-group">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" required>
        <label>🔒 Password (கடவுச்சொல்)</label>
    </div>

    <div class="input-group">
        <i class="fa fa-location-dot"></i>
        <input type="text" name="village" required>
        <label>📍 Village (கிராமம்)</label>
    </div>

    <div class="input-group">
        <i class="fa fa-map"></i>
        <input type="text" name="district" required>
        <label>🗺 District (மாவட்டம்)</label>
    </div>

    <button type="submit" name="register">
        Register (பதிவு செய்ய)
    </button>

</form>

    <div class="links">
        Already registered? <a href="login.php">Login</a>
    </div>

    <a href="home.php" class="back-btn">⬅ Back to Home</a>

</div>

</body>
</html>  