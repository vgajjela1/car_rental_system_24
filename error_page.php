<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
			
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #D1F2EB;
        }
        .confirmation-container {
            text-align: center;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            color: #E74C3C  ; 
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <?php
        echo "<h1>Invalid username or password.<h1>";
        ?>
    </div>
</body>
</html>
