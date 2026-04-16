<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");

include("../config/db.php");
$id=$_SESSION['user'];
$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id=$id"));
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<?php include("../assets/navbar.php"); ?>

<div class="overlay">
<div class="container mt-5">

<div class="card p-4 shadow">
<h3>Welcome <?= $user['name'] ?></h3>

<a href="book-appointment.php" class="btn btn-success">Book Appointment</a>
<a href="my-appointments.php" class="btn btn-dark">My Appointments</a>
</div>

</div>
</div>