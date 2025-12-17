<!-- login_action.php -->
<?php
session_start();

$servername = "localhost";
$username = "root"; // MySQL default username
$password = "";     // MySQL default password (empty in XAMPP/WAMP)
$dbname = "internal"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['name'];
    $password = $_POST['password'];

    // Query to check if user exists with matching credentials
    $sql = "SELECT * FROM doctors WHERE name='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['name'] = $username;
        header("Location: patientlist.php");
    } else {
        echo "Invalid username or password.";
    }
}

$conn->close();
?>

