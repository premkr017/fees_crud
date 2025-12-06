<?php
include 'config.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM fees WHERE id=$id"));

if (isset($_POST['update'])) {
    $name   = $_POST['student_name'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $date   = $_POST['date'];

    mysqli_query($conn, 
        "UPDATE fees SET 
         student_name='$name',
         amount='$amount',
         status='$status',
         date='$date'
         WHERE id=$id"
    );

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Fees</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">
<h2>Edit Fees</h2>

<form method="POST">

    <input type="text" name="student_name" value="<?= $data['student_name'] ?>" required>
    <input type="number" name="amount" value="<?= $data['amount'] ?>" required>

    <select name="status" required>
        <option value="Paid"   <?= $data['status']=='Paid'?'selected':'' ?>>Paid</option>
        <option value="Unpaid" <?= $data['status']=='Unpaid'?'selected':'' ?>>Unpaid</option>
    </select>

    <input type="date" name="date" value="<?= $data['date'] ?>" required>

    <button class="btn" name="update">Update Fees</button>
</form>

<a class="back" href="index.php">← Back</a>
</div>

</body>
</html>
