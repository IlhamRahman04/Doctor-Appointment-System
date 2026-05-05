<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>This is your user dashboard. More features will be added here.</p>
        <nav>
            <ul>
                <li><a href="edit_profile.php">My Profile</a></li>
                <li><a href="view_appointments.php">View Appointments</a></li>
                <li><a href="create_appointment.php">Create Appointment</a></li>
                <li><a href="submit_complaint.php">Submit Complaint</a></li>
            </ul>
        </nav>
        <p><a href="logout.php">Logout</a></p>
    </div>
</body>
</html>
