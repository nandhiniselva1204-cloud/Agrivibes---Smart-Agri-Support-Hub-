<?php
session_start();
$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

/* ================= ADD EQUIPMENT ================= */
if(isset($_POST['add_equipment'])){

    $name = $conn->real_escape_string($_POST['equipment_name']);
    $price = (int)$_POST['rent_per_day'];
    $location = $conn->real_escape_string($_POST['location']);
    $owner_id = (int)$_POST['owner_id'];

    $owner_data = $conn->query("SELECT phone FROM farmers WHERE id=$owner_id");
    $owner_row = $owner_data ? $owner_data->fetch_assoc() : null;
    $contact_no = $owner_row['phone'] ?? '';

    $image = "";
    if(!empty($_FILES['image']['name'])){
        $uploadPath = "uploads/equipment/";

if(!is_dir($uploadPath)){
    mkdir($uploadPath,0777,true);
}

$image = time()."_".basename($_FILES['image']['name']);
move_uploaded_file($_FILES['image']['tmp_name'],$uploadPath.$image);
    }

    $conn->query("INSERT INTO equipment 
    (equipment_name,rent_per_day,location,owner_id,image,contact_no,availability)
    VALUES('$name',$price,'$location',$owner_id,'$image','$contact_no','Available')");

    header("Location: admin_manage_equipment.php");
    exit();
}

/* ================= DELETE ================= */
if(isset($_GET['delete'])){
    $delete_id = (int)$_GET['delete'];

    $img = $conn->query("SELECT image FROM equipment WHERE id=$delete_id")->fetch_assoc();
    if($img && !empty($img['image']) && file_exists("uploads/".$img['image'])){
        unlink("uploads/".$img['image']);
    }

    $conn->query("DELETE FROM equipment WHERE id=$delete_id");
    header("Location: admin_manage_equipment.php");
    exit();
}

/* ================= FILTER ================= */
$search = $_GET['search'] ?? '';
$filter_availability = $_GET['availability'] ?? '';
$filter_owner = $_GET['owner'] ?? '';

$where = "WHERE 1";

if($search != ""){
    $search = $conn->real_escape_string($search);
    $where .= " AND e.equipment_name LIKE '%$search%'";
}
if($filter_availability != ""){
    $filter_availability = $conn->real_escape_string($filter_availability);
    $where .= " AND e.availability='$filter_availability'";
}
if($filter_owner != ""){
    $where .= " AND e.owner_id=".(int)$filter_owner;
}

/* ================= PAGINATION ================= */
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$start = ($page-1)*$limit;

$totalData = $conn->query("SELECT COUNT(*) as total FROM equipment e $where");
$total = $totalData->fetch_assoc()['total'] ?? 0;
$total_pages = ceil($total/$limit);
/* ================= BOOKINGS PAGINATION ================= */
$booking_limit = 5;
$booking_page = isset($_GET['bpage']) ? (int)$_GET['bpage'] : 1;
if($booking_page < 1) $booking_page = 1;

$booking_start = ($booking_page - 1) * $booking_limit;

/* Count total bookings */
$totalBookingData = $conn->query("SELECT COUNT(*) as total FROM equipment_bookings");
$total_bookings = $totalBookingData->fetch_assoc()['total'] ?? 0;
$total_booking_pages = ceil($total_bookings / $booking_limit);

/* Bookings Query with LIMIT */
$bookings = $conn->query("
SELECT eb.*, e.equipment_name, 
       f1.name as renter_name, 
       f2.name as owner_name
FROM equipment_bookings eb
JOIN equipment e ON eb.equipment_id=e.id
JOIN farmers f1 ON eb.renter_id=f1.id
JOIN farmers f2 ON e.owner_id=f2.id
ORDER BY eb.booked_at DESC
LIMIT $booking_start, $booking_limit
");

/* ================= EQUIPMENT QUERY ================= */
$equipment = $conn->query("
SELECT e.*, f.name as owner_name, f.phone as owner_phone
FROM equipment e
LEFT JOIN farmers f ON e.owner_id=f.id
$where
ORDER BY e.id DESC
LIMIT $start,$limit
");

/* ================= BOOKINGS ================= */
$bookings = $conn->query("
SELECT eb.*, e.equipment_name, f1.name as renter_name, f2.name as owner_name
FROM equipment_bookings eb
JOIN equipment e ON eb.equipment_id=e.id
JOIN farmers f1 ON eb.renter_id=f1.id
JOIN farmers f2 ON e.owner_id=f2.id
ORDER BY eb.booked_at DESC
LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Equipment</title>
<style>
/* GOOGLE FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#e8f5e9,#ffffff);
min-height:100vh;
}

/* HEADER */
.top-header{
background:linear-gradient(135deg,#1b5e20,#43a047);
padding:20px 5%;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.back-btn{
background:white;
color:#1b5e20;
padding:8px 18px;
border-radius:25px;
text-decoration:none;
font-weight:600;
transition:0.3s;
}

.back-btn:hover{
background:#c8e6c9;
transform:scale(1.05);
}

/* CONTAINER */
.container{
width:92%;
margin:30px auto;
}

/* CARD */
.section-card{
background:rgba(255,255,255,0.9);
backdrop-filter:blur(10px);
padding:25px;
border-radius:20px;
box-shadow:0 15px 40px rgba(0,0,0,0.1);
margin-bottom:30px;
animation:fadeUp 0.6s ease;
}

/* TITLE */
h2{
color:#1b5e20;
margin-bottom:15px;
}

/* FORM */
.add-form{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:15px;
}

.add-form input,.add-form select{
padding:12px;
border-radius:10px;
border:1px solid #c8e6c9;
transition:0.3s;
}

.add-form input:focus,.add-form select:focus{
outline:none;
border-color:#2e7d32;
box-shadow:0 0 8px rgba(46,125,50,0.3);
}

/* BUTTON */
.add-form button,
.filter-bar button{
padding:12px;
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
border:none;
border-radius:25px;
cursor:pointer;
transition:0.3s;
font-weight:600;
}

.add-form button:hover,
.filter-bar button:hover{
transform:scale(1.05);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* FILTER */
.filter-bar{
display:flex;
flex-wrap:wrap;
gap:10px;
}

.filter-bar input,.filter-bar select{
padding:10px;
border-radius:20px;
border:1px solid #ccc;
}

/* GRID */
.equipment-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(230px,1fr));
gap:20px;
}

/* CARD */
.equipment-card{
background:white;
border-radius:18px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
transition:0.4s;
}

.equipment-card:hover{
transform:translateY(-8px) scale(1.02);
box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

/* IMAGE BOX */
.img-box{
    height:200px;              /* important */
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f5f5f5;
    overflow:hidden;
}

/* IMAGE */
.img-box img{
    max-width:100%;
    max-height:100%;
    object-fit:contain;        /* show full image */
    transition:0.3s;
}

/* HOVER */
.img-box img:hover{
    transform:scale(1.05);     /* small zoom (not too much) */
}
.equipment-card{
    display:flex;
    flex-direction:column;
}

.card-body{
    flex:1;
}

/* CONTENT */
.card-body{
padding:15px;
}

.card-body h4{
color:#1b5e20;
margin-bottom:5px;
}

.price{
font-weight:bold;
color:#2e7d32;
}

/* STATUS BADGE */
.status{
display:inline-block;
margin-top:8px;
padding:5px 12px;
border-radius:20px;
font-size:12px;
color:white;
}

.Available{background:#43a047;}
.Booked{background:#e53935;}

/* DELETE BUTTON */
.delete-btn{
display:inline-block;
margin-top:10px;
padding:6px 14px;
background:linear-gradient(135deg,#e53935,#c62828);
color:white;
border-radius:20px;
text-decoration:none;
font-size:13px;
transition:0.3s;
}

.delete-btn:hover{
transform:scale(1.1);
}

/* PAGINATION */
.pagination{
text-align:center;
margin-top:20px;
}

.pagination a{
display:inline-block;
padding:8px 14px;
margin:5px;
background:#e0e0e0;
color:#333;
text-decoration:none;
border-radius:20px;
transition:0.3s;
}

.pagination a:hover{
background:#c8e6c9;
}

.pagination a.active{
background:#1b5e20;
color:white;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
border-radius:10px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

th{
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:white;
padding:12px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f1f8e9;
}

/* ANIMATION */
@keyframes fadeUp{
from{opacity:0; transform:translateY(30px);}
to{opacity:1; transform:translateY(0);}
}

/* MOBILE */
@media(max-width:768px){
.top-header{
flex-direction:column;
gap:10px;
text-align:center;
}

.equipment-card{
text-align:center;
}
}
</style>
</head>
<body>

<div class="top-header">
    <a href="admin_dashboard.php" class="back-btn">← Back</a>
    <strong>Admin Equipment Management</strong>
</div>

<div class="container">

<div class="section-card">
<h2>Add Equipment</h2>
<form method="POST" enctype="multipart/form-data" class="add-form">
<input type="text" name="equipment_name" placeholder="Equipment Name" required>
<input type="number" name="rent_per_day" placeholder="Price Per Day" required>
<input type="text" name="location" placeholder="Location" required>
<select name="owner_id" required>
<option value="">Select Owner</option>
<?php
$owners = $conn->query("SELECT * FROM farmers");
while($o=$owners->fetch_assoc()){
echo "<option value='{$o['id']}'>{$o['name']}</option>";
}
?>
</select>
<input type="file" name="image">
<button type="submit" name="add_equipment">Add Equipment</button>
</form>
</div>

<div class="section-card">
<form method="GET" class="filter-bar">
<input type="text" name="search" placeholder="Search Equipment">
<select name="availability">
<option value="">Availability</option>
<option value="Available">Available</option>
<option value="Booked">Booked</option>
</select>
<button type="submit">Filter</button>
</form>
</div>

<h2>Equipment List</h2>

<div class="equipment-grid">
<?php while($row=$equipment->fetch_assoc()): ?>
<div class="equipment-card">
<div class="img-box">
<?php
$imagePath="uploads/equipment/".$row['image'];
if(!empty($row['image']) && file_exists($imagePath)){
echo "<img src='$imagePath'>";
}else{
echo "<img src='https://via.placeholder.com/300x200?text=No+Image'>";
}
?>
</div>
<div class="card-body">
<h4><?= $row['equipment_name'] ?></h4>
<p class="price">₹<?= $row['rent_per_day'] ?> / day</p>
<p>Owner: <?= $row['owner_name'] ?></p>
<p>📍 <?= $row['location'] ?></p>
📞 <?php echo $row['owner_phone']; ?>
<span class="status <?= $row['availability'] ?>">
<?= $row['availability'] ?>
</span>
<br>
<a class="delete-btn" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</div>
</div>
<?php endwhile; ?>
</div>

<div class="pagination">
<?php for($i=1;$i<=$total_pages;$i++): ?>
<a href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>


<h2>Recent Bookings</h2>
<table>
<tr>
<th>Equipment</th>
<th>Owner</th>
<th>Renter</th>
<th>Start</th>
<th>End</th>
<th>Total</th>
<th>Status</th>
</tr>
<?php while($b=$bookings->fetch_assoc()): ?>
<tr>
<td><?= $b['equipment_name'] ?></td>
<td><?= $b['owner_name'] ?></td>
<td><?= $b['renter_name'] ?></td>
<td><?= $b['start_date'] ?></td>
<td><?= $b['end_date'] ?></td>
<td>₹<?= $b['total_amount'] ?></td>
<td><?= $b['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<div class="pagination">
<?php for($i=1; $i<=$total_booking_pages; $i++): ?>
<a href="?bpage=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</div>
</body>
</html>