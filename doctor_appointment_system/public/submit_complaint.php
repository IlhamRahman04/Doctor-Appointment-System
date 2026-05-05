<?php
session_start();
require_once 'includes/db_connect.php';

// Check if the user is logged in and is a regular user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();

// Handle complaint submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_complaint'])) {
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Basic validation
    if (empty($subject) || empty($message)) {
        $error_message = "Subject and message are required.";
    } else {
        // Insert new complaint
        $stmt_insert_complaint = $conn->prepare("INSERT INTO complaints (user_id, subject, message) VALUES (?, ?, ?)");
        $stmt_insert_complaint->bind_param("iss", $user_id, $subject, $message);

        if ($stmt_insert_complaint->execute()) {
            $success_message = "Complaint submitted successfully!";
            // Clear form fields after successful submission (optional)
            $_POST = array();
        } else {
            $error_message = "Error submitting complaint: " . $conn->error;
        }
        $stmt_insert_complaint->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Submit a Complaint</h2>
        <p><a href="dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <form action="submit_complaint.php" method="POST">
            <div class="input-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
            </div>
            <div class="input-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>
            <button type="submit" name="submit_complaint">Submit Complaint</button>
        </form>
    </div>
</body>
</html>
