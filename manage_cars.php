<?php
include 'mysql_connection.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"];
    $car_id = $_POST["car_id"] ?? null;
    $car_model = $_POST["car_model"] ?? null;
    $car_brand = $_POST["car_brand"] ?? null;
    $car_availability = $_POST["car_availability"] ?? null;
    $price_per_day = $_POST["price_per_day"] ?? null;

    try {
        if ($action === "add") {
            if (empty($car_model) || empty($car_brand) || !isset($car_availability) || empty($price_per_day)) {
                throw new Exception("All fields are required to add a car.");
            }

            $stmt = $dbc->prepare("INSERT INTO Cars (model, brand, availability, price_per_day) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssdi", $car_model, $car_brand, $car_availability, $price_per_day);
            $stmt->execute();
            $message = "Car added successfully!";
        } elseif ($action === "update") {
            if (empty($car_id) || empty($car_model) || empty($car_brand) || !isset($car_availability) || empty($price_per_day)) {
                throw new Exception("All fields, including Car ID, are required to update a car.");
            }

            $stmt = $dbc->prepare("UPDATE Cars SET model = ?, brand = ?, availability = ?, price_per_day = ? WHERE id = ?");
            $stmt->bind_param("ssdii", $car_model, $car_brand, $car_availability, $price_per_day, $car_id);
            $stmt->execute();
            $message = "Car updated successfully!";
        } elseif ($action === "delete") {
            if (empty($car_id)) {
                throw new Exception("Car ID is required to delete a car.");
            }

            $stmt = $dbc->prepare("DELETE FROM Cars WHERE id = ?");
            $stmt->bind_param("i", $car_id);
            $stmt->execute();
            $message = "Car deleted successfully!";
        } else {
            throw new Exception("Invalid action selected.");
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #aed6f1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 28px;
        }

        p {
            font-size: 16px;
            color: #34495e;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-size: 16px;
            color: #34495e;
            margin-bottom: 8px;
            text-align: left;
        }

        input, select {
            padding: 10px;
            margin-bottom: 15px;
            width: 100%;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        button {
            background-color: #3498db;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2e86c1;
        }

        .back-button {
            background-color: #95a5a6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            text-align: center;
        }

        .back-button:hover {
            background-color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Cars</h2>
        <?php if (!empty($message)): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Action:</label>
            <select name="action" required>
                <option value="">Select an action</option>
                <option value="add">Add Car</option>
                <option value="update">Update Car</option>
                <option value="delete">Delete Car</option>
            </select>
            <br>

            <label>Car ID (for update/delete):</label>
            <input type="number" name="car_id">
            <br>

            <label>Car Model:</label>
            <input type="text" name="car_model">
            <br>

            <label>Car Brand:</label>
            <input type="text" name="car_brand">
            <br>

            <label>Car Availability (1 for available, 0 for unavailable):</label>
            <select name="car_availability">
                <option value="">Select availability</option>
                <option value="1">Available</option>
                <option value="0">Unavailable</option>
            </select>
            <br>

            <label>Price Per Day:</label>
            <input type="number" step="0.01" name="price_per_day">
            <br>

            <button type="submit">Submit</button>
        </form>

        <button class="tab" onclick="window.location.href='manager_dashboard.php'">Back to Dashboard</button>
    </div>
</body>
</html>
