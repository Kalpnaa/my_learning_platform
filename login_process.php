<?php
// Start the session
session_start();

// Include the database connection file
require_once 'config/db.php';

// Initialize variables
$email = $password = '';
$email_err = $password_err = '';

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Check for empty inputs before querying the database
    if (empty($email_err) && empty($password_err)) {
        // Prepare a select statement
        $sql = "SELECT id, username, email, password FROM users WHERE email = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_email);
            $param_email = $email;

            if ($stmt->execute()) {
                $stmt->store_result();

                // Check if email exists, if yes then verify password
                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $username, $db_email, $hashed_password);
                    if ($stmt->fetch()) {
                        if (password_verify($password, $hashed_password)) {
                            // Password is correct, so start a new session

                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["email"] = $db_email; // Storing email too for convenience

                            // Redirect user to dashboard page
                            header("location: dashboard.php");
                            exit();
                        } else {
                            // Password is not valid
                            $password_err = "The password you entered was not valid.";
                        }
                    }
                } else {
                    // Email doesn't exist
                    $email_err = "No account found with that email.";
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }

    // If there were any errors, send them back to the login modal (via JavaScript alert for now)
    if (!empty($email_err) || !empty($password_err)) {
        echo "<script>alert('Login failed!\\n";
        echo "Email: " . $email_err . "\\n";
        echo "Password: " . $password_err . "');</script>";
        echo "<p>Return to <a href='index.php'>Home</a></p>";
    }
}

// Close connection
$conn->close();
?>