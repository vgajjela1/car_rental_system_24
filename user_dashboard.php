<?php
// Start session to access user information
session_start();

// Check if user is logged in (session variable exists)
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

// Access user information from the session
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
            max-width: 500px;
            margin-bottom: 30px;
        }

        h2 {
            color: #2C3E50;
            margin-bottom: 20px;
            font-size: 28px;
        }

        p {
            font-size: 16px;
            color: #34495E;
            margin-bottom: 30px;
        }

        .tabs {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .tab {
            padding: 15px 30px;
            background-color: #3498DB;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            flex: 1 1 calc(50% - 20px); /* Make buttons responsive */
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
        <h2>User Dashboard</h2>
        <p>Welcome to the User Dashboard of the Car Rental System.</p>
    </div>
    
    <div class="tabs">
        <button class="tab" onclick="window.location.href='browse_cars.php'">Browse Available Cars</button>
        <button class="tab" onclick="window.location.href='rent_car.php'">Rent Cars</button>
        <button class="tab" onclick="window.location.href='view_rental_history.php?user_id=<?php echo $user_id; ?>'">View Rental History</button>
        <button class="tab" onclick="window.location.href='return_car.php'">Return Cars</button>
        <button class="tab" onclick="window.location.href='logout.php'">Logout</button>
    </div>
</body>
</html>
