<?php
session_start();
include("../config/db.php");

if(isset($_POST['add'])){
    $name=$_POST['name'];
    $spec=$_POST['spec'];

    mysqli_query($conn,"INSERT INTO doctors(name,specialization) VALUES('$name','$spec')");
}
?>

<?php include("../assets/navbar.php"); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
<div class="card p-4 shadow">

<h3>Add Doctor</h3>

<form method="POST">

<label>Doctor Name</label>
<input type="text" name="name" class="form-control mb-3" required>

<label>Specialization</label>
<input type="text" name="spec" class="form-control mb-3" required>
<button name="add" class="btn btn-primary">Add Doctor</button>
</form>

</div>
</div>