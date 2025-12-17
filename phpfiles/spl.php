<?php
// Ensure the correct content type is set to display the page as HTML
header("Content-Type: text/html; charset=UTF-8");

require_once('conn.php');

// Get the specialist value from the URL query parameter
$specialist = isset($_GET['specialist']) ? $_GET['specialist'] : '';

// Fetch doctors' data from the database, with filtering based on specialist
$query = "SELECT name, specialization, contact_number FROM doctors";

// If a specialist was provided, add it to the query
if (!empty($specialist)) {
    $specialist = mysqli_real_escape_string($conn, $specialist);
    $query .= " WHERE specialization LIKE '%$specialist%'";
}

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <title>Specialist List</title>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Doctors - <?php echo htmlspecialchars($specialist); ?></h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Specialization</th>
                    <th>Contact Number</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['specialization']); ?></td>
                        <td><?= htmlspecialchars($row['contact_number']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <!-- Back Button -->
        <div class="text-center">
            <a href="patientlist.php" class="btn btn-primary">Back to Patient List</a>
        </div>
    </div>
</body>
</html>
