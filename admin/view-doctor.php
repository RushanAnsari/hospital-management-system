<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])) header("Location: login.php");

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM doctors WHERE id=$id");
}

$res = mysqli_query($conn,"SELECT * FROM doctors");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<?php include("../assets/navbar.php"); ?>

<div class="overlay">
<div class="container mt-5">

<div class="card p-4 shadow">
<h3>Doctors List</h3>

<table class="table table-hover table-striped shadow">
<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Specialization</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['specialization'] ?></td>
<td>
<a href="edit-doctor.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-2">Edit</a>

<a href="?delete=<?= $row['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?')">
Delete
</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>