<?php
session_start();
require 'config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Login Process
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $login_input = trim($_POST['login_input']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$login_input, $login_input]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid username/email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DummyJSON API Web App</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins', sans-serif;
    height:100vh;
    overflow:hidden;

    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(
    135deg,
    #f7f1eb,
    #ead8c9,
    #d8c3b1
    );

    position:relative;
}

/* Decorative Background Elements */

.blob{
    position:absolute;
    border-radius:50%;
    filter:blur(10px);
    opacity:0.5;
}

.blob1{
    width:350px;
    height:350px;
    background:#e6cdb5;
    top:-100px;
    left:-100px;
}

.blob2{
    width:250px;
    height:250px;
    background:#c8a98d;
    bottom:-80px;
    right:-80px;
}

.blob3{
    width:180px;
    height:180px;
    background:#f2dfcf;
    top:120px;
    right:120px;
}

/* Main Glass Card */

.container{
    width:430px;

    padding:45px;

    border-radius:30px;

    background:rgba(255,255,255,0.30);

    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.35);

    box-shadow:
    0 8px 32px rgba(0,0,0,0.08);

    position:relative;
    z-index:10;

    text-align:center;

    animation:fadeIn 1s ease;
}

/* Logo */

.logo{
    width:90px;
    height:90px;

    margin:auto;
    margin-bottom:25px;

    border-radius:50%;

    background:
    linear-gradient(
    135deg,
    #b08968,
    #ddb892
    );

    display:flex;
    justify-content:center;
    align-items:center;

    color:white;

    font-size:36px;
    font-weight:bold;

    box-shadow:
    0 8px 20px rgba(176,137,104,0.3);
}

/* Heading */

h1{
    font-family:'Playfair Display', serif;
    font-size:26px;

    color:#5c4333;

    line-height:1.2;

    margin-bottom:15px;
}
/* Error Message */

.error{
    background:#f8d7da;
    color:#842029;

    padding:14px;

    border-radius:12px;

    margin-bottom:20px;

    font-size:14px;
}

/* Input Group */

.input-group{
    text-align:left;
    margin-bottom:20px;
}

.input-group label{
    display:block;

    margin-bottom:8px;

    color:#5c4333;

    font-size:14px;

    font-weight:500;
}

/* Inputs */

.input-group input{
    width:100%;

    padding:15px 18px;

    border:none;
    outline:none;

    border-radius:16px;

    background:rgba(255,255,255,0.55);

    font-size:15px;

    color:#5c4333;

    transition:0.3s ease;
}

.input-group input::placeholder{
    color:#a18878;
}

.input-group input:focus{
    background:white;

    box-shadow:
    0 0 0 3px rgba(176,137,104,0.15);
}

/* Login Button */

.login-btn{
    width:100%;

    padding:15px;

    border:none;

    border-radius:16px;

    background:
    linear-gradient(
    135deg,
    #b08968,
    #ddb892
    );

    color:white;

    font-size:16px;
    font-weight:600;

    cursor:pointer;

    margin-top:10px;

    transition:all 0.3s ease;

    box-shadow:
    0 8px 18px rgba(176,137,104,0.25);
}

.login-btn:hover{
    transform:translateY(-3px);

    box-shadow:
    0 12px 25px rgba(176,137,104,0.35);
}

/* Divider */

.divider{
    margin:28px 0;

    display:flex;
    align-items:center;

    color:#8a7465;

    font-size:13px;
}

.divider::before,
.divider::after{
    content:"";

    flex:1;

    height:1px;

    background:rgba(176,137,104,0.25);
}

.divider span{
    padding:0 12px;
}

/* Register */

.register-link{
    color:#7b6758;
    font-size:14px;
}

.register-link a{
    color:#8b5e3c;
    text-decoration:none;
    font-weight:600;
}

.register-link a:hover{
    text-decoration:underline;
}

/* Background Text */

.bg-text{
    position:absolute;

    font-size:130px;

    font-family:'Playfair Display', serif;

    color:rgba(255,255,255,0.15);

    bottom:20px;
    left:20px;

    z-index:1;

    user-select:none;
}

/* Animation */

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

/* Responsive */

@media(max-width:500px){

    .container{
        width:90%;
        padding:35px 25px;
    }

    h1{
        font-size:34px;
    }

    .bg-text{
        font-size:80px;
    }
}

</style>

</head>

<body>

<!-- Decorative Shapes -->

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<!-- Background Text -->

<div class="bg-text">
    Nude
</div>

<!-- Login Card -->

<div class="container">

    <div class="logo">
        D
    </div>

    <h1>
        DummyJSON API<br>
        Web App
    </h1>

    <!-- Error -->

    <?php if(isset($error)): ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- Login Form -->

    <form method="POST">

        <div class="input-group">
            <label>Email or Username</label>

            <input
                type="text"
                name="login_input"
                placeholder="Enter your username or email"
                required
            >
        </div>

        <div class="input-group">
            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <div class="divider">
        <span>Secure Authentication</span>
    </div>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">
            Register Here
        </a>
    </div>

</div>

</body>
</html>