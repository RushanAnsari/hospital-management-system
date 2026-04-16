<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) header("Location: login.php");

$user_id = $_SESSION['user'];
$doctors = mysqli_query($conn, "SELECT * FROM doctors");

if (isset($_POST['book'])) {
    $doc = $_POST['doctor'];
    $date = $_POST['date'];
    if (empty($date)) {
        $error = "Please select a date!";
    } else {
        mysqli_query($conn, "INSERT INTO appointments(user_id,doctor_id,date) VALUES($user_id,$doc,'$date')");

        header("Location: my-appointments.php");
        exit();
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<?php include("../assets/navbar.php"); ?>

<div class="overlay">
    <div class="container mt-5">

        <div class="card p-4 shadow">
            <h3>Book Appointment</h3>

            <?php if (isset($error)) echo "<p class = 'text-danger'>$error</p>"; ?>
            <form method="POST">

                <label>Select Doctor</label>
                <select name="doctor" class="form-control mb-3">
                    <?php while ($d = mysqli_fetch_assoc($doctors)) { ?>
                        <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
                    <?php } ?>
                </select>

                <label>Select Date</label>
                <input type="date" name="date" class="form-control mb-3" required>

                <button name="book" class="btn btn-primary">Book</button>

            </form>

        </div>
    </div>
</div>