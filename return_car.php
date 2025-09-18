<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Car</title>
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

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        label {
            font-size: 16px;
            color: #34495E;
        }

        input[type="number"] {
            width: 100%;
            max-width: 300px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #BDC3C7;
            border-radius: 6px;
            background-color: #F8F9F9;
        }

        button {
            padding: 12px 30px;
            background-color: #3498DB;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2E86C1;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #27AE60; /* Default success color */
        }

        .message.error {
            color: #E74C3C; /* Red for error */
        }

        .back-button {
            margin-top: 20px;
            text-align: center;
        }

        .back-button button {
            width: 100%;
            max-width: 200px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Return a Car</h2>
        <form method="post">
            <label for="rental_id">Rental ID:</label>
            <input type="number" name="rental_id" id="rental_id" required>
            <button type="submit">Return Car</button>
        </form>
        <?php if (isset($message)): ?>
            <p class="message <?php echo strpos($message, 'Error') === 0 ? 'error' : ''; ?>">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <div class="back-button">
            <button onclick="window.location.href='user_dashboard.php'">Back to Dashboard</button>
        </div>
    </div>
</body>
</html>
