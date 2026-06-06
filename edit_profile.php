
<?php
session_start();
include "db.php";

if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$name = $_SESSION['farmer'];

/* FETCH USER DATA */
$result = $conn->query("SELECT * FROM farmers WHERE name='$name' LIMIT 1");
$user = $result->fetch_assoc() ?: [];

/* SAFE VALUES */
$full_name = htmlspecialchars($user['name'] ?? "");
$email    = htmlspecialchars($user['email'] ?? "");
$phone    = htmlspecialchars($user['phone'] ?? "");
$village  = htmlspecialchars($user['village'] ?? "");
$district = htmlspecialchars($user['district'] ?? "");

$msg = "";
$type = "";

/* UPDATE PROFILE */
if(isset($_POST['save'])){
    $new_name     = $_POST['name'];
    $new_email    = $_POST['email'];
    $new_phone    = $_POST['phone'];
    $new_village  = $_POST['village'];
    $new_district = $_POST['district'];

    if($conn->query("UPDATE farmers SET 
        name='$new_name',
        email='$new_email',
        phone='$new_phone',
        village='$new_village',
        district='$new_district'
        WHERE name='$name'"))
    {
        $_SESSION['farmer'] = $new_name;
        $msg = "Profile updated successfully!";
        $type = "success";
    } else {
        $msg = "Failed to update profile!";
        $type = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Profile | AgriVibes</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
/* GLOBAL FIX */
*{
    box-sizing: border-box;
}

/* BODY */
body{
    margin:0;
    font-family: "Segoe UI", sans-serif;
    background: linear-gradient(135deg, #dcedc8, #a5d6a7);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

/* CARD */
.container{
    width:100%;
    max-width:400px;
    background:#fff;
    border-radius:25px;
    padding:30px 22px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

/* HEADER */
.profile-header{
    text-align:center;
    margin-bottom:25px;
}

.avatar{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#43a047;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:36px;
    margin:0 auto 15px;
}

.profile-header h2{
    margin:0;
    color:#2e7d32;
}

.profile-header p{
    margin:5px 0 0;
    color:#4caf50;
    font-size:14px;
}

/* MESSAGE */
.msg{
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
    font-weight:600;
    text-align:center;
}

.success{ background:#e8f5e9; color:#1b5e20; }
.error{ background:#ffebee; color:#c62828; }

/* FORM */
form{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.input-group{
    position:relative;
}

.input-group i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:#2e7d32;
}

.input-group input{
    width:100%;
    padding:12px 14px 12px 42px;
    border-radius:15px;
    border:1px solid #cddfc8;
    font-size:15px;
    outline:none;
}

.input-group input:focus{
    border-color:#2e7d32;
    box-shadow:0 0 5px rgba(46,125,50,0.3);
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:15px;
    background:#2e7d32;
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}

/* BACK LINK */
.back{
    display:block;
    margin-top:15px;
    text-align:center;
    text-decoration:none;
    color:#2e7d32;
    font-weight:600;
}

/* MOBILE */
@media(max-width:500px){
    .container{ max-width:90%; }
    .avatar{ width:70px; height:70px; font-size:30px; }
}
</style>
</head>

<body>
<div class="container">

    <div class="profile-header">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <h2>Edit Profile</h2>
        <p>Update your account info</p>
    </div>

    <?php if($msg!=""){ ?>
        <div class="msg <?php echo $type; ?>"><?php echo $msg; ?></div>
    <?php } ?>

    <form method="post">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="name" value="<?php echo $full_name; ?>" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" value="<?php echo $email; ?>" placeholder="Email" required>
        </div>

        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input type="text" name="phone" value="<?php echo $phone; ?>" placeholder="Phone" maxlength="10" pattern="\d{10}" required>
        </div>

        <div class="input-group">
            <i class="fas fa-home"></i>
            <input type="text" name="village" value="<?php echo $village; ?>" placeholder="Village" required>
        </div>

        <div class="input-group">
            <i class="fas fa-map-marker-alt"></i>
            <input type="text" name="district" value="<?php echo $district; ?>" placeholder="District" required>
        </div>

        <button name="save">Save Changes</button>
    </form>

    <a class="back" href="settings.php">← Back to Settings</a>

</div>
</body>
</html>
