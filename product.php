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

require 'config/api_helper.php';

// Fetch Products
$data = fetch_api_data('https://dummyjson.com/products');

$products = $data['products'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products - DummyJSON App</title>

<!-- Google Fonts -->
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

    background:
    linear-gradient(
    135deg,
    #f7f1eb,
    #ead8c9,
    #d8c3b1
    );

    padding:40px 20px;

    overflow-x:hidden;

    position:relative;
}

/* BACKGROUND BLOBS */

body::before,
body::after{
    content:"";

    position:absolute;

    border-radius:50%;

    filter:blur(10px);

    z-index:1;
}

body::before{
    width:320px;
    height:320px;

    background:#e6cdb5;

    top:-100px;
    left:-100px;

    opacity:0.5;
}

body::after{
    width:240px;
    height:240px;

    background:#c8a98d;

    bottom:-80px;
    right:-80px;

    opacity:0.4;
}

/* CONTAINER */

.container{
    max-width:1400px;

    margin:auto;

    position:relative;

    z-index:10;
}

/* HEADER */

.header{
    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:40px;

    flex-wrap:wrap;

    gap:20px;
}

/* TITLE */

.header h1{
    font-family:'Playfair Display', serif;

    font-size:50px;

    color:#5c4333;
}

/* DESCRIPTION */

.header p{
    color:#7b6758;

    margin-top:8px;
}

/* BUTTON */

.back-btn{
    text-decoration:none;

    padding:14px 24px;

    border-radius:14px;

    color:white;

    font-weight:600;

    background:
    linear-gradient(
    135deg,
    #b08968,
    #ddb892
    );

    transition:0.3s ease;

    box-shadow:
    0 8px 18px rgba(176,137,104,0.25);
}

.back-btn:hover{
    transform:translateY(-2px);

    box-shadow:
    0 12px 25px rgba(176,137,104,0.35);
}

/* PRODUCT GRID */

.product-grid{
    display:grid;

    grid-template-columns:
    repeat(auto-fit, minmax(280px, 1fr));

    gap:25px;
}

/* PRODUCT CARD */

.product-card{
    background:rgba(255,255,255,0.28);

    backdrop-filter:blur(18px);

    border-radius:28px;

    padding:22px;

    border:1px solid rgba(255,255,255,0.35);

    box-shadow:
    0 8px 32px rgba(0,0,0,0.08);

    transition:0.35s ease;

    animation:fadeIn 0.8s ease;
}

.product-card:hover{
    transform:translateY(-8px);

    box-shadow:
    0 18px 35px rgba(176,137,104,0.18);
}

/* PRODUCT IMAGE */

.product-image{
    width:100%;

    height:220px;

    object-fit:cover;

    border-radius:22px;

    margin-bottom:20px;

    border:2px solid rgba(255,255,255,0.4);
}

/* PRODUCT TITLE */

.product-title{
    font-size:20px;

    font-weight:700;

    color:#3e2c23;

    margin-bottom:12px;

    line-height:1.4;
}

/* CATEGORY */

.category{
    display:inline-block;

    padding:8px 14px;

    border-radius:30px;

    background:rgba(176,137,104,0.18);

    color:#7b6758;

    font-size:13px;

    font-weight:600;

    margin-bottom:18px;
}

/* INFO ROW */

.info{
    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-top:15px;
}

/* PRICE */

.price{
    font-size:22px;

    font-weight:700;

    color:#b08968;
}

/* STOCK */

.stock{
    color:#7b6758;

    font-size:14px;

    font-weight:500;
}

/* ANIMATION */

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* RESPONSIVE */

@media(max-width:768px){

    .header{
        flex-direction:column;
        align-items:flex-start;
    }

    .header h1{
        font-size:38px;
    }

    .product-image{
        height:200px;
    }
}

</style>

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>

                <h1 class="page-title">
            Products
        </h1>
            

            <p>
                Browse products from the DummyJSON API
            </p>

        </div>

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

    <!-- PRODUCT GRID -->

    <div class="product-grid">

        <?php foreach($products as $item): ?>

            <div class="product-card">

                <!-- PRODUCT IMAGE -->

                <img
                    src="<?php echo htmlspecialchars($item['thumbnail'] ?? $item['images'][0]); ?>"
                    alt="Product Image"
                    class="product-image"
                >

                <!-- PRODUCT TITLE -->

                <div class="product-title">

                    <?php echo htmlspecialchars($item['title'] ?? 'No Title'); ?>

                </div>

                <!-- CATEGORY -->

                <div class="category">

                    <?php echo htmlspecialchars($item['category'] ?? 'No Category'); ?>

                </div>

                <!-- PRICE + STOCK -->

                <div class="info">

                    <div class="price">

                        $<?php echo number_format($item['price'] ?? 0, 2); ?>

                    </div>

                    <div class="stock">

                        Stock:
                        <?php echo htmlspecialchars($item['stock'] ?? 0); ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>