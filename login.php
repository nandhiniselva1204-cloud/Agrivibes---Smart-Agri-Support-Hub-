<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

$message = "";
$message_type = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "All fields are required! (அனைத்து புலங்களும் அவசியம்)";
        $message_type = "error";
    } else {

        // Secure prepared statement
        $stmt = $conn->prepare("SELECT id, name, password FROM farmers WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {

                $_SESSION['farmer_id'] = $row['id'];
                $_SESSION['farmer'] = $row['name'];

                header("Location: dashboard.php");
                exit();

            } else {
                $message = "Wrong Password (தவறான கடவுச்சொல்)";
                $message_type = "error";
            }

        } else {
            $message = "Email not found (மின்னஞ்சல் கிடைக்கவில்லை)";
            $message_type = "error";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Farmer Login | AgriVibes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#c8e6c9,#f1f8e9);
}

/* CARD */
.card{
    width:380px;
    padding:30px;
    border-radius:18px;
    background:white;
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
    text-align:center;
    animation:fadeIn 0.6s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(25px);}
    to{opacity:1; transform:translateY(0);}
}

.logo{
    font-size:42px;
    color:#2e7d32;
}

.card h2{
    margin:10px 0 20px;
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
    margin-bottom:15px;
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
    box-shadow:0 8px 20px rgba(46,125,50,0.3);
}

/* LINKS */
.links{
    margin-top:18px;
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
/* ===== BACKGROUND FLOATING SHAPES ===== */
body::before, body::after{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    border-radius:50%;
    background:rgba(46,125,50,0.15);
    animation:floatMove 8s infinite alternate;
    z-index:0;
}

body::before{
    top:-60px;
    left:-60px;
}

body::after{
    bottom:-60px;
    right:-60px;
    animation-delay:3s;
}

@keyframes floatMove{
    from{ transform:translate(0,0); }
    to{ transform:translate(60px,60px); }
}

/* ===== CARD POP + FLOAT ===== */
.card{
    position:relative;
    z-index:1;
    animation:popUp 0.7s ease;
}

@keyframes popUp{
    from{
        opacity:0;
        transform:scale(0.85);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

.card:hover{
    transform:translateY(-6px);
    transition:0.4s;
}

/* ===== INPUT FOCUS GLOW ===== */
.input-group input:focus{
    border-color:#43a047;
    box-shadow:0 0 12px rgba(67,160,71,0.4);
}

/* ===== ICON ANIMATION ===== */
.input-group i{
    transition:0.3s;
}

.input-group input:focus ~ i{
    color:#2e7d32;
    transform:translateY(-50%) scale(1.2);
}

/* ===== BUTTON RIPPLE EFFECT ===== */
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

/* ===== LOGO PULSE ===== */
.logo{
    animation:pulse 2s infinite;
}

@keyframes pulse{
    0%{ transform:scale(1); }
    50%{ transform:scale(1.1); }
    100%{ transform:scale(1); }
}

/* ===== ERROR SHAKE ===== */
.error{
    animation:shake 0.4s;
}

@keyframes shake{
    0%{ transform:translateX(0); }
    25%{ transform:translateX(-5px); }
    50%{ transform:translateX(5px); }
    75%{ transform:translateX(-5px); }
    100%{ transform:translateX(0); }
}
</style>
</head>

<body>

<div class="card">
    <div class="logo">🌱</div>
    <h2>Farmer Login <br>(விவசாயி உள்நுழைவு)</h2>

    <?php if(!empty($message)){ ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="post">

        <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Email Address (மின்னஞ்சல்)" required>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password (கடவுச்சொல்)" required>
        </div>

        <button type="submit" name="login">Login (உள்நுழை)</button>
    </form>

    <div class="links">
        <p><a href="forgot_password.php">Forgot Password? (கடவுச்சொல் மறந்துவிட்டதா?)</a></p>
        <p>New Farmer? 
           <a href="register.php">Register (பதிவு செய்ய)</a>
        </p>
    </div>


</div>

</body>
</html> 