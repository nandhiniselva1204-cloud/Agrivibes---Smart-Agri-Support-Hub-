<?php
session_start();
include 'db.php';

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Secure prepared statement
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();

        // If you are using plain password in DB (NOT recommended)
        // if($password === $row['password'])

        // Recommended secure way (if password stored using password_hash)
        if($password === $row['password'])                                                                                                                                                                                                                                                                                                                                                                                                                                                                             {
            $_SESSION['admin'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "Admin account not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login | AgriVibes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#1b5e20,#00c853,#66bb6a);
    overflow:hidden;
}

/* ANIMATED BACKGROUND */
body::before{
    content:'';
    position:absolute;
    width:500px;
    height:500px;
    background:rgba(255,255,255,0.1);
    border-radius:50%;
    top:-150px;
    left:-150px;
    animation:float 6s ease-in-out infinite;
}

body::after{
    content:'';
    position:absolute;
    width:400px;
    height:400px;
    background:rgba(255,255,255,0.1);
    border-radius:50%;
    bottom:-120px;
    right:-120px;
    animation:float 8s ease-in-out infinite;
}

/* FLOAT ANIMATION */
@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(30px);}
}

/* CARD */
.login-card{
    width:380px;
    padding:40px 35px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(18px);
    border-radius:25px;
    box-shadow:0 25px 50px rgba(0,0,0,0.3);
    text-align:center;
    color:white;
    position:relative;
    z-index:2;
    animation:fadeUp 0.8s ease;
}

/* TITLE */
.login-card h2{
    font-size:26px;
    margin-bottom:8px;
    animation:fadeIn 1s ease;
}

.login-card p{
    font-size:14px;
    margin-bottom:25px;
    opacity:0.9;
}

/* INPUT */
.login-card input{
    width:100%;
    padding:13px;
    margin-bottom:15px;
    border:none;
    border-radius:12px;
    font-size:14px;
    outline:none;
    transition:0.3s;
}

.login-card input:focus{
    transform:scale(1.05);
    box-shadow:0 0 12px rgba(255,255,255,0.6);
}

/* BUTTON */
.login-card button{
    width:100%;
    padding:13px;
    border:none;
    border-radius:12px;
    background:white;
    color:#1b5e20;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.login-card button:hover{
    background:#e8f5e9;
    transform:scale(1.08);
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* BACK BUTTON */
.back-btn{
    margin-top:15px;
    display:inline-block;
    text-decoration:none;
    color:white;
    font-size:13px;
    opacity:0.9;
    transition:0.3s;
}

.back-btn:hover{
    opacity:1;
    transform:translateX(-5px);
    text-decoration:underline;
}

/* ERROR */
.error{
    background:rgba(255,0,0,0.2);
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:13px;
    animation:shake 0.4s;
}

/* FOOTER */
.footer{
    margin-top:20px;
    font-size:12px;
    opacity:0.8;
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

@keyframes shake{
    0%,100%{transform:translateX(0);}
    25%{transform:translateX(-5px);}
    75%{transform:translateX(5px);}
}
</style>
</head>

<body>

<div class="login-card">

    <h2>🔐 Admin Login</h2>
<p>AgriVibes Administration Panel | நிர்வாக பகுதி</p>

    <?php if(!empty($error)){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post">
        <input type="text" name="username" placeholder="Username | பயனர் பெயர்" required>
<input type="password" name="password" placeholder="Password | கடவுச்சொல்" required>
       <button type="submit" name="login">🚀 Login</button>
    </form>

    <!-- Back to Home -->
    <a href="home.php" class="back-btn">⬅ Back to Home</a>

    <div class="footer">
        © <?php echo date("Y"); ?> AgriVibes
    </div>

</div>

</body>
</html>   