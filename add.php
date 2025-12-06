<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $name   = $_POST['student_name'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $date   = $_POST['date'];

    mysqli_query($conn, "INSERT INTO fees (student_name,amount,status,date)
                         VALUES ('$name','$amount','$status','$date')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Fees</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">
<h2>Add Fees</h2>

<form method="POST">
    <input type="text" name="student_name" placeholder="Student Name" required>
    <input type="number" name="amount" placeholder="Amount" required>

    <select name="status" required>
        <option value="">Select Status</option>
        <option value="Paid">Paid</option>
        <option value="Unpaid">Unpaid</option>
    </select>

    <input type="date" name="date" required>

    <button class="btn" name="submit">Save Fees</button>
</form>

<a class="back" href="index.php">← Back</a>
</div>

</body>
</html>
