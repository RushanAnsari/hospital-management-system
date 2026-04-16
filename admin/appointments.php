<?php 
include("../config/db.php");

$res=mysqli_query($conn,"
SELECT a.*,u.name as user,d.name as doctor
FROM appointments a
JOIN users u ON a.user_id=u.id
JOIN doctors d ON a.doctor_id=d.id
");
?>

<table class="table">
    <tr><th>User</th><th>Doctor</th><th>Date</th></tr>

    <?php while($r=mysqli_fetch_assoc($res)){ ?>
    <tr>
        <td><?= $r['user'] ?></td>
        <td><?= $r['doctor'] ?></td>
        <td><?= $r['date'] ?></td>
    </tr>
    <?php } ?>
</table>