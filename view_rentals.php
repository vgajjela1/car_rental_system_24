<?php
include 'mysql_connection.php';

// Query to join Rentals, Cars, and Customers tables
$query = "
    SELECT 
        Rentals.id AS rental_id, 
        Cars.model AS car_model, 
        Customers.name AS customer_name, 
        Rentals.rental_date, 
        Rentals.return_date 
    FROM Rentals
    INNER JOIN Cars ON Rentals.car_id = Cars.id
    INNER JOIN Customers ON Rentals.customer_id = Customers.id
";

$result = $dbc->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Rentals</title>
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
            margin-bottom: 30px;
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

        .tabs {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .tab {
            padding: 12px 30px;
            background-color: #3498DB;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            flex: 1 1 calc(33.33% - 20px);
            text-align: center;
        }

        .tab:hover {
            background-color: #2E86C1;
        }

        @media (max-width: 768px) {
            .tab {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>View Rentals</h2>
        <div class="tabs">
            <button class="tab" onclick="window.location.href='view_cars.php'">View Cars</button>
            <button class="tab" onclick="window.location.href='manager_dashboard.php'">Back to Dashboard</button>
            <button class="tab" onclick="window.location.href='logout.php'">Logout</button>
        </div>
        <table>
            <tr>
                <th>Rental ID</th>
                <th>Car Model</th>
                <th>Customer Name</th>
                <th>Rental Date</th>
                <th>Return Date</th>
            </tr>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row["rental_id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["car_model"]); ?></td>
                        <td><?php echo htmlspecialchars($row["customer_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["rental_date"]); ?></td>
                        <td><?php echo htmlspecialchars($row["return_date"]); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No rentals found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
