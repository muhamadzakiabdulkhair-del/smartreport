<?php

session_start();

require 'config/database.php';

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $pdo->prepare("
SELECT * FROM users
WHERE email=?
");

$stmt->execute([$email]);

$user = $stmt->fetch();

if(
$user &&
password_verify(
$password,
$user['password']
)
){

$_SESSION['user'] = $user;

if($user['role']=='admin'){

header("Location: admin/dashboard.php");

}else{

header("Location: user/dashboard.php");

}

exit;

}else{

$error = "Email atau Password salah";

}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login SmartReport</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
height:100vh;
overflow:hidden;
background:
linear-gradient(
135deg,
#0d6efd,
#084298
);
}

/* WRAPPER */

.login-wrapper{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

/* CARD */

.login-card{
width:100%;
max-width:1100px;
height:650px;
background:rgba(255,255,255,0.12);
backdrop-filter:blur(20px);
border-radius:30px;
overflow:hidden;
display:flex;
box-shadow:0 20px 50px rgba(0,0,0,0.2);
}

/* LEFT */

.login-left{
flex:1;
padding:60px;
display:flex;
flex-direction:column;
justify-content:center;
color:white;
background:
linear-gradient(
180deg,
rgba(255,255,255,0.08),
rgba(255,255,255,0.03)
);
}

.login-left h1{
font-size:60px;
font-weight:700;
margin-bottom:20px;
}

.login-left p{
font-size:18px;
line-height:1.8;
opacity:0.95;
}

.logo-icon{
font-size:80px;
margin-bottom:30px;
}

/* RIGHT */

.login-right{
flex:1;
background:white;
display:flex;
justify-content:center;
align-items:center;
padding:50px;
}

/* FORM */

.login-form{
width:100%;
max-width:400px;
}

.login-form h2{
font-size:40px;
font-weight:700;
margin-bottom:10px;
}

.login-form p{
color:#6c757d;
margin-bottom:30px;
}

.form-control{
height:55px;
border-radius:15px;
border:1px solid #dee2e6;
padding-left:15px;
}

.form-control:focus{
box-shadow:none;
border-color:#0d6efd;
}

.btn-login{
height:55px;
border-radius:15px;
font-weight:600;
font-size:17px;
transition:0.3s;
}

.btn-login:hover{
transform:translateY(-3px);
}

/* MOBILE */

@media(max-width:991px){

body{
overflow:auto;
}

.login-card{
flex-direction:column;
height:auto;
}

.login-left{
text-align:center;
padding:40px;
}

.login-left h1{
font-size:42px;
}

}

</style>

</head>

<body>

<div class="login-wrapper">

<div class="login-card">

<!-- LEFT -->

<div class="login-left">

<div class="logo-icon">
<i class="bi bi-buildings"></i>
</div>

<h1>
SmartReport
</h1>

<p>

Sistem pelaporan fasilitas umum rusak berbasis Smart City modern untuk membantu masyarakat melaporkan kerusakan secara cepat, transparan, dan realtime.

</p>

</div>

<!-- RIGHT -->

<div class="login-right">

<div class="login-form">

<h2>
Login
</h2>

<p>
Masuk ke dashboard SmartReport
</p>

<?php if(isset($error)): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
name="login"
class="btn btn-primary btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

<div class="text-center mt-4">

Belum punya akun?

<a href="register.php"
class="text-decoration-none">

Daftar

</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>