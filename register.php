<?php
// Include the database connection file
include('mysql_connection.php');

// Initialize the error message variable
$errorMessage = '';

// Function to handle form submission
function handleRegistration() {
    global $dbc, $errorMessage;

    // Get user input
    $username = mysqli_real_escape_string($dbc, $_POST['username']);
    $email = mysqli_real_escape_string($dbc, $_POST['email']);
    $password = mysqli_real_escape_string($dbc, $_POST['password']);
    $name = mysqli_real_escape_string($dbc, $_POST['name']);
    $phone = mysqli_real_escape_string($dbc, $_POST['phone']);
    $address = mysqli_real_escape_string($dbc, $_POST['address']);
    $role = 'user'; // Default role for new registrations

    // Begin transaction
    $dbc->begin_transaction();
    try {
        // Insert into Users table
        $userQuery = "INSERT INTO Users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $userStmt = $dbc->prepare($userQuery);

        if ($userStmt) {
            $userStmt->bind_param("ssss", $username, $email, $password, $role);

            if ($userStmt->execute()) {
                // Get the user ID of the newly created user
                $user_id = $userStmt->insert_id;

                // Insert into Customers table
                $customerQuery = "INSERT INTO Customers (user_id, name, phone, address) VALUES (?, ?, ?, ?)";
                $customerStmt = $dbc->prepare($customerQuery);

                if ($customerStmt) {
                    $customerStmt->bind_param("isss", $user_id, $name, $phone, $address);

                    if ($customerStmt->execute()) {
                        // Commit transaction on success
                        $dbc->commit();
                        echo "<script>alert('Registration successful. Redirecting to login page.');</script>";
                        echo "<script>window.location.href = 'home.php';</script>";
                        exit();
                    } else {
                        throw new Exception("Failed to register customer details.");
                    }
                } else {
                    throw new Exception("Failed to prepare customer query.");
                }
            } else {
                throw new Exception("Failed to register user.");
            }
        } else {
            throw new Exception("Failed to prepare user query.");
        }
    } catch (Exception $e) {
        // Rollback on error
        $dbc->rollback();
        $errorMessage = "Registration failed: " . $e->getMessage();
    }
}

// Check if the registration form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    handleRegistration();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F8F9F9;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #333;
        }

        .registration-container {
            background-color: #AED6F1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        h1 {
            color: #2C3E50;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            color: #34495E;
            text-align: left;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #BDC3C7;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input[type="submit"] {
            background-color: #3498DB;
            color: #fff;
            padding: 12px 0;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #2E86C1;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            color: #34495E;
        }

        p a {
            color: #3498DB;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="registration-container">
    <h1>Car Rental System - Register</h1>

    <?php
    // Display error message if any
    if (!empty($errorMessage)) {
        echo "<p class='error-message'>$errorMessage</p>";
    }
    ?>

    <form method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" required>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <label for="name">Full Name:</label>
        <input type="text" name="name" required>

        <label for="phone">Phone Number:</label>
        <input type="text" name="phone" required>

        <label for="address">Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <input type="submit" value="Register">
    </form>
    <p>Already have an account? <a href="home.php">Login here</a>.</p>
</div>
</body>
</html>
