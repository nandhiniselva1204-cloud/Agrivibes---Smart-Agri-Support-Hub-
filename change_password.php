
<?php
session_start();
include 'db.php';

if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$msg = "";
$type = "";

if(isset($_POST['change'])){
    $current = $_POST['currentpass'];
    $new = $_POST['newpass'];
    $confirm = $_POST['confirmpass'];

    $name = $_SESSION['farmer'];

    $res = $conn->query("SELECT password FROM farmers WHERE name='$name' LIMIT 1");
    $row = $res->fetch_assoc();

    if(!password_verify($current, $row['password'])){
        $msg = "Current password is incorrect";
        $type = "error";
    }
    elseif($new !== $confirm){
        $msg = "New password and confirm password do not match";
        $type = "error";
    }
    elseif(strlen($new) < 6){
        $msg = "Password must be at least 6 characters";
        $type = "error";
    }
    else{
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE farmers SET password='$hash' WHERE name='$name'");
        $msg = "Password updated successfully";
        $type = "success";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password | AgriVibes</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
    min-height:100vh;
}

/* TOP BAR */
.topbar{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:16px 22px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:20px;
    font-weight:600;
    box-shadow:0 4px 12px rgba(0,0,0,0.25);
}
.topbar a{
    color:white;
    text-decoration:none;
    font-size:24px;
}

/* FORM CARD */
.form-box{
    max-width:430px;
    margin:45px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.18);
}

/* TITLE */
.title{
    text-align:center;
    font-size:22px;
    font-weight:600;
    color:#1b5e20;
    margin-bottom:25px;
}

/* MESSAGE */
.msg{
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    text-align:center;
    font-weight:600;
}
.success{
    background:#e8f5e9;
    color:#1b5e20;
}
.error{
    background:#ffebee;
    color:#c62828;
}

/* INPUT */
.input-group{
    margin-bottom:14px;
}
.input-group label{
    font-size:13px;
    color:#33691e;
}
input{
    width:100%;
    padding:12px;
    border:1px solid #c8e6c9;
    border-radius:10px;
    font-size:15px;
    outline:none;
    margin-top:4px;
}
input:focus{
    border-color:#2e7d32;
}

/* BUTTON */
button{
    width:100%;
    background:linear-gradient(90deg,#2e7d32,#1b5e20);
    color:white;
    padding:14px;
    font-size:16px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    margin-top:10px;
}
button:hover{
    opacity:0.9;
}
</style>
</head>

<body>

<div class="topbar">
    <a href="settings.php">←</a>
    Change Password
</div>

<div class="form-box">
    <div class="title">🔐 Update Password</div>

    <?php if($msg!=""){ ?>
        <div class="msg <?php echo $type; ?>">
            <?php echo $msg; ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="input-group">
            <label>Current Password</label>
            <input type="password" name="currentpass" required>
        </div>

        <div class="input-group">
            <label>New Password</label>
            <input type="password" name="newpass" required>
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" name="confirmpass" required>
        </div>

        <button name="change">Update Password</button>
    </form>
</div>

</body>
</html>

<?php
session_start();
include 'db.php';

if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$msg = "";
$type = "";

if(isset($_POST['change'])){
    $current = $_POST['currentpass'];
    $new = $_POST['newpass'];
    $confirm = $_POST['confirmpass'];

    $name = $_SESSION['farmer'];

    $res = $conn->query("SELECT password FROM farmers WHERE name='$name' LIMIT 1");
    $row = $res->fetch_assoc();

    if(!password_verify($current, $row['password'])){
        $msg = "Current password is incorrect";
        $type = "error";
    }
    elseif($new !== $confirm){
        $msg = "New password and confirm password do not match";
        $type = "error";
    }
    elseif(strlen($new) < 6){
        $msg = "Password must be at least 6 characters";
        $type = "error";
    }
    else{
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE farmers SET password='$hash' WHERE name='$name'");
        $msg = "Password updated successfully";
        $type = "success";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password | AgriVibes</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
    min-height:100vh;
}

/* TOP BAR */
.topbar{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:16px 22px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:20px;
    font-weight:600;
    box-shadow:0 4px 12px rgba(0,0,0,0.25);
}
.topbar a{
    color:white;
    text-decoration:none;
    font-size:24px;
}

/* FORM CARD */
.form-box{
    max-width:430px;
    margin:45px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.18);
}

/* TITLE */
.title{
    text-align:center;
    font-size:22px;
    font-weight:600;
    color:#1b5e20;
    margin-bottom:25px;
}

/* MESSAGE */
.msg{
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    text-align:center;
    font-weight:600;
}
.success{
    background:#e8f5e9;
    color:#1b5e20;
}
.error{
    background:#ffebee;
    color:#c62828;
}

/* INPUT */
.input-group{
    margin-bottom:14px;
}
.input-group label{
    font-size:13px;
    color:#33691e;
}
input{
    width:100%;
    padding:12px;
    border:1px solid #c8e6c9;
    border-radius:10px;
    font-size:15px;
    outline:none;
    margin-top:4px;
}
input:focus{
    border-color:#2e7d32;
}

/* BUTTON */
button{
    width:100%;
    background:linear-gradient(90deg,#2e7d32,#1b5e20);
    color:white;
    padding:14px;
    font-size:16px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    margin-top:10px;
}
button:hover{
    opacity:0.9;
}
</style>
</head>

<body>

<div class="topbar">
    <a href="settings.php">←</a>
    Change Password
</div>

<div class="form-box">
    <div class="title">🔐 Update Password</div>

    <?php if($msg!=""){ ?>
        <div class="msg <?php echo $type; ?>">
            <?php echo $msg; ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="input-group">
            <label>Current Password</label>
            <input type="password" name="currentpass" required>
        </div>

        <div class="input-group">
            <label>New Password</label>
            <input type="password" name="newpass" required>
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" name="confirmpass" required>
        </div>

        <button name="change">Update Password</button>
    </form>
</div>

</body>
</html>

<?php
session_start();
include 'db.php';

if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$msg = "";
$type = "";

if(isset($_POST['change'])){
    $current = $_POST['currentpass'];
    $new = $_POST['newpass'];
    $confirm = $_POST['confirmpass'];

    $name = $_SESSION['farmer'];

    $res = $conn->query("SELECT password FROM farmers WHERE name='$name' LIMIT 1");
    $row = $res->fetch_assoc();

    if(!password_verify($current, $row['password'])){
        $msg = "Current password is incorrect";
        $type = "error";
    }
    elseif($new !== $confirm){
        $msg = "New password and confirm password do not match";
        $type = "error";
    }
    elseif(strlen($new) < 6){
        $msg = "Password must be at least 6 characters";
        $type = "error";
    }
    else{
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE farmers SET password='$hash' WHERE name='$name'");
        $msg = "Password updated successfully";
        $type = "success";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password | AgriVibes</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
    min-height:100vh;
}

/* TOP BAR */
.topbar{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:16px 22px;
    display:flex;
    align-items:center;
    gap:12px;
    font-size:20px;
    font-weight:600;
    box-shadow:0 4px 12px rgba(0,0,0,0.25);
}
.topbar a{
    color:white;
    text-decoration:none;
    font-size:24px;
}

/* FORM CARD */
.form-box{
    max-width:430px;
    margin:45px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.18);
}

/* TITLE */
.title{
    text-align:center;
    font-size:22px;
    font-weight:600;
    color:#1b5e20;
    margin-bottom:25px;
}

/* MESSAGE */
.msg{
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    text-align:center;
    font-weight:600;
}
.success{
    background:#e8f5e9;
    color:#1b5e20;
}
.error{
    background:#ffebee;
    color:#c62828;
}

/* INPUT */
.input-group{
    margin-bottom:14px;
}
.input-group label{
    font-size:13px;
    color:#33691e;
}
input{
    width:100%;
    padding:12px;
    border:1px solid #c8e6c9;
    border-radius:10px;
    font-size:15px;
    outline:none;
    margin-top:4px;
}
input:focus{
    border-color:#2e7d32;
}

/* BUTTON */
button{
    width:100%;
    background:linear-gradient(90deg,#2e7d32,#1b5e20);
    color:white;
    padding:14px;
    font-size:16px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    margin-top:10px;
}
button:hover{
    opacity:0.9;
}
</style>
</head>

<body>

<div class="topbar">
    <a href="settings.php">←</a>
    Change Password
</div>

<div class="form-box">
    <div class="title">🔐 Update Password</div>

    <?php if($msg!=""){ ?>
        <div class="msg <?php echo $type; ?>">
            <?php echo $msg; ?>
        </div>
    <?php } ?>

    <form method="post">
        <div class="input-group">
            <label>Current Password</label>
            <input type="password" name="currentpass" required>
        </div>

        <div class="input-group">
            <label>New Password</label>
            <input type="password" name="newpass" required>
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" name="confirmpass" required>
        </div>

        <button name="change">Update Password</button>
    </form>
</div>

</body>
</html>
