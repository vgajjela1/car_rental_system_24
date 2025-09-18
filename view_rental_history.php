<?php
// Start the session
session_start();

// Check if the user is logged in and their user_id is set in the session
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if the user is not logged in
    header("Location: login.php");
    exit();
}

// Assign user_id from the session to the $customer_id variable
$customer_id = $_SESSION['user_id'];

// Include the database connection file
include 'mysql_connection.php';

// Fetch rental history for the logged-in user
$query = "
    SELECT Rentals.id, Cars.model, Cars.brand, Rentals.rental_date, Rentals.return_date, Rentals.status
    FROM Rentals
    JOIN Cars ON Rentals.car_id = Cars.id
    WHERE Rentals.customer_id = ?
";
$stmt = $dbc->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental History</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F4F6F6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #AED6F1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 800px;
        }

        h2 {
            color: #2C3E50;
            margin-bottom: 20px;
            font-size: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #BDC3C7;
        }

        th {
            background-color: #3498DB;
            color: white;
        }

        td {
            background-color: #F4F6F6;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
            color: #34495E;
        }

        .status {
            font-weight: bold;
            color: #27AE60; /* Default green for success */
        }

        .status.pending {
            color: #F39C12; /* Orange for pending */
        }

        .status.cancelled {
            color: #E74C3C; /* Red for cancelled */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Rental History</h2>
        <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Rental ID</th>
                <th>Car Model</th>
                <th>Car Brand</th>
                <th>Rental Date</th>
                <th>Return Date</th>
                <th>Status</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['model']; ?></td>
                    <td><?php echo $row['brand']; ?></td>
                    <td><?php echo $row['rental_date']; ?></td>
                    <td><?php echo $row['return_date'] ?? 'N/A'; ?></td>
                    <td class="status <?php echo strtolower($row['status']); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p class="message">No rental history available.</p>
        <?php endif; ?>

        <div class="back-button">
            <button onclick="window.location.href='user_dashboard.php'">Back to Dashboard</button>
        </div>
    </div>
    </div>
</body>
</html>
