<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){ die("DB Failed"); }

$message="";

/* ADD RULE */
if(isset($_POST['add_rule'])){

    $soil_score   = (int)$_POST['soil_score'];
    $season_score = (int)$_POST['season_score'];
    $water_score  = (int)$_POST['water_score'];
    $profit_score = (int)$_POST['profit_score'];

    $total = $soil_score + $season_score + $water_score + $profit_score;

    $stmt=$conn->prepare("INSERT INTO crop_rules 
    (soil_type,soil_score,season,season_score,water_level,water_score,crop_name,risk_level,profit_score,is_active,total_score) 
    VALUES (?,?,?,?,?,?,?,?,?,1,?)");

    $stmt->bind_param("sisisissii",
        $_POST['soil_type'],
        $soil_score,
        $_POST['season'],
        $season_score,
        $_POST['water_level'],
        $water_score,
        $_POST['crop_name'],
        $_POST['risk_level'],
        $profit_score,
        $total
    );

    $stmt->execute();

    $message="✅ Rule Added Successfully";
}

/* DELETE */
if(isset($_GET['delete'])){
    $id=(int)$_GET['delete'];
    $conn->query("DELETE FROM crop_rules WHERE id=$id");
    $message="❌ Rule Deleted";
}

/* TOGGLE */
if(isset($_GET['toggle'])){
    $id=(int)$_GET['toggle'];
    $conn->query("UPDATE crop_rules SET is_active=IF(is_active=1,0,1) WHERE id=$id");
}

/* PAGINATION */
$limit=8;
$page=isset($_GET['page'])?max(1,(int)$_GET['page']):1;
$offset=($page-1)*$limit;

$total=$conn->query("SELECT COUNT(*) c FROM crop_rules")->fetch_assoc()['c'];
$pages=ceil($total/$limit);

$rules=$conn->query("SELECT * FROM crop_rules ORDER BY total_score DESC LIMIT $offset,$limit");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Crop Rules</title>

<style>
*{box-sizing:border-box}

body{
font-family:'Segoe UI',sans-serif;
margin:0;
background:linear-gradient(-45deg,#e8f5e9,#f1f8e9,#e0f2f1,#ffffff);
background-size:400% 400%;
animation:bgMove 12s ease infinite;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
0%{background-position:0% 50%}
50%{background-position:100% 50%}
100%{background-position:0% 50%}
}

/* CONTAINER */
.container{
max-width:1200px;
margin:30px auto;
animation:fadeUp .8s ease;
}

/* TOP BAR */
.top-bar{
background:rgba(46,125,50,0.85);
backdrop-filter:blur(12px);
color:#fff;
padding:15px 20px;
border-radius:15px;
display:flex;
align-items:center;
justify-content:space-between;
box-shadow:0 10px 25px rgba(0,0,0,.25);
animation:slideDown .6s ease;
}

.top-bar h2{margin:0;}

/* BUTTONS */
.back-btn{
background:#fff;
color:#2e7d32;
padding:7px 14px;
border-radius:20px;
text-decoration:none;
font-weight:600;
transition:.3s;
}
.back-btn:hover{
transform:scale(1.1);
background:#ffca28;
color:#000;
}

/* BADGE */
.badge{
background:#ffca28;
color:#000;
padding:6px 12px;
border-radius:20px;
font-size:13px;
font-weight:bold;
}

/* CARD */
.card{
background:rgba(255,255,255,0.85);
backdrop-filter:blur(15px);
padding:20px;
border-radius:18px;
margin-top:20px;
box-shadow:0 15px 35px rgba(0,0,0,.15);
transition:.4s;
}

.card:hover{
transform:translateY(-6px);
}

.card h3{
margin-top:0;
color:#2e7d32;
}

/* FORM */
form{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:12px;
}

/* INPUT */
input,select{
padding:10px;
border-radius:10px;
border:1px solid #c8e6c9;
transition:.3s;
background:#fff;
}

input:focus,select:focus{
outline:none;
border-color:#2e7d32;
box-shadow:0 0 10px rgba(46,125,50,0.3);
transform:scale(1.03);
}

/* BUTTON */
button{
grid-column:1/-1;
background:linear-gradient(135deg,#2e7d32,#66bb6a);
color:#fff;
padding:12px;
border:none;
border-radius:25px;
cursor:pointer;
font-weight:600;
transition:.3s;
position:relative;
overflow:hidden;
}

button:hover{
transform:scale(1.05);
box-shadow:0 10px 25px rgba(0,0,0,.3);
}

/* SHINE EFFECT */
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

/* TABLE BOX */
.table-box{
margin-top:20px;
background:rgba(255,255,255,0.85);
backdrop-filter:blur(15px);
padding:15px;
border-radius:18px;
box-shadow:0 15px 35px rgba(0,0,0,.15);
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
border-radius:12px;
overflow:hidden;
}

th{
background:linear-gradient(135deg,#2e7d32,#43a047);
color:#fff;
padding:12px;
}

td{
padding:11px;
text-align:center;
border-bottom:1px solid #eee;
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

/* SCORE */
.score{
font-weight:bold;
color:#2e7d32;
font-size:16px;
}

/* STATUS */
.status{
padding:6px 12px;
border-radius:20px;
color:#fff;
font-size:12px;
font-weight:bold;
display:inline-block;
}

.active{
background:linear-gradient(135deg,#4caf50,#81c784);
}
.inactive{
background:linear-gradient(135deg,#ff9800,#ffb74d);
}

/* ACTION BUTTONS */
.btn{
padding:6px 12px;
border-radius:20px;
color:#fff;
text-decoration:none;
font-size:12px;
font-weight:600;
transition:.3s;
display:inline-block;
}

.toggle{
background:linear-gradient(135deg,#6a1b9a,#ab47bc);
}
.delete{
background:linear-gradient(135deg,#e53935,#ef5350);
}

.btn:hover{
transform:scale(1.1);
box-shadow:0 8px 18px rgba(0,0,0,.3);
}

/* PAGINATION */
.pagination{
text-align:center;
margin-top:20px;
}

.pagination a{
padding:7px 12px;
margin:4px;
background:#2e7d32;
color:#fff;
text-decoration:none;
border-radius:8px;
transition:.3s;
}

.pagination a:hover{
background:#1b5e20;
transform:scale(1.1);
}

/* MAIN BUTTON */
.btn-main{
background:#ffffff;
color:#2e7d32;
padding:8px 14px;
border-radius:25px;
text-decoration:none;
font-size:13px;
font-weight:bold;
border:2px solid #fff;
transition:.3s;
}

.btn-main:hover{
background:#ffca28;
color:#000;
border-color:#ffca28;
}

/* MESSAGE */
p{
background:#e8f5e9;
padding:10px;
border-radius:8px;
font-weight:bold;
color:#1b5e20;
animation:fadeUp .5s ease;
}

/* ANIMATIONS */
@keyframes fadeUp{
from{opacity:0;transform:translateY(30px)}
to{opacity:1;transform:none}
}

@keyframes slideDown{
from{opacity:0;transform:translateY(-40px)}
to{opacity:1;transform:translateY(0)}
}

/* MOBILE */
@media(max-width:768px){
.container{padding:10px}
}</style>

</head>
<body>

<div class="container">

<!-- TOP BAR -->
<div class="top-bar">

    <div style="display:flex;align-items:center;gap:10px;">
        <a href="admin_dashboard.php" class="back-btn">← Back</a>
        <h2>🌾 Crop Rules</h2>
    </div>

    <div style="display:flex;align-items:center;gap:10px;">
        <a href="recommendation_history.php" class="btn-main">
            📊 Recommendations
        </a>
        <span class="badge">Total: <?= $total ?></span>
    </div>

</div>

<?php if($message) echo "<p style='padding:10px;'>$message</p>";?>

<!-- ADD FORM -->
<div class="card">
<h3>Add New Rule</h3>

<form method="POST">

<input name="crop_name" placeholder="Crop Name" required>

<select name="soil_type" required>
<option value="">Soil</option>
<option>Alluvial Soil</option>
<option>Black Soil</option>
<option>Red Soil</option>
<option>Loamy Soil</option>
<option>Sandy Soil</option>
<option>Clay Soil</option>
</select>

<input type="number" name="soil_score" placeholder="Soil Score" required>

<select name="season" required>
<option value="">Season</option>
<option>Summer</option>
<option>Monsoon</option>
<option>Winter</option>
</select>

<input type="number" name="season_score" placeholder="Season Score" required>

<select name="water_level" required>
<option value="">Water</option>
<option>High</option>
<option>Medium</option>
<option>Low</option>
</select>

<input type="number" name="water_score" placeholder="Water Score" required>

<select name="risk_level" required>
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>

<input type="number" name="profit_score" placeholder="Profit Score" required>

<button name="add_rule">➕ Add Rule</button>
</form>
</div>

<!-- TABLE -->
<div class="table-box">
<table>
<tr>
<th>ID</th>
<th>Crop</th>
<th>Soil</th>
<th>Season</th>
<th>Water</th>
<th>Profit</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($r=$rules->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['crop_name'] ?></td>
<td><?= $r['soil_type'] ?></td>
<td><?= $r['season'] ?></td>
<td><?= $r['water_level'] ?></td>
<td><?= $r['profit_score'] ?></td>
<td class="score"><?= $r['total_score'] ?></td>
<td>
<span class="status <?= $r['is_active']?'active':'inactive' ?>">
<?= $r['is_active']?'Active':'Inactive' ?>
</span>
</td>
<td>
<a class="btn toggle" href="?toggle=<?= $r['id'] ?>">Toggle</a>
<a class="btn delete" href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>

<!-- PAGINATION -->
<div class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<a href="?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
</div>

</div>
</body>
</html>