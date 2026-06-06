<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "agrivibes_db");
if (!$conn) die("Database Connection Failed");

/* AUTO EXPIRE */
mysqli_query($conn, "
UPDATE government_schemes 
SET status='Expired'
WHERE last_date IS NOT NULL 
AND last_date < CURDATE()
AND status='Active'
");

/* DELETE */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    // Get image name
    $imgRes = mysqli_query($conn, "SELECT scheme_image FROM government_schemes WHERE id=$id");
    if ($imgRes && mysqli_num_rows($imgRes) > 0) {
        $imgRow = mysqli_fetch_assoc($imgRes);
        if (!empty($imgRow['scheme_image'])) {
            $path = "uploads/schemes/" . $imgRow['scheme_image'];
            if (file_exists($path)) unlink($path);
        }
    }

    mysqli_query($conn, "DELETE FROM government_schemes WHERE id=$id");

    header("Location: admin_schemes.php?msg=deleted");
    exit();
}

/* CLEAN FUNCTION */
function clean($conn, $data)
{
    return mysqli_real_escape_string($conn, trim($data));
}

/* ADD / UPDATE */
if (isset($_POST['save_scheme'])) {

    $id = intval($_POST['id'] ?? 0);

    $scheme_name = clean($conn, $_POST['scheme_name']);
    $description_en = clean($conn, $_POST['description_en']);
    $description_ta = clean($conn, $_POST['description_ta'] ?? '');
    $category = clean($conn, $_POST['category']);
    $scheme_type = clean($conn, $_POST['scheme_type']);
    $district = clean($conn, $_POST['district'] ?? '');
    $eligibility = clean($conn, $_POST['eligibility'] ?? '');
    $target_audience = clean($conn, $_POST['target_audience'] ?? '');
    $benefits = clean($conn, $_POST['benefits'] ?? '');
    $last_date = !empty($_POST['last_date']) ? "'" . $_POST['last_date'] . "'" : "NULL";
    $apply_link = clean($conn, $_POST['apply_link'] ?? '');
    $apply_mode = clean($conn, $_POST['apply_mode'] ?? '');
    $office_address = clean($conn, $_POST['office_address'] ?? '');
    $contact_number = clean($conn, $_POST['contact_number'] ?? '');
    $required_documents = clean($conn, $_POST['required_documents'] ?? '');
    $status = clean($conn, $_POST['status']);

    $image_name = "";

    /* IMAGE UPLOAD */
    if (!empty($_FILES['scheme_image']['name'])) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['scheme_image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {

            $target_dir = "uploads/schemes/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

            $image_name = time() . rand(1000, 9999) . "." . $ext;
            move_uploaded_file($_FILES["scheme_image"]["tmp_name"], $target_dir . $image_name);

            /* If updating, delete old image */
            if ($id > 0) {
                $oldImg = mysqli_query($conn, "SELECT scheme_image FROM government_schemes WHERE id=$id");
                $oldData = mysqli_fetch_assoc($oldImg);
                if (!empty($oldData['scheme_image'])) {
                    $oldPath = $target_dir . $oldData['scheme_image'];
                    if (file_exists($oldPath)) unlink($oldPath);
                }
            }
        }
    }

    /* INSERT */
    if ($id == 0) {

        mysqli_query($conn, "INSERT INTO government_schemes
        (scheme_name, scheme_image, description_en, description_ta, category, scheme_type, district,
        eligibility, target_audience, benefits, last_date, apply_link, apply_mode,
        office_address, contact_number, required_documents, status, created_at)
        VALUES
        ('$scheme_name', '$image_name', '$description_en', '$description_ta', '$category', '$scheme_type', '$district',
        '$eligibility', '$target_audience', '$benefits', $last_date, '$apply_link', '$apply_mode',
        '$office_address', '$contact_number', '$required_documents', '$status', NOW())");

        header("Location: admin_schemes.php?msg=added");
        exit();
    }

    /* UPDATE */
    else {

        $updateImageSQL = ($image_name != "") ? "scheme_image='$image_name'," : "";

        mysqli_query($conn, "UPDATE government_schemes SET
        scheme_name='$scheme_name',
        $updateImageSQL
        description_en='$description_en',
        description_ta='$description_ta',
        category='$category',
        scheme_type='$scheme_type',
        district='$district',
        eligibility='$eligibility',
        target_audience='$target_audience',
        benefits='$benefits',
        last_date=$last_date,
        apply_link='$apply_link',
        apply_mode='$apply_mode',
        office_address='$office_address',
        contact_number='$contact_number',
        required_documents='$required_documents',
        status='$status'
        WHERE id=$id");

        header("Location: admin_schemes.php?msg=updated");
        exit();
    }
}

/* EDIT FETCH */
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM government_schemes WHERE id=$edit_id");
    if ($res && mysqli_num_rows($res) > 0) {
        $edit_data = mysqli_fetch_assoc($res);
    }
}

/* PAGINATION */
$limit = 5;
$page = max(1, intval($_GET['page'] ?? 1));
$start = ($page - 1) * $limit;

$totalRes = mysqli_query($conn, "SELECT COUNT(*) as total FROM government_schemes");
$totalRow = mysqli_fetch_assoc($totalRes);
$totalSchemes = $totalRow['total'];
$totalPages = ceil($totalSchemes / $limit);

$schemes = mysqli_query($conn, "SELECT * FROM government_schemes ORDER BY id DESC LIMIT $start,$limit");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin - Government Schemes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#e8f5e9,#ffffff);
    font-family:'Poppins',sans-serif;
}

/* HEADER */
.admin-header{
    background:linear-gradient(90deg,#1b5e20,#4caf50);
    color:white;
    padding:20px;
    border-radius:14px;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
    animation:fadeDown 0.6s ease;
}

/* CARDS */
.card{
    border:none;
    border-radius:18px;
    backdrop-filter:blur(10px);
    background:rgba(255,255,255,0.9);
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    transition:0.3s;
    animation:fadeUp 0.6s ease;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 18px 40px rgba(0,0,0,0.2);
}

/* FORM INPUTS */
.form-control,
.form-select{
    border-radius:12px;
    border:1px solid #c8e6c9;
    transition:0.3s;
}

.form-control:focus,
.form-select:focus{
    border-color:#4caf50;
    box-shadow:0 0 8px rgba(76,175,80,0.3);
}

/* BUTTON */
.btn-success{
    background:linear-gradient(135deg,#2e7d32,#66bb6a);
    border:none;
    border-radius:30px;
    font-weight:600;
    padding:12px;
    transition:0.3s;
}

.btn-success:hover{
    transform:scale(1.05);
    background:#1b5e20;
}

/* TABLE */
.table{
    border-radius:12px;
    overflow:hidden;
}

.table thead{
    background:#2e7d32;
    color:white;
}

.table tbody tr{
    transition:0.3s;
}

.table tbody tr:hover{
    background:#f1f8f4;
    transform:scale(1.01);
}

/* BADGES */
.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

/* PAGINATION */
.pagination .page-link{
    border-radius:8px;
    color:#2e7d32;
    transition:0.3s;
}

.pagination .page-link:hover{
    background:#2e7d32;
    color:white;
}

.pagination .active .page-link{
    background:#2e7d32;
    border:none;
}

/* ALERT */
.alert{
    border-radius:12px;
    animation:fadeDown 0.5s ease;
}

/* SECTION HEADINGS */
h6.text-success{
    font-weight:600;
    border-left:4px solid #2e7d32;
    padding-left:8px;
}

/* ANIMATIONS */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes fadeDown{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}
</style>

</head>

<body>
<div class="container py-4">

<div class="admin-header d-flex justify-content-between align-items-center mb-4">
<a href="admin_dashboard.php" class="btn btn-light">← Back</a>
<h4 class="m-0">🌾 Government Schemes</h4>
<div>
<span class="badge bg-warning text-dark">Total: <?= $totalSchemes ?></span>
</div>
</div>

<?php if(isset($_GET['msg'])){ ?>
<div class="alert alert-success">Action Completed Successfully</div>
<?php } ?>

<!-- FORM CARD -->
<!-- FORM CARD -->
<div class="card shadow p-4 mb-4">
<h5 class="mb-3"><?= $edit_data ? 'Update Scheme' : 'Add New Scheme' ?></h5>
<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">

<div class="row g-3">

<!-- BASIC DETAILS -->
<div class="col-12"><h6 class="text-success">Basic Details</h6></div>

<div class="col-md-6">
<input type="text" name="scheme_name" class="form-control" placeholder="Scheme Name"
value="<?= $edit_data['scheme_name'] ?? '' ?>" required>
</div>



<div class="col-md-4">
<select name="category" class="form-select" required>
<option value="">Category</option>
<option value="Subsidy" <?= ($edit_data['category']??'')=='Subsidy'?'selected':'' ?>>Subsidy</option>
<option value="Loan" <?= ($edit_data['category']??'')=='Loan'?'selected':'' ?>>Loan</option>
<option value="Insurance" <?= ($edit_data['category']??'')=='Insurance'?'selected':'' ?>>Insurance</option>
</select>
</div>

<div class="col-md-4">
<select name="scheme_type" class="form-select" required>
<option value="">Scheme Type</option>
<option value="Central" <?= ($edit_data['scheme_type']??'')=='Central'?'selected':'' ?>>Central</option>
<option value="State" <?= ($edit_data['scheme_type']??'')=='State'?'selected':'' ?>>State</option>
</select>
</div>

<div class="col-md-4">
<input type="text" name="district" class="form-control" placeholder="District"
value="<?= $edit_data['district'] ?? '' ?>">
</div>

<div class="col-md-6">
<input type="date" name="last_date" class="form-control"
value="<?= $edit_data['last_date'] ?? '' ?>">
</div>

<div class="col-md-6">
<select name="status" class="form-select">
<option value="Active" <?= ($edit_data['status']??'')=='Active'?'selected':'' ?>>Active</option>
<option value="Inactive" <?= ($edit_data['status']??'')=='Inactive'?'selected':'' ?>>Inactive</option>
<option value="Expired" <?= ($edit_data['status']??'')=='Expired'?'selected':'' ?>>Expired</option>
</select>
</div>

<!-- DESCRIPTION -->
<div class="col-12 mt-3"><h6 class="text-success">Description</h6></div>

<div class="col-12">
<textarea name="description_en" class="form-control" placeholder="Description (English)" required><?= $edit_data['description_en'] ?? '' ?></textarea>
</div>

<div class="col-12">
<textarea name="description_ta" class="form-control" placeholder="Description (Tamil)"><?= $edit_data['description_ta'] ?? '' ?></textarea>
</div>

<!-- ELIGIBILITY & BENEFITS -->
<div class="col-12 mt-3"><h6 class="text-success">Eligibility & Benefits</h6></div>

<div class="col-12">
<textarea name="eligibility" class="form-control" placeholder="Eligibility Criteria"><?= $edit_data['eligibility'] ?? '' ?></textarea>
</div>

<div class="col-md-6">
<input type="text" name="target_audience" class="form-control" placeholder="Target Audience"
value="<?= $edit_data['target_audience'] ?? '' ?>">
</div>

<div class="col-12">
<textarea name="benefits" class="form-control" placeholder="Benefits"><?= $edit_data['benefits'] ?? '' ?></textarea>
</div>

<div class="col-12">
<textarea name="required_documents" class="form-control" placeholder="Required Documents"><?= $edit_data['required_documents'] ?? '' ?></textarea>
</div>

<!-- APPLY DETAILS -->
<div class="col-12 mt-3"><h6 class="text-success">Apply Details</h6></div>

<div class="col-md-4">
<select name="apply_mode" class="form-select">
<option value="Online" <?= ($edit_data['apply_mode']??'')=='Online'?'selected':'' ?>>Online</option>
<option value="Offline" <?= ($edit_data['apply_mode']??'')=='Offline'?'selected':'' ?>>Offline</option>
<option value="Both" <?= ($edit_data['apply_mode']??'')=='Both'?'selected':'' ?>>Both</option>
</select>
</div>

<div class="col-md-8">
<input type="text" name="apply_link" class="form-control" placeholder="Apply Link"
value="<?= $edit_data['apply_link'] ?? '' ?>">
</div>

<div class="col-12">
<textarea name="office_address" class="form-control" placeholder="Office Address"><?= $edit_data['office_address'] ?? '' ?></textarea>
</div>

<div class="col-md-6">
<input type="text" name="contact_number" class="form-control" placeholder="Contact Number"
value="<?= $edit_data['contact_number'] ?? '' ?>">
</div>

<div class="col-12">
<button type="submit" name="save_scheme" class="btn btn-success w-100">
<?= $edit_data ? 'Update Scheme' : 'Add Scheme' ?>
</button>
</div>

</div>
</form>
</div>
<!-- TABLE CARD -->
<div class="card shadow p-3">
<h5>All Schemes</h5>

<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-success">
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php if($schemes && mysqli_num_rows($schemes) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($schemes)): ?>
        <tr>
            <td><?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['scheme_name'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['category'] ?? '') ?></td>
            <td>
                <?php 
                $status = $row['status'] ?? 'Inactive';
                $badge = ($status == 'Active') ? 'success' : 
                         (($status == 'Expired') ? 'danger' : 'secondary');
                ?>
                <span class="badge bg-<?= $badge ?>">
                    <?= htmlspecialchars($status) ?>
                </span>
            </td>
            <td>
                <a href="?edit=<?= (int)$row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                <a href="?delete=<?= (int)$row['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this scheme?')">
                   Delete
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="text-center text-muted">No schemes found</td>
    </tr>
<?php endif; ?>
</tbody></table>
</div>
<!-- PAGINATION -->
<nav>
<ul class="pagination justify-content-center">
<?php for($i=1;$i<=$totalPages;$i++){ ?>
<li class="page-item <?= $i==$page?'active':'' ?>">
<a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
</li>
<?php } ?>
</ul>
</nav>

</div>

</div>
</body>
</html>