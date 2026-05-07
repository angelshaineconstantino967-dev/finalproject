<?php
session_start();

// Prevent browser cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - User System</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BODY */
body{
    font-family:'Poppins', sans-serif;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;

    background:linear-gradient(135deg,#f7f1eb,#ead8c9,#d8c3b1);
    position:relative;
}

/* NAVBAR */
.top-nav{
    position:absolute;
    top:0;
    left:0;
    width:100%;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:15px 30px;

    background:rgba(255,255,255,0.35);
    backdrop-filter:blur(12px);

    border-bottom:1px solid rgba(255,255,255,0.4);
    z-index:20;
}

.nav-brand{
    font-weight:700;
    color:#5c4333;
    text-decoration:none;
    font-size:18px;
}

.nav-right a{
    margin-left:18px;
    text-decoration:none;
    color:#5c4333;
    font-weight:500;
    font-size:14px;
    transition:0.3s;
}

.nav-right a:hover{
    color:#b08968;
}

.nav-logout{
    padding:6px 12px;
    border-radius:10px;
    background:linear-gradient(135deg,#b08968,#ddb892);
    color:white !important;
}

/* BLOBS */
.blob{
    position:absolute;
    border-radius:50%;
    filter:blur(10px);
    opacity:0.5;
}

.blob1{width:350px;height:350px;background:#e6cdb5;top:-100px;left:-100px;}
.blob2{width:250px;height:250px;background:#c8a98d;bottom:-80px;right:-80px;}
.blob3{width:180px;height:180px;background:#f2dfcf;top:120px;right:120px;}

/* DASHBOARD */
.dashboard-container{
    width:90%;
    max-width:1100px;
    padding:50px;
    border-radius:35px;

    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.35);
    box-shadow:0 8px 32px rgba(0,0,0,0.08);

    position:relative;
    z-index:10;

    animation:fadeIn 1s ease;
}

/* HEADER */
.dashboard-header{
    text-align:center;
    margin-bottom:50px;
}

.dashboard-header h1{
    font-family:'Playfair Display', serif;
    font-size:52px;
    color:#5c4333;
}

.dashboard-header p{
    color:#7b6758;
    font-size:18px;
}

.username{
    color:#b08968;
}

/* GRID */
.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

/* CARD */
.dashboard-card{
    background:rgba(255,255,255,0.45);
    border-radius:28px;
    padding:40px 25px;

    text-decoration:none;
    text-align:center;

    transition:0.35s ease;

    border:1px solid rgba(255,255,255,0.4);

    box-shadow:0 8px 18px rgba(0,0,0,0.05);

    color:#5c4333;
}

.dashboard-card:hover{
    transform:translateY(-8px);
    background:rgba(255,255,255,0.65);
    box-shadow:0 18px 35px rgba(176,137,104,0.2);
}

/* ICON */
.icon{
    width:85px;
    height:85px;

    margin:auto;
    margin-bottom:20px;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(135deg,#b08968,#ddb892);
    font-size:38px;
    color:white;
}

/* LOGOUT BTN */
.logout-btn{
    position:absolute;
    top:25px;
    right:25px;

    padding:12px 20px;
    border-radius:14px;

    background:linear-gradient(135deg,#b08968,#ddb892);
    color:white;
    text-decoration:none;

    font-size:14px;
    font-weight:600;
}

/* BG TEXT */
.bg-text{
    position:absolute;
    font-size:140px;
    font-family:'Playfair Display', serif;
    color:rgba(255,255,255,0.12);

    bottom:20px;
    left:20px;
    z-index:1;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

</style>
</head>

<body>

<!-- NAV -->
<nav class="top-nav">

    <a href="dashboard.php" class="nav-brand">Dashboard</a>

    <div class="nav-right">
        <a href="dashboard.php">Dashboard</a>
        <a href="product.php">Products</a>
        <a href="users.php">Users</a>
        <a href="posts.php">Posts</a>
        <a href="logout.php" class="nav-logout">Logout</a>
    </div>

</nav>

<!-- BLOBS -->
<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<div class="bg-text">Dashboard</div>

<div class="dashboard-container">

    <a href="logout.php" class="logout-btn">Logout</a>

    <div class="dashboard-header">
        <h1>Welcome, <span class="username">
            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </span></h1>
        <p>Secure Integrated Dashboard</p>
    </div>

    <div class="dashboard-grid">

        <a href="product.php" class="dashboard-card">
            <div class="icon">📦</div>
            <h3>Products</h3>
            <p>Browse and manage product data.</p>
        </a>

        <a href="users.php" class="dashboard-card">
            <div class="icon">👥</div>
            <h3>Users</h3>
            <p>View user accounts and records.</p>
        </a>

        <a href="posts.php" class="dashboard-card">
            <div class="icon">📝</div>
            <h3>Posts</h3>
            <p>Manage API post content.</p>
        </a>

    </div>

</div>

</body>
</html>