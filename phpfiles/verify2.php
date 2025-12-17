<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "internal";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch tests and associated doctor details from the database
$test_query = "SELECT tests.test_id, tests.test_name, doctors.name AS doctor_name, doctors.email AS doctor_email 
               FROM tests 
               JOIN doctors ON tests.doctor_id = doctors.doctor_id";
$test_result = $conn->query($test_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $gender = $_POST['gender'];
    $test_id = $_POST['test_id']; // The selected test
    $doctor_id = $_POST['doctor_id']; // Doctor assigned based on test selection

    // Insert the patient and test information into the database
    $sql = "INSERT INTO book (name, address, contact, gender, test_id, doctor_id) 
            VALUES ('$name', '$address', '$contact', '$gender', '$test_id', '$doctor_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Test booking successful! Your doctor has been notified.";

        // Notify the doctor via email
        $doctor_query = "SELECT email FROM doctors WHERE doctor_id = '$doctor_id'";
        $doctor_result = $conn->query($doctor_query);
        $doctor = $doctor_result->fetch_assoc();

        // Prepare email content
        $subject = "Test Booking Notification";
        $message = "Dear Doctor,\n\nA patient has booked a test.\n\nPatient Details:\nName: $name\nContact: $contact\nTest: $test_id\n\nPlease review the booking.";

        // Send email
        mail($doctor['email'], $subject, $message);
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

