<?php
session_start();

if(isset($_POST['login'])){
    if($_POST['email']=="admin@gmail.com" && $_POST['password']=="1234"){
        $_SESSION['admin']= true;
        unset($_SESSION['user']);
        header("Location: dashboard.php");
        exit();
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<div class="overlay d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow" style="width:350px;">

<h3>Admin Login</h3>

<form method="POST">
    <label>Email</label>
<input type="email" name="email" class="form-control mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control mb-3">
<button name="login" class="btn btn-warning w-100">Login</button>
</form>

</div>
</div>