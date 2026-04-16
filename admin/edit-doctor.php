<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM doctors WHERE id=$id"));

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $spec = $_POST['spec'];

    mysqli_query($conn,"UPDATE doctors SET name='$name', specialization='$spec' WHERE id=$id");
    header("Location: view-doctor.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<?php include("../assets/navbar.php"); ?>

<div class="overlay">
<div class="container mt-5">

<div class="card p-4 shadow">
<h3>Edit Doctor</h3>

<form method="POST">

<label>Doctor Name</label>
<input type="text" name="name" value="<?= $data['name'] ?>" class="form-control mb-3" required>

<label>Specialization</label>
<input type="text" name="spec" value="<?= $data['specialization'] ?>" class="form-control mb-3" required>

<button name="update" class="btn btn-primary">Update Doctor</button>

</form>

</div>
</div>
</div>