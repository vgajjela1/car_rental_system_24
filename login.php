<?php
include 'mysql_connection.php';

// Start the session to store user ID
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Use prepared statements to prevent SQL injection
    $stmt = $dbc->prepare("SELECT id, username, password, role FROM Users WHERE username = ?");
    $stmt->bind_param("s", $username); // "s" indicates a string parameter for username
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if ($password === $user["password"]) {  // Simple password comparison (not recommended for production)
            // Store user ID and other info in session
            $_SESSION['user_id'] = $user["id"];
            $_SESSION['username'] = $user["username"];
            $_SESSION['role'] = $user["role"];

            // Redirect based on role directly after login
            if ($user["role"] === "manager") {
                header("Location: manager_dashboard.php"); // Redirect to manager dashboard
                exit();
            } else {
                $_SESSION['user_id'] = $user["id"];
                header("Location: user_dashboard.php"); // Redirect to user dashboard
                exit();
            }
        } else {
            // Redirect to error page if password is incorrect
            header("Location: error_page.php");
            exit();
        }
    } else {
        // Redirect to error page if username doesn't exist
        header("Location: error_page.php");
        exit();
    }

    $stmt->close(); // Close the prepared statement
}

mysqli_close($dbc); // Close the database connection
?>
