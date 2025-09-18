<?php
include 'mysql_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_id = $_POST['car_id'];
    $customer_id = $_POST['customer_id']; // Assuming session or other method identifies customer
    $rental_date = date('Y-m-d'); // Current date
    $return_date = $_POST['return_date']; // Get the return date from the form

    // Insert rental record
    $query = "INSERT INTO Rentals (car_id, customer_id, rental_date, return_date, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $dbc->prepare($query);
    $stmt->bind_param('iiss', $car_id, $customer_id, $rental_date, $return_date);
    if ($stmt->execute()) {
        // Mark car as unavailable
        $dbc->query("UPDATE Cars SET availability = 0 WHERE id = $car_id");
        $message = "Car rented successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Car</title>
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
            max-width: 600px;
        }

        h2 {
            color: #2C3E50;
            margin-bottom: 20px;
            font-size: 28px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }

        label {
            font-size: 16px;
            color: #34495E;
            margin-bottom: 5px;
        }

        input[type="number"],
        input[type="date"] {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #BDC3C7;
            border-radius: 6px;
            width: 80%;
            box-sizing: border-box;
        }

        button {
            padding: 12px 30px;
            background-color: #3498DB;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2E86C1;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
            color: #27AE60; /* Success green */
        }

        .message.error {
            color: #E74C3C; /* Error red */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Rent a Car</h2>
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? '' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <label for="car_id">Car ID:</label>
            <input type="number" name="car_id" required>
            <label for="customer_id">Your ID:</label>
            <input type="number" name="customer_id" required>
            <label for="return_date">Return Date:</label>
            <input type="date" name="return_date" required>
            <button type="submit">Rent Car</button>
        </form>

        <div class="back-button">
            <button onclick="window.location.href='user_dashboard.php'">Back to Dashboard</button>
        </div>
    </div>
    </div>
</body>
</html>
