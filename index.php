<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DummyJSON API Web App</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BODY (MATCH USERS STYLE) */
body{
    font-family:'Poppins', sans-serif;
    min-height:100vh;
    overflow-x:hidden;

    background: linear-gradient(135deg,#f7f1eb,#ead8c9,#d8c3b1);
    position:relative;
}

/* BLOBS */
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

/* NAVBAR */
.navbar{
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

.navbar .brand{
    font-family:'Playfair Display', serif;
    font-size:20px;
    color:#5c4333;
    font-weight:700;
}

.navbar a{
    text-decoration:none;
    margin-left:10px;

    padding:8px 14px;
    border-radius:12px;

    font-size:13px;
    font-weight:500;

    color:#5c4333;
    background:rgba(255,255,255,0.3);

    transition:0.3s;
}

.navbar a:hover{
    background:rgba(255,255,255,0.6);
}

/* HERO */
.hero{
    text-align:center;
    padding:70px 20px 40px;

    position:relative;
    z-index:10;
}

.hero h1{
    font-family:'Playfair Display', serif;
    font-size:42px;
    color:#5c4333;
}

.hero p{
    color:#6b5243;
    margin-top:10px;
    font-size:15px;
}

/* HERO BUTTONS */
.hero-buttons{
    margin-top:25px;
}

.hero-buttons a{
    text-decoration:none;
    display:inline-block;

    padding:12px 22px;
    border-radius:14px;

    font-weight:600;
    font-size:14px;

    margin:5px;
    transition:0.3s;
}

.btn-primary{
    background:linear-gradient(135deg,#b08968,#ddb892);
    color:white;
}

.btn-outline{
    border:1px solid rgba(176,137,104,0.5);
    color:#5c4333;
    background:rgba(255,255,255,0.3);
}

.hero-buttons a:hover{
    transform:translateY(-3px);
}

/* FEATURES GRID */
.features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;

    padding:40px;
    position:relative;
    z-index:10;
}

/* FEATURE CARD (MATCH USERS CARD) */
.feature-card{
    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.35);
    border-radius:28px;

    padding:25px;

    text-align:center;

    transition:0.35s ease;

    color:#5c4333;
}

.feature-card:hover{
    transform:translateY(-8px);
    background:rgba(255,255,255,0.5);
}

.feature-icon{
    font-size:40px;
    margin-bottom:10px;
}

.feature-card h3{
    font-family:'Playfair Display', serif;
    margin-bottom:10px;
}

.feature-card p{
    font-size:13px;
    color:#6b5243;
}

/* FOOTER */
footer{
    text-align:center;
    padding:20px;

    font-size:12px;
    color:#6b5243;

    position:relative;
    z-index:10;
}

</style>
</head>

<body>

<!-- BLOBS -->
<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<!-- NAVBAR -->
<div class="navbar">
    <div class="brand">DummyJSON App</div>
    <div>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>DummyJSON API Web App</h1>
    <p>Seamless integration between MySQL authentication and live API data</p>

    <div class="hero-buttons">
        <a href="register.php" class="btn-primary">Get Started</a>
        <a href="login.php" class="btn-outline">Member Login</a>
    </div>
</div>

<!-- FEATURES -->
<div class="features">

    <div class="feature-card">
        <div class="feature-icon">📦</div>
        <h3>Product API</h3>
        <p>Live product data from DummyJSON with real-time integration.</p>
    </div>

    <div class="feature-card">
        <div class="feature-icon">🔐</div>
        <h3>Secure Auth</h3>
        <p>Safe login system with password hashing and sessions.</p>
    </div>

    <div class="feature-card">
        <div class="feature-icon">👥</div>
        <h3>User System</h3>
        <p>View users, profiles, and cart data in a clean dashboard.</p>
    </div>

</div>

<!-- FOOTER -->
<footer>
    © 2026 IT Student Project - DummyJSON Integration
</footer>

</body>
</html>