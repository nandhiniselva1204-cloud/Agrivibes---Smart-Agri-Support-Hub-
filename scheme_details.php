<?php
session_start();
if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","agrivibes_db");
if(!$conn){ die("DB Connection Failed"); }

/* ================= AUTO EXPIRE ================= */
mysqli_query($conn,"
UPDATE government_schemes 
SET status='Expired' 
WHERE last_date IS NOT NULL 
AND last_date < CURDATE()
");

/* ================= VALIDATE ID ================= */
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: farmer_schemes.php");
    exit();
}

$id = intval($_GET['id']);

/* ================= FARMER DISTRICT ================= */
$farmer_district = $_SESSION['farmer_district'] ?? '';

/* ================= SECURE QUERY ================= */
$stmt = $conn->prepare("
SELECT * FROM government_schemes 
WHERE id=? 
AND status='Active'
AND (last_date IS NULL OR last_date >= CURDATE())
");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "<h3 class='text-center mt-5'>Scheme Not Available or Expired</h3>";
    exit();
}

$row = $result->fetch_assoc();

/* ================= DISTRICT CHECK ================= */
if(!empty($farmer_district) 
   && !empty($row['district']) 
   && $row['district'] != $farmer_district){
    echo "<h3 class='text-center mt-5'>This scheme is not available for your district.</h3>";
    exit();
}

/* ================= STATUS LOGIC ================= */
$status = $row['status'];

$statusColor = "secondary";
if($status == "Active") $statusColor = "success";
if($status == "Expired") $statusColor = "danger";
if($status == "Inactive") $statusColor = "warning";

/* ================= APPLY BUTTON VALIDATION ================= */
$isValidApply = (
    !empty($row['apply_link']) &&
    $row['status'] == 'Active' &&
    (empty($row['last_date']) || $row['last_date'] >= date("Y-m-d"))
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Scheme Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#e8f5e9,#ffffff,#c8e6c9);
    font-family:'Segoe UI';
    overflow-x:hidden;
}

/* ANIMATED BACKGROUND */
body::before{
    content:"";
    position:fixed;
    width:200%;
    height:200%;
    background:radial-gradient(circle,#a5d6a7 10%,transparent 10%);
    background-size:60px 60px;
    animation:bgMove 25s linear infinite;
    z-index:-1;
    opacity:0.3;
}

@keyframes bgMove{
    0%{transform:translate(0,0);}
    100%{transform:translate(-250px,-250px);}
}

/* CARD */
.card{
    border-radius:20px;
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(10px);
    animation:fadeUp 0.8s ease;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

/* TITLE */
h2{
    animation:fadeDown 0.8s ease;
}

/* IMAGE */
.scheme-img{
    height:350px;
    object-fit:cover;
    border-radius:15px;
    transition:0.5s;
}

.scheme-img:hover{
    transform:scale(1.05);
}

/* SECTION TITLES */
.section-title{
    font-weight:700;
    margin-top:20px;
    color:#2e7d32;
    position:relative;
}

.section-title::after{
    content:"";
    display:block;
    width:40px;
    height:3px;
    background:#2e7d32;
    margin-top:5px;
}

/* TEXT ANIMATION */
p{
    animation:fadeIn 1s ease;
}

/* BADGE */
.badge{
    font-size:14px;
    padding:6px 10px;
    border-radius:10px;
    animation:fadeIn 1s ease;
}

/* BUTTON */
.btn-success{
    background:linear-gradient(90deg,#2e7d32,#43a047);
    border:none;
    transition:0.4s;
}

.btn-success:hover{
    transform:scale(1.08);
    box-shadow:0 10px 25px rgba(46,125,50,0.4);
}

/* BACK BUTTON */
.btn-secondary{
    transition:0.3s;
}

.btn-secondary:hover{
    transform:scale(1.05);
}

/* ANIMATIONS */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes fadeDown{
    from{opacity:0; transform:translateY(-40px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}
</style>
</head>
<body>

<div class="container py-5">

<a href="farmer_schemes.php" class="btn btn-secondary mb-4">
← Back
</a>

<div class="card shadow p-4">

<h2 class="text-success mb-3">
<?= htmlspecialchars($row['scheme_name']) ?> | திட்டம்
</h2>

<?php if(!empty($row['scheme_image'])){ ?>
<img src="uploads/schemes/<?= htmlspecialchars($row['scheme_image']) ?>" 
class="scheme-img w-100 mb-4">
<?php } ?>

<div class="row">

<div class="col-md-6">
<p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
<p><strong>Type:</strong> <?= htmlspecialchars($row['scheme_type']) ?></p>
<p><strong>District:</strong> 
<?= !empty($row['district']) ? htmlspecialchars($row['district']) : 'All Districts' ?>
</p>
<p><strong>Target Audience:</strong> 
<?= !empty($row['target_audience']) ? htmlspecialchars($row['target_audience']) : 'All Farmers' ?>
</p>

<p><strong>Last Date:</strong> 
<?= !empty($row['last_date']) ? htmlspecialchars($row['last_date']) : 'Not Specified' ?>
</p>

<p>
<strong>Status:</strong> 
<span class="badge bg-<?= $statusColor ?>">
<?= htmlspecialchars($status) ?>
</span>
</p>

<p><strong>Apply Mode:</strong> <?= htmlspecialchars($row['apply_mode']) ?></p>

</div>

<div class="col-md-6">

<p class="section-title">Eligibility</p>
<p>
<?= !empty($row['eligibility']) 
    ? nl2br(htmlspecialchars($row['eligibility'])) 
    : 'Not Specified'; ?>
</p>

<p class="section-title">Required Documents</p>
<p>
<?= !empty($row['required_documents']) 
    ? nl2br(htmlspecialchars($row['required_documents'])) 
    : 'Not Specified'; ?>
</p>

<p class="section-title">Benefits</p>
<p>
<?= !empty($row['benefits']) 
    ? nl2br(htmlspecialchars($row['benefits'])) 
    : 'Not Specified'; ?>
</p>

</div>

</div>

<hr>

<h5>Description (English)</h5>
<p>
<?= !empty($row['description_en']) 
    ? nl2br(htmlspecialchars($row['description_en'])) 
    : 'No Description Available'; ?>
</p>

<?php if(!empty($row['description_ta'])){ ?>
<h5 class="mt-3">விவரம் (Tamil)</h5>
<p>
<?= nl2br(htmlspecialchars($row['description_ta'])) ?>
</p>
<?php } ?>

<hr>

<h5>Contact Information</h5>

<p><strong>Office Address:</strong><br>
<?= !empty($row['office_address']) 
    ? nl2br(htmlspecialchars($row['office_address'])) 
    : 'Not Available'; ?>
</p>

<p><strong>Contact Number:</strong> 
<?= !empty($row['contact_number']) 
    ? htmlspecialchars($row['contact_number']) 
    : 'Not Available'; ?>
</p>

<?php if($isValidApply){ ?>
<div class="mt-4">
<a href="<?= htmlspecialchars($row['apply_link']) ?>" 
target="_blank" 
class="btn btn-success btn-lg">
Apply NowApply Now | விண்ணப்பிக்க
</a>
</div>
<?php } ?>

</div>
</div>

</body>
</html>