
<?php
include 'db.php';

if(isset($_POST['reset'])){

    $email = $_POST['email'];
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // check email exists
    $check = $conn->query("SELECT * FROM farmers WHERE email='$email'");

    if($check->num_rows > 0){
        $conn->query("UPDATE farmers SET password='$newpass' WHERE email='$email'");
        echo "<script>alert('Password Updated Successfully'); window.location='login.php';</script>";
    }else{
        echo "<script>alert('Email not found');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot Password | AgriVibes</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* MAIN CARD */
.card{
    width:100%;
    max-width:420px;
    background:white;
    border-radius:16px;
    padding:30px 25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
}

/* TITLE */
.card h2{
    margin-bottom:10px;
    color:#1b5e20;
    font-size:24px;
}
.card p{
    color:#4e7c50;
    font-size:14px;
    margin-bottom:20px;
}

/* INPUTS */
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #c8e6c9;
    border-radius:8px;
    font-size:15px;
}
input:focus{
    outline:none;
    border-color:#2e7d32;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    margin-top:10px;
    background:#2e7d32;
    border:none;
    border-radius:8px;
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}
button:hover{
    background:#1b5e20;
}

/* LINK */
.back{
    display:block;
    margin-top:15px;
    text-decoration:none;
    color:#2e7d32;
    font-weight:600;
}
.back:hover{
    text-decoration:underline;
}

/* ICON */
.icon{
    font-size:40px;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="card">
    <div class="icon">🔐</div>
    <h2>Reset Password</h2>
    <p>Enter your registered email and new password</p>

    <form method="post">
        <input type="email" name="email" placeholder="Registered Email" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <button name="reset">Update Password</button>
    </form>

    <a href="login.php" class="back">← Back to Login</a>
</div>

</body>
</html>
