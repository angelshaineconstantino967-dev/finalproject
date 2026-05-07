<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require 'config/api_helper.php';

$data = fetch_api_data('https://dummyjson.com/posts');
$posts = $data['posts'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Community Posts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

/* NAVBAR (simple glass like users page) */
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

/* TITLE */
.page-title{
    text-align:center;
    margin:30px 0 10px;
    font-family:'Playfair Display', serif;
    font-size:40px;
    color:#5c4333;
}

/* GRID */
.post-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;

    padding:0 40px 60px;
    position:relative;
    z-index:10;
}

/* CARD (MATCH USER CARD STYLE) */
.post-card{
    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.35);
    border-radius:28px;

    padding:25px 20px;

    display:flex;
    flex-direction:column;
    justify-content:space-between;

    min-height:260px;

    transition:0.35s ease;

    color:#5c4333;
}

.post-card:hover{
    transform:translateY(-8px);
    background:rgba(255,255,255,0.5);
}

/* TITLE */
.post-card h5{
    font-size:16px;
    font-weight:600;
    margin-bottom:10px;
}

/* BODY */
.post-card p{
    font-size:13px;
    color:#6b5243;

    word-break:break-word;
}

/* TAGS */
.badges{
    margin:10px 0;
}

.badge{
    font-size:11px;
    margin-right:5px;
    margin-bottom:5px;

    background:rgba(255,255,255,0.4);
    color:#5c4333;

    border:1px solid rgba(255,255,255,0.4);
}

/* FOOTER */
.post-footer{
    font-size:12px;
    color:#7a5c4a;
    margin-top:10px;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0;transform:translateY(15px);}
    to{opacity:1;transform:translateY(0);}
}

.post-card{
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
    <span>Community Posts</span>
    <a href="logout.php">Logout</a>
</div>

<h1 class="page-title">Posts</h1>

<!-- GRID -->
<div class="post-grid">

<?php foreach ($posts as $post): ?>

    <div class="post-card">

        <div>
            <h5><?php echo $post['title']; ?></h5>

            <p>
                <?php echo substr($post['body'], 0, 140); ?>...
            </p>

            <div class="badges">
                <?php foreach ($post['tags'] as $tag): ?>
                    <span class="badge">#<?php echo $tag; ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="post-footer">
            👍 <?php echo $post['reactions']['likes']; ?>
            &nbsp; | &nbsp;
            👎 <?php echo $post['reactions']['dislikes']; ?>
        </div>

    </div>

<?php endforeach; ?>

</div>

</body>
</html>