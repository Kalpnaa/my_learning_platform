<?php
// Start the session to access user_id
session_start();

// Include the database connection file.
// IMPORTANT: Adjust this path if your db.php is in a different location (e.g., config/db.php)
require_once 'config/db.php';

// Check if the request method is POST and if the user is logged in
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {

    // Get the user ID from the session
    $user_id = $_SESSION["id"];

    // Retrieve data from the POST request, sanitize/trim as needed
    $current_skills = trim($_POST["skills"]);
    $learning_goals = trim($_POST["goals"]);
    $time_commitment = trim($_POST["time_commitment"]);

    // Validate inputs (basic validation for demonstration)
    if (empty($learning_goals) || empty($time_commitment)) {
        // You could set a session flash message here and redirect back to dashboard
        echo "<script>alert('Please fill in both learning goals and time commitment.'); window.location.href='dashboard.php';</script>";
        exit();
    }

    // SQL query to insert or update user goals.
    // We use INSERT ... ON DUPLICATE KEY UPDATE. This means:
    // If a row with this user_id already exists, update it.
    // If not, insert a new row.
    // For this to work, 'user_id' in the 'user_goals' table MUST be a UNIQUE key.
    $sql = "INSERT INTO user_goals (user_id, current_skills, learning_goals, time_commitment)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            current_skills = VALUES(current_skills),
            learning_goals = VALUES(learning_goals),
            time_commitment = VALUES(time_commitment)";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        // 'isss' -> i for integer (user_id), s for string (skills, goals, time_commitment)
        $stmt->bind_param("isss", $user_id, $current_skills, $learning_goals, $time_commitment);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Redirect back to the dashboard with a success parameter (optional, for feedback)
            header("location: dashboard.php?goals_saved=1");
            exit(); // Always exit after a header redirect
        } else {
            // Error handling if the query fails
            echo "Oops! Something went wrong saving your goals. Please try again later. Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Database prepare error: " . $conn->error;
    }

} else {
    // If not a POST request or user is not logged in, redirect to index page
    header("location: index.php");
    exit();
}

// Close database connection
$conn->close();
?>