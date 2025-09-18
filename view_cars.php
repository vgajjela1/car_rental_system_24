<?php
include 'mysql_connection.php';

// Fetch all cars from the database
$result = $dbc->query("SELECT * FROM Cars");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Cars</title>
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
                flex: 1 1 100%; /* Full width on smaller screens */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>View All Cars</h2>
        <table>
            <tr>
                <th>Car ID</th>
                <th>Model</th>
                <th>Brand</th>
                <th>Availability</th>
                <th>Price per Day</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["model"]; ?></td>
                    <td><?php echo $row["brand"]; ?></td>
                    <td><?php echo $row["availability"] ? 'Available' : 'Unavailable'; ?></td>
                    <td>$<?php echo number_format($row["price_per_day"], 2); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <button class="tab" onclick="window.location.href='manager_dashboard.php'">Back to Dashboard</button>

        <button class="tab" onclick="window.location.href='logout.php'">Logout</button>
    </div>
</body>
</html>
