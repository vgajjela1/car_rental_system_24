<?php
include 'mysql_connection.php';

// Fetch available cars
$query = "SELECT * FROM Cars WHERE availability = 1";
$result = $dbc->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Cars</title>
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
            color: #34495E;
        }

        tr:hover td {
            background-color: #D6EAF8; /* Light blue hover effect */
            transition: background-color 0.3s ease;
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
        <h2>Browse Available Cars</h2>
        <table>
            <tr>
                <th>Car ID</th>
                <th>Model</th>
                <th>Brand</th>
                <th>Price Per Day</th>
                <th>Availability</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['model']; ?></td>
                    <td><?php echo $row['brand']; ?></td>
                    <td><?php echo $row['price_per_day']; ?></td>
                    <td><?php echo $row['availability'] ? 'Available' : 'Not Available'; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <button class="tab" onclick="window.location.href='user_dashboard.php'">Back to Dashboard</button>
    </div>
</body>
</html>
