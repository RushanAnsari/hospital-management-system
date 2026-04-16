<?php 
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">Hospital System</a>

<div>

<!-- USER NAV -->
<?php if(isset($_SESSION['user']) && !isset($_SESSION['admin'])){ ?>
<a href="../user/dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="../user/book-appointment.php" class="btn btn-success btn-sm">Book</a>
<a href="../user/my-appointments.php" class="btn btn-info btn-sm">My Appointments</a>
<a href="../user/logout.php" class="btn btn-danger btn-sm">Logout</a>
<?php } ?>

<!-- ADMIN NAV -->
<?php if(isset($_SESSION['admin'])){ ?>
<a href="../admin/dashboard.php" class="btn btn-warning btn-sm">Dashboard</a>
<a href="../admin/add-doctor.php" class="btn btn-primary btn-sm">Add Doctor</a>
<a href="../admin/view-doctor.php" class="btn btn-light btn-sm">View Doctors</a>
<a href="../admin/appointments.php" class="btn btn-info btn-sm">Appointments</a>
<a href="../admin/logout.php" class="btn btn-danger btn-sm">Logout</a>
<?php } ?>

</div>
</div>
</nav>