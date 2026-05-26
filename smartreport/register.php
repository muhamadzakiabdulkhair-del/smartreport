<?php

require 'config/database.php';

if(isset($_POST['register'])){

    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $no_hp = htmlspecialchars($_POST['no_hp']);

    $password =
    password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $stmt = $pdo->prepare(
        "INSERT INTO users
        (nama,email,no_hp,password)
        VALUES(?,?,?,?)"
    );

    $stmt->execute([
        $nama,
        $email,
        $no_hp,
        $password
    ]);

    header("Location: login.php");
}
?>

<!doctype html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2>Register SmartReport</h2>

<form method="POST">

<input type="text"
name="nama"
class="form-control mb-3"
placeholder="Nama Lengkap"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="text"
name="no_hp"
class="form-control mb-3"
placeholder="Nomor HP"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
name="register"
class="btn btn-primary w-100">

Daftar

</button>

</form>

</div>

</body>
</html>