<?php
$conn = new mysqli("localhost", "root", "", "agrivibes_db");
if ($conn->connect_error) {
    die("Database error: " . $conn->connect_error);
}

$message = "";

/* ================= ADD FARMER ================= */
if (isset($_POST['add'])) {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $village  = trim($_POST['village']);
    $district = trim($_POST['district']);

    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($village) || empty($district)) {
        $message = "All fields are required!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid Email Format!";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone must be 10 digits!";
    }
    elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters!";
    }
    else {

        // CHECK DUPLICATE EMAIL OR PHONE
        $check = $conn->prepare("SELECT id FROM farmers WHERE email=? OR phone=?");
        $check->bind_param("ss", $email, $phone);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email or Phone already exists!";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO farmers 
            (name, email, phone, password, village, district) 
            VALUES (?, ?, ?, ?, ?, ?)");

            $stmt->bind_param("ssssss", $name, $email, $phone, $hashedPassword, $village, $district);

            if ($stmt->execute()) {
                header("Location: manage_farmers.php");
                exit();
            } else {
                $message = "Insert Failed!";
            }
        }
    }
}

/* ================= DELETE FARMER ================= */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM farmers WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: manage_farmers.php");
            exit();
        } else {
            $message = "Delete Failed!";
        }
    }
}

/* ================= PAGINATION ================= */
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = ($page < 1) ? 1 : $page;

$offset = ($page - 1) * $limit;

/* TOTAL RECORDS */
$totalResult = $conn->query("SELECT COUNT(*) as total FROM farmers");
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];

$totalPages = ceil($totalRecords / $limit);

/* FETCH DATA WITH LIMIT */
$limit  = (int)$limit;
$offset = (int)$offset;

$farmers = $conn->query("SELECT * FROM farmers ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Farmers</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{box-sizing:border-box}

body{
margin:0;
font-family:'Segoe UI',sans-serif;
background:linear-gradient(-45deg,#dcedc8,#e8f5e9,#f1f8e9,#e0f2f1);
background-size:400% 400%;
animation:bgMove 12s ease infinite;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

/* HEADER */
.header{
background:rgba(27,94,32,0.9);
backdrop-filter:blur(10px);
color:#fff;
padding:18px 22px;
font-size:22px;
font-weight:600;
display:flex;
align-items:center;
gap:16px;
box-shadow:0 8px 25px rgba(0,0,0,.3);
animation:slideDown .6s ease;
}

@keyframes slideDown{
from{transform:translateY(-60px);opacity:0}
to{transform:translateY(0);opacity:1}
}

.back-btn{
color:white;
text-decoration:none;
font-size:24px;
transition:.3s;
}
.back-btn:hover{
transform:scale(1.2);
}

/* CARD */
.box{
background:rgba(255,255,255,0.85);
backdrop-filter:blur(15px);
padding:25px;
margin:25px auto;
width:95%;
max-width:1050px;
border-radius:20px;
box-shadow:0 20px 50px rgba(0,0,0,.2);
animation:fadeUp .8s ease;
transition:.4s;
}

.box:hover{
transform:translateY(-6px) scale(1.01);
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(40px)}
to{opacity:1;transform:none}
}

h2{
color:#1b5e20;
margin-top:0;
}

/* FORM GRID */
.form-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:16px;
margin-top:15px;
}

/* INPUT BOX */
.input-box{
position:relative;
}

.input-box i{
position:absolute;
left:12px;
top:50%;
transform:translateY(-50%);
color:#2e7d32;
transition:.3s;
}

/* INPUT */
input{
width:100%;
padding:12px 12px 12px 40px;
border:1px solid #c8e6c9;
border-radius:12px;
font-size:14px;
transition:.3s;
background:#fff;
}

/* INPUT EFFECT */
input:focus{
outline:none;
border-color:#2e7d32;
box-shadow:0 0 10px rgba(46,125,50,0.3);
transform:scale(1.02);
}

input:focus + i{
color:#1b5e20;
}

/* BUTTON */
button{
margin-top:18px;
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
border:none;
padding:12px 28px;
border-radius:30px;
cursor:pointer;
font-weight:600;
transition:.3s;
position:relative;
overflow:hidden;
}

button:hover{
transform:scale(1.08);
box-shadow:0 10px 25px rgba(0,0,0,.3);
}

/* BUTTON SHINE */
button::before{
content:"";
position:absolute;
top:0;
left:-100%;
width:100%;
height:100%;
background:linear-gradient(120deg,transparent,rgba(255,255,255,0.6),transparent);
transition:.5s;
}
button:hover::before{
left:100%;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
border-radius:15px;
overflow:hidden;
}

th{
background:linear-gradient(135deg,#2e7d32,#43a047);
color:white;
padding:14px;
font-size:15px;
}

td{
padding:13px;
border-bottom:1px solid #eee;
text-align:center;
transition:.3s;
}

tr{
background:#fff;
transition:.3s;
}

tr:hover{
background:#e8f5e9;
transform:scale(1.01);
}

/* BADGE */
.badge{
background:linear-gradient(135deg,#c8e6c9,#e8f5e9);
color:#1b5e20;
padding:6px 14px;
border-radius:20px;
font-weight:600;
display:inline-block;
transition:.3s;
}

.badge:hover{
transform:scale(1.1);
}

/* DELETE BUTTON */
.del{
background:linear-gradient(135deg,#d32f2f,#ef5350);
color:white;
padding:8px 18px;
text-decoration:none;
border-radius:25px;
font-size:14px;
font-weight:600;
transition:.3s;
display:inline-block;
}

.del:hover{
transform:scale(1.1);
box-shadow:0 8px 18px rgba(0,0,0,.3);
}

/* ERROR MESSAGE */
.error{
background:#ffebee;
color:#c62828;
padding:10px;
border-radius:8px;
margin-bottom:10px;
font-weight:bold;
animation:fadeUp .5s ease;
}

/* MOBILE */
@media(max-width:768px){
.box{margin:15px}
}
/* PAGINATION */
.pagination{
    margin-top:20px;
    text-align:center;
}

.pagination a{
    display:inline-block;
    margin:5px;
    padding:8px 14px;
    text-decoration:none;
    border-radius:8px;
    background:#e8f5e9;
    color:#1b5e20;
    font-weight:600;
    transition:.3s;
}

.pagination a:hover{
    background:#2e7d32;
    color:#fff;
    transform:scale(1.1);
}

.pagination a.active{
    background:#1b5e20;
    color:#fff;
}
</style>
</head>

<body>

<div class="header">
<a href="admin_dashboard.php" class="back-btn">
<i class="fa-solid fa-arrow-left"></i>
</a>
👨‍🌾 AgriVibes – Manage Farmers
</div>

<div class="box">
<h2>➕ Add New Farmer</h2>

<?php if($message != ""): ?>
<p class="error"><?= $message ?></p>
<?php endif; ?>

<form method="post">
<div class="form-grid">

<div class="input-box">
<i class="fa fa-user"></i>
<input type="text" name="name" placeholder="Farmer Name" required>
</div>

<div class="input-box">
<i class="fa fa-envelope"></i>
<input type="email" name="email" placeholder="Email" required>
</div>

<div class="input-box">
<i class="fa fa-phone"></i>
<input type="text" name="phone" placeholder="Phone (10 digits)" required>
</div>

<div class="input-box">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<div class="input-box">
<i class="fa fa-location-dot"></i>
<input type="text" name="village" placeholder="Village" required>
</div>

<div class="input-box">
<i class="fa fa-map"></i>
<input type="text" name="district" placeholder="District" required>
</div>

</div>

<button type="submit" name="add">Add Farmer</button>
</form>
</div>

<div class="box">
<h2>📋 Registered Farmers</h2>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Village</th>
<th>District</th>
<th>Action</th>
</tr>

<?php while($row = $farmers->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><span class="badge"><?= htmlspecialchars($row['phone']) ?></span></td>
<td><?= htmlspecialchars($row['village']) ?></td>
<td><?= htmlspecialchars($row['district']) ?></td>
<td>
<a class="del"
href="manage_farmers.php?delete=<?= $row['id'] ?>"
onclick="return confirm('Delete this farmer?')">
Delete
</a>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>
<!-- PAGINATION -->
<div class="pagination">

<?php if($page > 1): ?>
<a href="?page=<?= $page-1 ?>">⬅ Prev</a>
<?php endif; ?>

<?php for($i = 1; $i <= $totalPages; $i++): ?>
<a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
    <?= $i ?>
</a>
<?php endfor; ?>

<?php if($page < $totalPages): ?>
<a href="?page=<?= $page+1 ?>">Next ➡</a>
<?php endif; ?>

</div>

</body>
</html>