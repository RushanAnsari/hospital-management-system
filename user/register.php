<?php
include("../config/db.php");

if(isset($_POST['register'])){
$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");

header("Location: dashboard.php");
exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<div class="overlay d-flex justify-content-center align-items-center">

<div class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">Register</h3>

<form method="POST">

<label>Name</label>
<input type="text" name="name" class="form-control mb-3" required>

<label>Email</label>
<input type="email" name="email" class="form-control mb-3" required>

<label>Password</label>
<input type="password" name="password" class="form-control mb-3" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

<p class="text-center mt-3">
Already have account? <a href="login.php">Login</a>
</p>

</div>
</div>