<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$host = 'localhost'; // Database host
$username = 'root';  // Database username
$password = '';      // Database password (default is empty for local servers)
$dbname = 'feedback_db'; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Feedback submission logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $feedback = htmlspecialchars(trim($_POST['feedback']));

    // Prepare the SQL query to insert feedback
    $sql = "INSERT INTO feedbackwar (name, email, feedback) VALUES (?, ?, ?)";

    // Prepare and bind
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sss", $name, $email, $feedback);

        // Execute the statement
        if ($stmt->execute()) {
            echo "<p>Thank you for your feedback!</p>";
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<p>Error preparing the SQL query: " . $conn->error . "</p>";
    }
}

// Close the connection
$conn->close();
?>
