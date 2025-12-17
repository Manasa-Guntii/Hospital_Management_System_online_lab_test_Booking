<?php 
include 'conn.php';

if (isset($_GET['book_id'])) {
    $bookId = intval($_GET['book_id']); // Sanitize book_id
    $sel = "SELECT * FROM booked_test WHERE book_id = $bookId";
    $qry = mysqli_query($conn, $sel);

    if (!$qry || mysqli_num_rows($qry) == 0) {
        die("No booking found for the provided ID.");
    }

    $data = mysqli_fetch_assoc($qry);
} else {
    die("No booking ID provided.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <title>Booking Details</title>
</head>
<body>
<div class="container">
    <h2 class="text-center">Appointment Details</h2>
    <table class="table table-bordered">
        <tr>
            <th>Patient Name</th>
            <td><?= htmlspecialchars($data['name']); ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?= htmlspecialchars($data['address']); ?></td>
        </tr>
        <tr>
            <th>Test</th>
            <td><?= htmlspecialchars($data['test_name']); ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?= htmlspecialchars($data['phone']); ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?= htmlspecialchars($data['gender']); ?></td>
        </tr>
        <tr>
            <th>Appointment Date</th>
            <td><?= htmlspecialchars($data['b_date']); ?></td>
        </tr>
        <tr>
            <th>Time Slot</th>
            <td><?= htmlspecialchars($data['slot']); ?></td>
        </tr>
    </table>
    <div class="text-center">
        <!-- Back to Login Button -->
        <a href="login.php" class="btn btn-primary">Back to Login</a>
        
        <!-- Edit Button -->
        <a href="test.php?book_id=<?= $bookId; ?>" class="btn btn-warning">Edit</a>

        <!-- Pay Now Button -->
        <a href="pay.html?book_id=<?= $bookId; ?>" class="btn btn-success">Pay Now</a>
    </div>
</div>
</body>
</html>
