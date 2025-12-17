<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "internal");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Endocrinologists
$sql = "SELECT * FROM doctors WHERE specialization = 'Endocrinologist'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endocrinologists</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #ff4c4c;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .doctor-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            margin: 15px 0;
            padding: 15px;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .doctor-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .doctor-card h3 {
            color: #ff4c4c;
            font-size: 22px;
        }
        .doctor-card p {
            font-size: 16px;
            line-height: 1.5;
        }
        .doctor-card .email {
            color: #007bff;
            text-decoration: none;
        }
        .no-results {
            color: #f44336;
            font-size: 18px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    Endocrinologists Information
</header>

<div class="container">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="doctor-card">
                <h3>Dr. <?php echo $row["name"]; ?></h3>
                <p><strong>Doctor ID:</strong> <?php echo $row["doctor_id"]; ?></p>
                <p><strong>Email:</strong> <a href="mailto:<?php echo $row["email"]; ?>" class="email"><?php echo $row["email"]; ?></a></p>
                <p><strong>Contact Number:</strong> <?php echo $row["contact_number"]; ?></p>
            </div>
            <?php
        }
    } else {
        echo "<p class='no-results'>No Endocrinologists found.</p>";
    }

    $conn->close();
    ?>
</div>

</body>
</html>
