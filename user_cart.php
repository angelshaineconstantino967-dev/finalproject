<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config/api_helper.php';

$userId = $_GET['user_id'] ?? null;
$userName = $_GET['name'] ?? 'User';

if (!$userId) {
    die("User ID missing");
}

// Fetch carts
$cartData = fetch_api_data('https://dummyjson.com/carts');
$carts = $cartData['carts'] ?? [];

// Filter by userId
$userCarts = array_filter($carts, function ($cart) use ($userId) {
    return $cart['userId'] == $userId;
});
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>User Cart</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background:linear-gradient(135deg,#f7f1eb,#ead8c9,#d8c3b1);
}

/* HEADER */
.header{
    padding:20px 30px;
    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid rgba(255,255,255,0.35);
}

.header a{
    text-decoration:none;
    color:#5c4333;
    font-weight:500;
}

/* TITLE */
.title{
    text-align:center;
    font-family:'Playfair Display', serif;
    font-size:42px;
    margin:25px 0;
    color:#5c4333;
}

/* USER CARD */
.user-box{
    width:80%;
    margin:0 auto 30px;
    background:rgba(255,255,255,0.3);
    backdrop-filter:blur(18px);
    border-radius:25px;
    padding:20px;
    text-align:center;
    border:1px solid rgba(255,255,255,0.35);
    color:#5c4333;
}

/* CART WRAPPER */
.cart-container{
    width:80%;
    margin:0 auto 60px;
}

/* CART CARD */
.cart-card{
    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);
    border-radius:25px;
    padding:25px;
    margin-bottom:25px;
    border:1px solid rgba(255,255,255,0.35);
}

/* SUMMARY */
.summary{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
    color:#5c4333;
    font-weight:500;
}

/* PRODUCT HEADER ROW (NEW) */
.product-header{
    display:flex;
    padding:10px 15px;
    font-size:13px;
    font-weight:600;
    color:#5c4333;
    opacity:0.7;
}

/* PRODUCTS ROW */
.product{
    display:flex;
    align-items:center;
    padding:12px 15px;
    margin:8px 0;
    border-radius:15px;
    background:rgba(255,255,255,0.35);
    font-size:14px;
    color:#5c4333;
}

/* FIXED COLUMN WIDTHS FOR ALIGNMENT */
.col-title{
    width:45%;
    font-weight:500;
}

.col-qty{
    width:15%;
    text-align:center;
}

.col-price{
    width:20%;
    text-align:center;
}

.col-total{
    width:20%;
    text-align:right;
    font-weight:600;
    color:#b08968;
}

/* TOTAL BADGE */
.total-badge{
    font-weight:700;
    color:#b08968;
}

</style>
</head>

<body>

<div class="header">
    <a href="users.php">⬅ Back</a>
    <span>Cart Details</span>
    <a href="logout.php">Logout</a>
</div>

<h1 class="title">User Cart</h1>

<div class="user-box">
    <h2><?php echo htmlspecialchars($userName); ?></h2>
</div>

<div class="cart-container">

<?php if (empty($userCarts)): ?>
    <div class="cart-card">
        <h3>No cart found for this user</h3>
    </div>
<?php endif; ?>

<?php foreach ($userCarts as $cart): ?>

    <div class="cart-card">

        <div class="summary">
            <div><strong>Cart ID:</strong> <?php echo $cart['id']; ?></div>
            <div><strong>Products:</strong> <?php echo $cart['totalProducts']; ?></div>
            <div class="total-badge">$<?php echo $cart['total']; ?></div>
        </div>

        <hr>

        <!-- HEADER ROW -->
        <div class="product-header">
            <div class="col-title">PRODUCT</div>
            <div class="col-qty">QTY</div>
            <div class="col-price">PRICE</div>
            <div class="col-total">TOTAL</div>
        </div>

        <!-- PRODUCTS -->
        <?php foreach ($cart['products'] as $p): ?>

            <div class="product">

                <div class="col-title">
                    <?php echo $p['title']; ?>
                </div>

                <div class="col-qty">
                    <?php echo $p['quantity']; ?>
                </div>

                <div class="col-price">
                    $<?php echo $p['price']; ?>
                </div>

                <div class="col-total">
                    $<?php echo $p['total']; ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php endforeach; ?>

</div>

</body>
</html>