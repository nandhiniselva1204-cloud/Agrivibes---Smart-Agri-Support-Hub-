<?php
session_start();
if(!isset($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","agrivibes_db");
if(!$conn){ die("DB Connection Failed"); }

/* ================= AUTO EXPIRE (SYSTEM CONTROLLED) ================= */
mysqli_query($conn,"
UPDATE government_schemes 
SET status='Expired' 
WHERE last_date IS NOT NULL 
AND last_date < CURDATE()
");

/* ================= FARMER DISTRICT ================= */
$farmer_district = $_SESSION['farmer_district'] ?? '';

/* ================= FILTERS ================= */
$search   = isset($_GET['search']) ? mysqli_real_escape_string($conn,$_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn,$_GET['category']) : '';
$type     = isset($_GET['type']) ? mysqli_real_escape_string($conn,$_GET['type']) : '';

/* ================= BASE QUERY ================= */
$query = "SELECT * FROM government_schemes 
WHERE status='Active'
AND (last_date IS NULL OR last_date >= CURDATE())";

/* District Based Filtering */
if(!empty($farmer_district)){
    $query .= " AND (district='$farmer_district' OR district IS NULL OR district='')";
}

/* Search Filter */
if(!empty($search)){
    $query .= " AND scheme_name LIKE '%$search%'";
}

/* Category Filter */
if(!empty($category)){
    $query .= " AND category='$category'";
}

/* Type Filter */
if(!empty($type)){
    $query .= " AND scheme_type='$type'";
}

$query .= " ORDER BY created_at DESC";

$result = mysqli_query($conn,$query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Government Schemes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#e8f5e9,#ffffff,#c8e6c9);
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

/* TITLE */
.page-title{
    font-weight:700;
    color:#1b5e20;
    animation:fadeDown 0.8s ease;
}

/* FILTER CARD */
.filter-card{
    border-radius:18px;
    border:1px solid #c8e6c9;
    animation:fadeUp 0.8s ease;
    backdrop-filter:blur(8px);
}

/* SCHEME CARD */
.scheme-card{
    border-radius:20px;
    border:none;
    overflow:hidden;
    transition:0.4s;
    animation:fadeUp 0.8s ease;
}

.scheme-card:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow:0 15px 35px rgba(0,100,0,0.25);
}

/* IMAGE */
.scheme-img{
    height:200px;
    object-fit:cover;
    transition:0.4s;
}

.scheme-card:hover .scheme-img{
    transform:scale(1.1);
}

/* BADGES */
.badge-green{
    background:#2e7d32;
    animation:fadeIn 1s ease;
}

.badge-lightgreen{
    background:#66bb6a;
}

/* BUTTON */
.btn-green{
    background:linear-gradient(90deg,#2e7d32,#43a047);
    color:white;
    border:none;
    transition:0.4s;
}

.btn-green:hover{
    transform:scale(1.08);
    box-shadow:0 8px 20px rgba(46,125,50,0.4);
}

/* VIEW BUTTON */
.btn-outline-success{
    transition:0.3s;
}

.btn-outline-success:hover{
    transform:scale(1.05);
}

/* ALERT */
.alert{
    animation:fadeIn 0.8s ease;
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
}</style>
</head>

<body>

<div class="container py-5">

<a href="dashboard.php" class="btn btn-secondary mb-4">← Back</a>

<h2 class="text-center mb-5 page-title">
🌾 Government Schemes for Farmers | விவசாயிகளுக்கான அரசு திட்டங்கள்
</h2>

<!-- FILTER -->
<div class="card filter-card shadow-sm p-4 mb-5">
<form method="GET" class="row g-3">

<div class="col-md-4">
<input type="text" name="search" class="form-control"
placeholder="Search scheme... | திட்டம் தேடவும்"
value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-3">
<select name="category" class="form-select">
<option value="">All Category</option>
<option value="Subsidy" <?= ($category=='Subsidy')?'selected':'' ?>>Subsidy</option>
<option value="Loan" <?= ($category=='Loan')?'selected':'' ?>>Loan</option>
<option value="Insurance" <?= ($category=='Insurance')?'selected':'' ?>>Insurance</option>
</select>
</div>

<div class="col-md-3">
<select name="type" class="form-select">
<option value="">All Type</option>
<option value="Central" <?= ($type=='Central')?'selected':'' ?>>Central</option>
<option value="State" <?= ($type=='State')?'selected':'' ?>>State</option>
</select>
</div>

<div class="col-md-2 d-grid">
<button type="submit" class="btn btn-green">Filter</button>
</div>

</form>
</div>

<!-- SCHEMES -->
<div class="row">

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<div class="col-md-4 mb-4">
<div class="card scheme-card shadow h-100">

<?php if(!empty($row['scheme_image'])){ ?>
<img src="uploads/schemes/<?= htmlspecialchars($row['scheme_image']) ?>" 
class="scheme-img w-100">
<?php } ?>

<div class="card-body d-flex flex-column">

<h5 class="card-title text-success fw-bold">
<?= htmlspecialchars($row['scheme_name']) ?>
</h5>

<div class="mb-2">
<span class="badge badge-green"><?= htmlspecialchars($row['category']) ?></span>
<span class="badge badge-lightgreen"><?= htmlspecialchars($row['scheme_type']) ?></span>
</div>

<p class="small text-muted">
📍 District: <?= !empty($row['district']) ? htmlspecialchars($row['district']) : 'All Districts' ?>
</p>

<p class="small">
<?= substr(htmlspecialchars($row['description_en']),0,100) ?>...
</p>

<p class="small text-success fw-semibold">
🗓 Last Date: <?= !empty($row['last_date']) ? htmlspecialchars($row['last_date']) : 'Not Specified' ?>
</p>

<div class="mt-auto">

<a href="scheme_details.php?id=<?= $row['id'] ?>" 
class="btn btn-outline-success btn-sm w-100 mb-2">
View Details | விவரம்
</a>

<?php 
$isValid = (
    !empty($row['apply_link']) &&
    $row['status'] == 'Active' &&
    (empty($row['last_date']) || $row['last_date'] >= date("Y-m-d"))
);
?>

<?php if($isValid){ ?>
<a href="<?= htmlspecialchars($row['apply_link']) ?>" 
target="_blank" 
class="btn btn-green btn-sm w-100">
Apply Now |  விண்ணப்பிக்க
</a>
<?php } ?>

</div>

</div>
</div>
</div>

<?php
    }
}else{
    echo "<div class='alert alert-warning text-center'>No valid schemes available for your district.</div>";
}
?>

</div>
</div>

</body>
</html> 