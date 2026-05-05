<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to e-Doctor Appointment</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #e0f2f7;
        }
        .welcome-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .welcome-container h1 {
            color: #263238;
            margin-bottom: 20px;
            font-size: 2.5em;
        }
        .welcome-container p {
            color: #546e7a;
            font-size: 1.1em;
            margin-bottom: 30px;
        }
        .welcome-links a {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.1em;
            margin: 0 10px;
            transition: background-color 0.3s ease;
        }
        .welcome-links a:hover {
            background-color: #0056b3;
        }
        .welcome-links a.register-link {
            background-color: #28a745;
        }
        .welcome-links a.register-link:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1>Welcome to e-Doctor Appointment</h1>
        <p>Your convenient online platform for managing doctor appointments, medical information, and complaints.</p>
        <div class="welcome-links">
            <a href="login.php">Login</a>
            <a href="register.php" class="register-link">Register</a>
        </div>
    </div>
</body>
</html>
