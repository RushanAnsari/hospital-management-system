<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])) header("Location: login.php");

$id = $_SESSION['user'];

if(isset($_GET['cancel'])){
    $cancel_id = $_GET['cancel'];
    mysqli_query($conn,"DELETE FROM appointments WHERE id=$cancel_id");
}

$res = mysqli_query($conn,"
SELECT a.*, d.name as doctor 
FROM appointments a
JOIN doctors d ON a.doctor_id=d.id
WHERE a.user_id=$id
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<?php include("../assets/navbar.php"); ?>

<div class="overlay">
<div class="container mt-5">

<div class="card p-4 shadow">
<h3>My Appointments</h3>

<table class="table table-hover table-striped shadow">
<tr>
<th>Doctor</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['doctor'] ?></td>
<td><?= $row['date'] ?></td>
<td>
<a href="?cancel=<?= $row['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Cancel appointment?')">
Cancel
</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>