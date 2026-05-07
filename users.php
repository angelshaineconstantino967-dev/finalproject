<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config/api_helper.php';

$userData = fetch_api_data('https://dummyjson.com/users');
$users = $userData['users'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* ===== BODY ===== */
body{
    font-family:'Poppins', sans-serif;
    min-height:100vh;
    overflow-x:hidden;

    background: linear-gradient(135deg,#f7f1eb,#ead8c9,#d8c3b1);
    position:relative;
}

/* ===== BACKGROUND BLOBS ===== */
.blob{
    position:absolute;
    border-radius:50%;
    filter:blur(10px);
    opacity:0.5;
    z-index:0;
}

.blob1{width:350px;height:350px;background:#e6cdb5;top:-100px;left:-100px;}
.blob2{width:250px;height:250px;background:#c8a98d;bottom:-80px;right:-80px;}
.blob3{width:180px;height:180px;background:#f2dfcf;top:120px;right:120px;}

/* ===== NAV ===== */
.top-bar{
    position:relative;
    z-index:10;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:18px 30px;

    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);

    border-bottom:1px solid rgba(255,255,255,0.35);
}

.top-bar a{
    text-decoration:none;
    color:#5c4333;
    font-weight:500;
}

/* ===== TITLE ===== */
.page-title{
    text-align:center;
    margin:30px 0 10px;
    font-family:'Playfair Display', serif;
    font-size:40px;
    color:#5c4333;
}

/* ===== STATS ===== */
.stats{
    display:flex;
    gap:20px;
    justify-content:center;
    margin-bottom:30px;
}

.stat-card{
    background:rgba(255,255,255,0.35);
    backdrop-filter:blur(15px);

    padding:20px 30px;
    border-radius:20px;

    border:1px solid rgba(255,255,255,0.4);

    text-align:center;
    color:#5c4333;
    min-width:180px;
}

/* ===== SEARCH ===== */
.search-box{
    max-width:400px;
    margin:0 auto 30px;
}

/* ===== GRID ===== */
.user-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;

    padding:0 40px 60px;
    position:relative;
    z-index:10;
}

/* ===== USER CARD (FIXED) ===== */
.user-card{
    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.35);
    border-radius:28px;

    padding:25px 20px;

    text-align:center;
    color:#5c4333;

    transition:0.35s ease;

    display:flex;
    flex-direction:column;
    justify-content:space-between;

    min-height:320px;
}

/* hover */
.user-card:hover{
    transform:translateY(-8px);
    background:rgba(255,255,255,0.5);
}

/* image */
.user-img{
    width:85px;
    height:85px;
    border-radius:50%;
    object-fit:cover;

    margin:0 auto 15px;

    border:3px solid rgba(176,137,104,0.5);
}

/* name */
.user-card h5{
    margin-bottom:5px;
}

/* ===== EMAIL FIX (IMPORTANT) ===== */
/* EMAIL FIX (STRICT CONTROL) */
.user-email{
    font-size: 11px;          /* smaller text */
    color: #6b5243;

    max-width: 100%;
    padding: 6px 10px;
    margin: 8px auto;

    background: rgba(255,255,255,0.25);
    border-radius: 10px;

    display: inline-block;

    white-space: nowrap;       /* forces single line */
    overflow: hidden;          /* hides overflow */
    text-overflow: ellipsis;   /* shows "..." */
}

/* details */
.user-card small{
    font-size:12px;
    color:#7a5c4a;

    display:block;
    margin-top:5px;

    word-break:break-word;
}

/* button pinned bottom */
.cart-btn{
    display:inline-block;

    margin-top:15px;

    padding:10px 18px;

    border-radius:14px;

    background:linear-gradient(135deg,#b08968,#ddb892);

    color:white;
    text-decoration:none;

    font-size:13px;
    font-weight:600;
}

/* animation */
@keyframes fadeIn{
    from{opacity:0;transform:translateY(15px);}
    to{opacity:1;transform:translateY(0);}
}

.user-card{
    animation:fadeIn 0.5s ease;
}

</style>
</head>

<body>

<!-- BLOBS -->
<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<!-- NAV -->
<div class="top-bar">
    <a href="dashboard.php">⬅ Dashboard</a>
    <span>Users Directory</span>
    <a href="logout.php">Logout</a>
</div>

<h1 class="page-title">Users</h1>

<?php
$totalUsers = count($users);
$totalAge = array_sum(array_column($users, 'age'));
$avgAge = $totalUsers ? round($totalAge / $totalUsers, 1) : 0;
?>

<!-- STATS -->
<div class="stats">
    <div class="stat-card">
        <h5>Total Users</h5>
        <h3><?php echo $totalUsers; ?></h3>
    </div>

    <div class="stat-card">
        <h5>Average Age</h5>
        <h3><?php echo $avgAge; ?></h3>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box text-center">
    <input type="text" id="searchInput" class="form-control" placeholder="Search users...">
</div>

<!-- USERS -->
<div class="user-grid" id="userContainer">

<?php foreach ($users as $u): ?>

    <div class="user-card">

        <div>
            <img src="<?php echo $u['image']; ?>" class="user-img">

            <h5>
                <?php echo $u['firstName'] . ' ' . $u['lastName']; ?>
            </h5>

           <p class="user-email">
    <?php echo $u['email']; ?>
</p>
            <small>
                Age: <?php echo $u['age']; ?> <br>
                <?php echo $u['phone']; ?>
            </small>
        </div>

        <a class="cart-btn"
           href="user_cart.php?user_id=<?php echo $u['id']; ?>&name=<?php echo urlencode($u['firstName'].' '.$u['lastName']); ?>">
            View Cart
        </a>

    </div>

<?php endforeach; ?>

</div>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function () {

    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".user-card");

    cards.forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(value)
            ? "block"
            : "none";
    });

});
</script>

</body>
</html>