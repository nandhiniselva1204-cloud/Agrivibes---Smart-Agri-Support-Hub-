<?php
session_start();

if(!isset($_SESSION['farmer']) || empty($_SESSION['farmer'])){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","agrivibes_db");
if($conn->connect_error){
    die("Database Connection Failed");
}

$message = "";
$type = "";

if(isset($_POST['submit'])){

    $farmer_name = $_SESSION['farmer'];
    $module = trim($_POST['module']);
    $rating = intval($_POST['rating']);
    $feedback_text = trim($_POST['feedback_text']);
    $comment = trim($_POST['comment']);

    if(empty($module) || empty($rating) || empty($feedback_text)){
        $message = "All required fields must be filled | தேவையான அனைத்து புலங்களையும் நிரப்பவும்";
        $type = "error";
    }
    elseif($rating < 1 || $rating > 5){
        $message = "Invalid Rating Value | தவறான மதிப்பீடு";
        $type = "error";
    }
    else{

        $stmt = $conn->prepare("INSERT INTO farmer_feedback 
        (farmer_name,module,rating,feedback_text,comment,status) 
        VALUES (?,?,?,?,?,'Visible')");

        $stmt->bind_param("ssiss",$farmer_name,$module,$rating,$feedback_text,$comment);

        if($stmt->execute()){
            $message = "Feedback Submitted Successfully! | உங்கள் கருத்து வெற்றிகரமாக அனுப்பப்பட்டது!";
            $type = "success";
        } else {
            $message = "Something went wrong! | பிழை ஏற்பட்டது!";
            $type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Farmer Feedback | விவசாயி கருத்து - AgriVibes</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#c8e6c9,#e8f5e9,#ffffff);
    min-height:100vh;
    display:flex;
    flex-direction:column;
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
    opacity:0.3;
    z-index:-1;
}

@keyframes bgMove{
    0%{transform:translate(0,0);}
    100%{transform:translate(-250px,-250px);}
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#1b5e20,#2e7d32);
    color:white;
    padding:18px 25px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    animation:slideDown 0.6s ease;
}

.header h1{
    font-size:20px;
}

/* BACK BUTTON */
.back-btn{
    color:white;
    text-decoration:none;
    font-size:14px;
    background:rgba(255,255,255,0.2);
    padding:6px 14px;
    border-radius:20px;
    transition:0.3s;
}

.back-btn:hover{
    background:white;
    color:#1b5e20;
    transform:translateX(-5px);
}

/* CARD */
.container{
    width:95%;
    max-width:550px;
    margin:60px auto;
    background:rgba(255,255,255,0.9);
    backdrop-filter:blur(10px);
    padding:35px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.2);
    animation:fadeUp 0.8s ease;
}

h2{
    text-align:center;
    color:#1b5e20;
    margin-bottom:20px;
    animation:fadeIn 1s ease;
}

/* ALERT */
.alert{
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
    font-weight:600;
    animation:fadeIn 0.8s ease;
}

.success{
    background:#e8f5e9;
    color:#1b5e20;
}

.error{
    background:#ffebee;
    color:#c62828;
    animation:shake 0.4s;
}

/* FORM */
label{
    font-weight:600;
    color:#2e7d32;
    display:block;
    margin-bottom:5px;
}

select, textarea{
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border-radius:10px;
    border:1px solid #c8e6c9;
    transition:0.3s;
}

select:focus, textarea:focus{
    outline:none;
    border-color:#2e7d32;
    box-shadow:0 0 10px rgba(46,125,50,0.4);
    transform:scale(1.02);
}

/* STAR RATING */
.star-rating{
    direction: rtl;
    display:flex;
    justify-content:center;
    margin-bottom:20px;
}

.star-rating label{
    font-size:36px;
    color:#ccc;
    cursor:pointer;
    transition:0.3s;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input:checked ~ label{
    color:#ffb300;
    transform:scale(1.3);
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    background:linear-gradient(90deg,#2e7d32,#66bb6a);
    color:white;
    border:none;
    border-radius:30px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.4s;
}

button:hover{
    transform:scale(1.07);
    box-shadow:0 10px 25px rgba(46,125,50,0.4);
}

/* ANIMATIONS */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

@keyframes slideDown{
    from{transform:translateY(-100%);}
    to{transform:translateY(0);}
}

@keyframes shake{
    0%,100%{transform:translateX(0);}
    25%{transform:translateX(-5px);}
    75%{transform:translateX(5px);}
}

.equipment-card{
    display:flex;
    flex-direction:column;
}

.card-body{
    flex:1;
}

</style>
</head>

<body>

<div class="header">
    <a href="dashboard.php" class="back-btn">← Back</a>
    <h1>AgriVibes - Farmer Feedback | விவசாயி கருத்து</h1>
</div>

<div class="container">

<h2><h2>🌟 Share Your Experience | உங்கள் அனுபவத்தை பகிரவும்</h2></h2>

<?php if($message!=""){ ?>
    <div class="alert <?php echo $type; ?>">
        <?php echo $message; ?>
    </div>
<?php } ?>

<form method="POST">

<label>Select Module | பகுதியை தேர்ந்தெடுக்கவும்</label>
<select name="module" required>
<option value="">Select Module</option>
<option value="Website Overall">Website Overall | இணையதளம் முழுவதும்</option>
<option value="Market Price">Market Price | சந்தை விலை</option>
<option value="Market Comparison">Market Comparison | சந்தை ஒப்பீடு</option>
<option value="Crop Recommendation">Crop Recommendation | பயிர் பரிந்துரை</option>
<option value="Government Scheme">Government Scheme | அரசு திட்டங்கள்</option>
<option value="Profit Calculator">Profit Calculator | லாப கணக்கீடு</option>
<option value="Equipment Rent">Equipment Rent | உபகரண வாடகை</option>
<option value="Profile">Profile | சுயவிவரம்</option>
</select>

<label>Rating | மதிப்பீடு</label>

<div class="star-rating">
    <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
    <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
    <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
    <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
    <input type="radio" name="rating" value="1" id="star1" required><label for="star1">★</label>
</div>

<label>Feedback | கருத்து</label>
<textarea name="feedback_text" rows="4" required placeholder="Write your feedback here... | உங்கள் கருத்தை எழுதவும்..."></textarea>

<label>Additional Comment | கூடுதல் கருத்து</label>
<textarea name="comment" rows="3" placeholder="Optional comment... | விருப்பமான கருத்து..."></textarea>

<button type="submit" name="submit">
🚀 Submit Feedback | கருத்தை அனுப்பு
</button>

</form>

</div>

</body>
</html>