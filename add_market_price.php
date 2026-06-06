<?php
session_start();
include "db.php";

$msg = "";

if (isset($_POST['add'])) {

    $market    = mysqli_real_escape_string($conn, $_POST['market']);
    $product   = mysqli_real_escape_string($conn, $_POST['product']);
    $min_price = (int)$_POST['min_price'];
    $max_price = (int)$_POST['max_price'];

    $newImage = "";
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newImage = time() . "_product." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/products/" . $newImage);
    }

    $check = "SELECT id FROM market_prices WHERE market_name='$market' AND product_name='$product'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {

        if ($newImage != "") {
            $sql = "UPDATE market_prices SET
                    min_price='$min_price',
                    max_price='$max_price',
                    product_image='$newImage',
                    updated_date=CURDATE()
                    WHERE market_name='$market' AND product_name='$product'";
        } else {
            $sql = "UPDATE market_prices SET
                    min_price='$min_price',
                    max_price='$max_price',
                    updated_date=CURDATE()
                    WHERE market_name='$market' AND product_name='$product'";
        }

        mysqli_query($conn, $sql);

        mysqli_query($conn, "INSERT INTO market_price_history
        (market_name, product_name, min_price, max_price, price_date)
        VALUES ('$market','$product','$min_price','$max_price',CURDATE())");

        $msg = "✅ Product Updated Successfully";

    } else {

        mysqli_query($conn, "INSERT INTO market_prices
        (market_name, product_name, min_price, max_price, product_image, updated_date)
        VALUES ('$market','$product','$min_price','$max_price','$newImage',CURDATE())");

        mysqli_query($conn, "INSERT INTO market_price_history
        (market_name, product_name, min_price, max_price, price_date)
        VALUES ('$market','$product','$min_price','$max_price',CURDATE())");

        $msg = "✅ Product Added Successfully";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add / Update Market Prices</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{box-sizing:border-box}

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(-45deg,#dcedc8,#e8f5e9,#f1f8e9,#e0f2f1);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
}

/* BACKGROUND ANIMATION */
@keyframes bgMove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* HEADER */
.header{
    background:rgba(46,125,50,0.9);
    backdrop-filter:blur(10px);
    color:white;
    padding:18px 25px;
    font-size:20px;
    display:flex;
    align-items:center;
    gap:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    animation:slideDown 0.6s ease;
}

@keyframes slideDown{
    from{transform:translateY(-60px);opacity:0}
    to{transform:translateY(0);opacity:1}
}

.header a{
    color:white;
    text-decoration:none;
    font-size:26px;
    font-weight:bold;
}

/* GLASS CARD */
.box{
    max-width:480px;
    margin:60px auto;
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(15px);
    padding:35px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);

    animation:cardEnter 0.8s ease;
    transition:0.4s;
}

.box:hover{
    transform:translateY(-8px) scale(1.02);
}

@keyframes cardEnter{
    from{opacity:0;transform:translateY(80px) scale(0.9)}
    to{opacity:1;transform:translateY(0) scale(1)}
}

h2{
    text-align:center;
    color:#2e7d32;
    margin-bottom:25px;
}

/* FLOATING INPUT */
.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group input,
.input-group select{
    width:100%;
    padding:14px;
    border-radius:10px;
    border:1px solid #ccc;
    outline:none;
    font-size:14px;
    background:transparent;
}

.input-group label{
    position:absolute;
    top:14px;
    left:14px;
    color:#777;
    font-size:13px;
    pointer-events:none;
    transition:0.3s;
    background:white;
    padding:0 5px;
}

/* FLOAT EFFECT */
.input-group input:focus + label,
.input-group input:valid + label,
.input-group select:focus + label,
.input-group select:valid + label{
    top:-8px;
    font-size:11px;
    color:#2e7d32;
}

/* INPUT EFFECT */
.input-group input:focus,
.input-group select:focus{
    border-color:#2e7d32;
    box-shadow:0 0 15px rgba(46,125,50,0.3);
    transform:scale(1.02);
}

/* ROW */
.row{
    display:flex;
    gap:15px;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    background:linear-gradient(135deg,#2e7d32,#66bb6a);
    color:white;
    border:none;
    border-radius:12px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;

    position:relative;
    overflow:hidden;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

/* GLOW EFFECT */
button::before{
    content:"";
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,0.6),transparent);
    transition:0.5s;
}

button:hover::before{
    left:100%;
}

/* SUCCESS MESSAGE */
.msg{
    background:linear-gradient(135deg,#c8e6c9,#e8f5e9);
    color:#1b5e20;
    padding:14px;
    border-radius:10px;
    text-align:center;
    margin-bottom:20px;
    font-weight:bold;

    animation:pop 0.5s ease;
}

@keyframes pop{
    from{transform:scale(0.7);opacity:0}
    to{transform:scale(1);opacity:1}
}

/* FILE INPUT */
input[type=file]{
    border:none;
    background:#f5f5f5;
    padding:10px;
    border-radius:10px;
}

/* MOBILE */
@media(max-width:500px){
    .box{margin:20px}
    .row{flex-direction:column}
}
</style>
</head>

<body>

<div class="header">
    <a href="admin_dashboard.php">←</a>
    Add / Update Market Product
</div>

<div class="box">

<h2>Market Price Entry</h2>

<?php if ($msg != "") { ?>
<div class="msg"><?php echo $msg; ?></div>
<?php } ?>

<form method="post" enctype="multipart/form-data">

<div class="input-group">
    <select name="market" required>
        <option value="" disabled selected></option>
        <option value="Oddanchathiram">Oddanchathiram</option>
        <option value="Udumalpet">Udumalpet</option>
    </select>
    <label>Market</label>
</div>

<div class="input-group">
    <input type="text" name="product" required>
    <label>Product Name</label>
</div>

<div class="row">
    <div class="input-group">
        <input type="number" name="min_price" required>
        <label>Min Price (₹)</label>
    </div>

    <div class="input-group">
        <input type="number" name="max_price" required>
        <label>Max Price (₹)</label>
    </div>
</div>
<label>Product Image</label>
<input type="file" name="image" accept="image/*">

<button name="add">Save Market Price</button>

</form>
</div>

</body>
</html>
