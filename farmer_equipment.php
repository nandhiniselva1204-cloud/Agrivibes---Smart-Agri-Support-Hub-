<?php
session_start();
if(!isset($_SESSION['farmer_id'])){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){ die("DB Error"); }

$farmer_id = $_SESSION['farmer_id'];


/* =====================================================
   ADD EQUIPMENT
===================================================== */
if(isset($_POST['add_equipment'])){

    $name = trim($_POST['equipment_name']);
    $rent = floatval($_POST['rent_per_day']);
    $location = trim($_POST['location']);

    if($rent > 0){

        $image="";
        if(!empty($_FILES['image']['name'])){
            $image = time()."_".basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'],"uploads/equipment/".$image);
        }

        $stmt=$conn->prepare("INSERT INTO equipment 
        (equipment_name,owner_id,rent_per_day,location,image)
        VALUES (?,?,?,?,?)");

       $stmt->bind_param("sidss",$name,$farmer_id,$rent,$location,$image);
        $stmt->execute();
    }

    header("Location: farmer_equipment.php");
    exit();
}


/* =====================================================
   DELETE EQUIPMENT (OWNER ONLY)
===================================================== */
if(isset($_GET['delete'])){

    $id=intval($_GET['delete']);

    $stmt=$conn->prepare("DELETE FROM equipment WHERE id=? AND owner_id=?");
    $stmt->bind_param("ii",$id,$farmer_id);
    $stmt->execute();

    header("Location: farmer_equipment.php");
    exit();
}


/* =====================================================
   BOOK EQUIPMENT
===================================================== */
if(isset($_POST['book'])){

    $equipment_id=intval($_POST['equipment_id']);
    $start=$_POST['start_date'];
    $end=$_POST['end_date'];

    if(strtotime($start) < strtotime($end) && strtotime($start) >= strtotime(date("Y-m-d"))){

        $stmt=$conn->prepare("SELECT rent_per_day,owner_id FROM equipment WHERE id=?");
        $stmt->bind_param("i",$equipment_id);
        $stmt->execute();
        $res=$stmt->get_result();
        $row=$res->fetch_assoc();

        if($row && $row['owner_id']!=$farmer_id){

            // Correct overlap check
            $check=$conn->prepare("
            SELECT id FROM equipment_bookings
            WHERE equipment_id=?
            AND status='Approved'
            AND NOT (end_date <= ? OR start_date >= ?)
            ");

            $check->bind_param("iss",$equipment_id,$start,$end);
            $check->execute();
            $over=$check->get_result();

            if($over->num_rows==0){

                $days=ceil((strtotime($end)-strtotime($start))/(60*60*24));
                $total=$days*$row['rent_per_day'];

                $insert=$conn->prepare("
                INSERT INTO equipment_bookings
                (equipment_id,renter_id,start_date,end_date,total_days,total_amount,status)
                VALUES (?,?,?,?,?,?,'Pending')");

                $insert->bind_param("iissid",
                $equipment_id,$farmer_id,$start,$end,$days,$total);

                $insert->execute();
            }
        }
    }

    header("Location: farmer_equipment.php");
    exit();
}


/* =====================================================
   OWNER APPROVE / REJECT
===================================================== */
if(isset($_GET['approve']) || isset($_GET['reject'])){

    $booking_id=intval($_GET['approve'] ?? $_GET['reject']);
    $status=isset($_GET['approve']) ? "Approved" : "Rejected";

    $stmt=$conn->prepare("
    UPDATE equipment_bookings eb
    JOIN equipment e ON eb.equipment_id=e.id
    SET eb.status=?
    WHERE eb.id=? AND e.owner_id=? AND eb.status='Pending'");

    $stmt->bind_param("sii",$status,$booking_id,$farmer_id);
    $stmt->execute();

    header("Location: farmer_equipment.php");
    exit();
}


/* =====================================================
   FETCH ALL EQUIPMENT
===================================================== */
$equipments=$conn->query("
SELECT e.*, f.name owner_name, f.phone owner_phone
FROM equipment e
LEFT JOIN farmers f ON e.owner_id=f.id
ORDER BY e.id DESC
");


/* OWNER BOOKINGS */
$ownerBookings=$conn->query("
SELECT eb.*,e.equipment_name,f.name renter_name
FROM equipment_bookings eb
JOIN equipment e ON eb.equipment_id=e.id
JOIN farmers f ON eb.renter_id=f.id
WHERE e.owner_id=$farmer_id
ORDER BY eb.id DESC
");


/* MY BOOKINGS */
$myBookings=$conn->query("
SELECT eb.*,e.equipment_name
FROM equipment_bookings eb
JOIN equipment e ON eb.equipment_id=e.id
WHERE eb.renter_id=$farmer_id
ORDER BY eb.id DESC
");

/* ================= PAGINATION ================= */
$limit = 4;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1) $page = 1;

$start = ($page - 1) * $limit;

/* TOTAL COUNT */
$totalData = $conn->query("SELECT COUNT(*) as total FROM equipment");
$total = $totalData->fetch_assoc()['total'];

$total_pages = ceil($total / $limit);

/* FETCH LIMITED DATA */
$equipments = $conn->query("
SELECT e.*, f.name owner_name, f.phone owner_phone
FROM equipment e
LEFT JOIN farmers f ON e.owner_id=f.id
ORDER BY e.id DESC
LIMIT $start, $limit
");

?>
<!DOCTYPE html>
<html>
<head>
<title>Farmer Equipment</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#ffffff,#c8e6c9);
    overflow-x:hidden;
}

/* BACKGROUND ANIMATION */
body::before{
    content:"";
    position:fixed;
    width:200%;
    height:200%;
    background:radial-gradient(circle,#a5d6a7 10%,transparent 10%);
    background-size:60px 60px;
    animation:bgMove 30s linear infinite;
    opacity:0.3;
    z-index:-1;
}

@keyframes bgMove{
    0%{transform:translate(0,0);}
    100%{transform:translate(-250px,-250px);}
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#1b5e20,#2e7d32,#43a047);
    padding:18px 40px;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 6px 25px rgba(0,0,0,0.2);
    animation:slideDown 0.7s ease;
}

@keyframes slideDown{
    from{transform:translateY(-100%);}
    to{transform:translateY(0);}
}

.back{
    background:#fff;
    color:#1b5e20;
    padding:8px 20px;
    border-radius:50px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.back:hover{
    transform:translateX(-5px);
    background:#c8e6c9;
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
}

/* SECTION */
.section{
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:20px;
    margin-bottom:40px;
    box-shadow:0 12px 35px rgba(0,0,0,0.1);
    animation:fadeUp 0.8s ease;
}

/* FORM */
.add-form{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.add-form input{
    padding:14px;
    border-radius:12px;
    border:1px solid #ddd;
    transition:0.3s;
}

.add-form input:focus{
    border-color:#2e7d32;
    box-shadow:0 0 12px rgba(46,125,50,0.3);
    transform:scale(1.03);
}

/* BUTTON */
button{
    padding:12px 22px;
    border:none;
    border-radius:30px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.green{
    background:linear-gradient(90deg,#2e7d32,#43a047);
    color:#fff;
}

.green:hover{
    transform:scale(1.08);
    box-shadow:0 10px 25px rgba(46,125,50,0.4);
}

.red{
    background:linear-gradient(90deg,#c62828,#e53935);
    color:#fff;
}

.red:hover{
    transform:scale(1.08);
    box-shadow:0 10px 25px rgba(229,57,53,0.4);
}

/* CARD LIST */
.grid{
    display:flex;
    flex-direction:column;
    gap:25px;
}

/* CARD */
.card{
    display:flex;
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.4s;
    animation:fadeUp 0.8s ease;
}

.card:hover{
    transform:translateY(-8px) scale(1.01);
    box-shadow:0 20px 45px rgba(0,0,0,0.15);
}

/* IMAGE */
.card img{
    width:260px;
    height:100%;
    object-fit:cover;
    transition:0.5s;
}

.card:hover img{
    transform:scale(1.08);
}

/* CONTENT */
.card-content{
    flex:1;
    padding:25px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.card-content h4{
    margin:0;
    font-size:22px;
    color:#2e7d32;
}

/* TEXT EFFECT */
.meta, .price{
    animation:fadeIn 1s ease;
}

.price{
    font-size:18px;
    font-weight:700;
    margin:10px 0;
}

/* ACTION */
.card-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    border-radius:15px;
    overflow:hidden;
    animation:fadeUp 1s ease;
}

th{
    background:#2e7d32;
    color:#fff;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#e8f5e9;
    transform:scale(1.01);
}

/* BADGES */
.badge{
    padding:6px 14px;
    border-radius:20px;
    color:#fff;
    font-size:12px;
    font-weight:500;
    animation:fadeIn 1s ease;
}

.Pending{background:#ff9800;}
.Approved{background:#4caf50;}
.Rejected{background:#f44336;}

/* ANIMATIONS */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

/* MOBILE */
@media(max-width:768px){
    .card{
        flex-direction:column;
    }
    .card img{
        width:100%;
        height:200px;
    }
}
.section h2, .section h3{
    position:relative;
    display:inline-block;
}

.section h2::after, .section h3::after{
    content:"";
    width:0%;
    height:3px;
    background:#2e7d32;
    position:absolute;
    bottom:-5px;
    left:0;
    transition:0.4s;
}

.section h2:hover::after, .section h3:hover::after{
    width:100%;
}
/* GRID LAYOUT */
.equipment-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:25px;
}

/* CARD */
.equipment-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.4s;
}

.equipment-card:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

/* IMAGE */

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

/* BODY */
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
    margin-bottom:5px;
}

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

.Pending{background:#ff9800;}
.Approved{background:#4caf50;}
.Rejected{background:#f44336;}
</style>
</head>
<body>

<div class="header">
    <a href="dashboard.php" class="back">← Back</a>
    <div class="header-title">
       🚜 Farmer Equipment Rental | விவசாய உபகரணங்கள் வாடகை
    </div>
</div>
<div class="container">
<div class="section">
<h2>➕ Add New Equipment</h2>
<form method="POST" enctype="multipart/form-data" class="add-form">

    <input type="text" name="equipment_name" placeholder="Equipment Name" required>

    <input type="number" step="0.01" name="rent_per_day" placeholder="Rent per Day (₹)" required>

    <input type="text" name="location" placeholder="Location" required>

    <input type="file" name="image" required>

    <button class="green" name="add_equipment">Add Equipment</button>

</form>
</div>

<h3>All Equipment</h3>

<div class="equipment-grid">

<?php while($row=$equipments->fetch_assoc()){ ?>

<div class="equipment-card">

    <div class="img-box">
        <?php
        $img = "uploads/equipment/".$row['image'];
        if(!empty($row['image']) && file_exists($img)){
            echo "<img src='$img'>";
        } else {
            echo "<img src='https://via.placeholder.com/300x200?text=No+Image'>";
        }
        ?>
    </div>

    <div class="card-body">

        <h4><?php echo $row['equipment_name']; ?></h4>

        <p class="price">₹<?php echo $row['rent_per_day']; ?> / day</p>

        <p>👤 <?php echo $row['owner_name']; ?></p>

        <p>📞 <?php echo $row['owner_phone']; ?></p>

        <p>📍 <?php echo $row['location']; ?></p>

        <?php if($row['owner_id'] != $farmer_id){ ?>
            <form method="POST">
                <input type="hidden" name="equipment_id" value="<?php echo $row['id']; ?>">
                <input type="date" name="start_date" required>
                <input type="date" name="end_date" required>
                <button class="green" name="book">Book</button>
            </form>
        <?php } else { ?>
            <a href="?delete=<?php echo $row['id']; ?>">
                <button class="red">Delete</button>
            </a>
        <?php } ?>

    </div>

</div>

<?php } ?>

</div> <!-- ✅ CLOSE GRID HERE -->

<div class="pagination">
<?php for($i=1; $i <= $total_pages; $i++): ?>
    <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>
</div>


<div class="section">
<h3>Booking Requests (For My Equipment)</h3>
<table>
<tr><th>Equipment</th><th>Renter</th><th>Start</th><th>End</th><th>Total</th><th>Status</th><th>Action</th></tr>
<?php while($b=$ownerBookings->fetch_assoc()){ ?>
<tr>
<td><?php echo $b['equipment_name']; ?></td>
<td><?php echo $b['renter_name']; ?></td>
<td><?php echo $b['start_date']; ?></td>
<td><?php echo $b['end_date']; ?></td>
<td>₹<?php echo $b['total_amount']; ?></td>
<td><span class="badge <?php echo $b['status']; ?>"><?php echo $b['status']; ?></span></td>
<td>
<?php if($b['status']=="Pending"){ ?>
<a href="?approve=<?php echo $b['id']; ?>"><button class="green">Approve</button></a>
<a href="?reject=<?php echo $b['id']; ?>"><button class="red">Reject</button></a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>
</div>

<div class="section">
<h3>My Booking Requests</h3>
<table>
<tr><th>Equipment</th><th>Start</th><th>End</th><th>Total</th><th>Status</th></tr>
<?php while($mb=$myBookings->fetch_assoc()){ ?>
<tr>
<td><?php echo $mb['equipment_name']; ?></td>
<td><?php echo $mb['start_date']; ?></td>
<td><?php echo $mb['end_date']; ?></td>
<td>₹<?php echo $mb['total_amount']; ?></td>
<td><span class="badge <?php echo $mb['status']; ?>"><?php echo $mb['status']; ?></span></td>
</tr>
<?php } ?>
</table>
</div>

</div>
</div>

</body>
</html>     