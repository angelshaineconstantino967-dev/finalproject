<?php
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $conf_pass = $_POST['confirm_password'];

    if (empty($name) || empty($username) || empty($email) || empty($pass)) {
        $error = "All fields are required.";
    } elseif ($pass !== $conf_pass) {
        $error = "Passwords do not match.";
    } else {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);

        if ($stmt->rowCount() > 0) {
            $error = "User already exists.";
        } else {

            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, username, email, password) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([$name, $username, $email, $hashed_password])) {
                header("Location: login.php?registered=true");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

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

    display:flex;
    justify-content:center;
    align-items:center;

    background: linear-gradient(135deg,#f7f1eb,#ead8c9,#d8c3b1);

    position:relative;
    overflow:hidden;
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

/* CARD */
.register-card{
    width:420px;

    background:rgba(255,255,255,0.28);
    backdrop-filter:blur(18px);

    border:1px solid rgba(255,255,255,0.35);
    border-radius:28px;

    padding:35px;

    z-index:10;

    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* TITLE */
.register-card h2{
    font-family:'Playfair Display', serif;
    text-align:center;
    margin-bottom:20px;
    color:#5c4333;
}

/* ERROR */
.error{
    background:rgba(255,100,100,0.2);
    color:#7a2d2d;

    padding:10px;
    border-radius:10px;

    font-size:13px;
    margin-bottom:15px;

    text-align:center;
}

/* INPUT */
.input-group{
    margin-bottom:12px;
}

label{
    font-size:12px;
    color:#6b5243;
    margin-bottom:5px;
    display:block;
}

input{
    width:100%;
    padding:12px;

    border-radius:12px;
    border:1px solid rgba(255,255,255,0.4);

    background:rgba(255,255,255,0.5);

    outline:none;
}

/* ROW */
.row{
    display:flex;
    gap:10px;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;

    border:none;
    border-radius:14px;

    background:linear-gradient(135deg,#b08968,#ddb892);
    color:white;

    font-weight:600;
    cursor:pointer;

    margin-top:10px;

    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
}

/* LINK */
.bottom-text{
    text-align:center;
    margin-top:15px;
    font-size:12px;
    color:#6b5243;
}

.bottom-text a{
    color:#b08968;
    text-decoration:none;
    font-weight:600;
}

</style>
</head>

<body>

<!-- BLOBS -->
<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<!-- REGISTER CARD -->
<div class="register-card">

    <h2>Create Account</h2>

    <?php if(isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="row">

            <div class="input-group" style="flex:1;">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="input-group" style="flex:1;">
                <label>Confirm</label>
                <input type="password" name="confirm_password" required>
            </div>

        </div>

        <button type="submit">Register</button>

    </form>

    <div class="bottom-text">
        Already have an account? <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>