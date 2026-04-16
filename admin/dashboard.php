<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");

include("../config/db.php");

$users=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$docs=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM doctors"));
$app=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM appointments"));
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<?php include("../assets/navbar.php"); ?>

<div class="overlay">
<div class="container mt-5">

<h2 class="mb-4 text-white">Admin Dashboard</h2>

<div class="row">

<div class="col-md-4">
<div class="card text-center p-3 shadow">
<h4>Users</h4>
<h2><?= $users ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card text-center p-3 shadow">
<h4>Doctors</h4>
<h2><?= $docs ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card text-center p-3 shadow">
<h4>Appointments</h4>
<h2><?= $app ?></h2>
</div>
</div>

</div>

</div>
</div>