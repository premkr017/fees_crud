<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM fees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fees Records</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<h1>Fees Records</h1>

<a href="add.php" class="btn">+ Add Fees</a>

<table>
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php while ($f = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $f['id'] ?></td>
        <td><?= $f['student_name'] ?></td>
        <td>₹<?= $f['amount'] ?></td>
        <td>
            <?php if ($f['status'] == "Paid") { ?>
                <span class="paid">Paid</span>
            <?php } else { ?>
                <span class="unpaid">Unpaid</span>
            <?php } ?>
        </td>
        <td><?= $f['date'] ?></td>

        <td>
            <a class="edit" href="edit.php?id=<?= $f['id'] ?>">Edit</a>
            <a class="delete" href="delete.php?id=<?= $f['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>

</body>
</html>
