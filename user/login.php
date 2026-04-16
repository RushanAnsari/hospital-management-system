<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user=mysqli_fetch_assoc($res);

if($user && password_verify($password,$user['password'])){
$_SESSION['user']=$user['id'];

unset($_SESSION['admin']);
header("Location: dashboard.php");
exit();
}
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<div class="overlay d-flex justify-content-center align-items-center">

<div class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">Login</h3>

<?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

<form method="POST">

<label>Email</label>
<input type="email" name="email" class="form-control mb-3" required>

<label>Password</label>
<input type="password" name="password" class="form-control mb-3" required>

<button name="login" class="btn btn-primary w-100">Login</button>

</form>

<p class="text-center mt-3">
Don't have account? <a href="register.php">Register</a>
</p>

</div>
</div>