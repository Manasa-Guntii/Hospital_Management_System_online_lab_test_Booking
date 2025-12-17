<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "internal");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Lab Tests
$sql = "SELECT * FROM lab_test";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Tests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #007bff;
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
        .test-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            margin: 15px 0;
            padding: 15px;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .test-card:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .test-card h3 {
            color: #007bff;
            font-size: 20px;
        }
        .test-card p {
            font-size: 16px;
            line-height: 1.5;
        }
        .no-results {
            color: #f44336;
            font-size: 18px;
            text-align: center;
        }
        #searchBar {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .mic-btn {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>
<body>

<header>
    Lab Tests & Costs
</header>

<div class="container">
    <input type="text" id="searchBar" placeholder="Search for a lab test...">
    <button class="mic-btn" onclick="startSpeechToText()">🎤 Use Voice</button>

    <div id="labTests">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="test-card" data-name="<?php echo strtolower($row['test_name']); ?>">
                    <h3><?php echo $row["test_name"]; ?></h3>
                    <p><strong>Cost:</strong> ₹<?php echo $row["test_cost"]; ?></p>
                </div>
                <?php
            }
        } else {
            echo "<p class='no-results'>No lab tests available.</p>";
        }

        $conn->close();
        ?>
    </div>
</div>


</body>
</html>
