<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();

$patient_info = null;
$error_message = '';
$success_message = '';

$stmt_patient = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt_patient->bind_param("i", $user_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();
$patient_id = null;
if ($result_patient->num_rows > 0) {
    $patient_row = $result_patient->fetch_assoc();
    $patient_id = $patient_row['id'];

    $stmt_fetch_patient = $conn->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt_fetch_patient->bind_param("i", $patient_id);
    $stmt_fetch_patient->execute();
    $result_fetch_patient = $stmt_fetch_patient->get_result();
    if ($result_fetch_patient->num_rows > 0) {
        $patient_info = $result_fetch_patient->fetch_assoc();
    }
    $stmt_fetch_patient->close();
} else {
    $error_message = "No patient record found for your account. Please contact support.";
}
$stmt_patient->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $date_of_birth = $_POST['date_of_birth'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    if (empty($full_name)) {
        $error_message = "Full name is required.";
    } else {
        $stmt_update = $conn->prepare("UPDATE patients SET full_name = ?, date_of_birth = ?, phone_number = ?, address = ? WHERE id = ?");
        $stmt_update->bind_param("ssssi", $full_name, $date_of_birth, $phone_number, $address, $patient_id);

        if ($stmt_update->execute()) {
            $success_message = "Profile updated successfully!";
            $stmt_fetch_patient = $conn->prepare("SELECT * FROM patients WHERE id = ?");
            $stmt_fetch_patient->bind_param("i", $patient_id);
            $stmt_fetch_patient->execute();
            $result_fetch_patient = $stmt_fetch_patient->get_result();
            $patient_info = $result_fetch_patient->fetch_assoc();
            $stmt_fetch_patient->close();
        } else {
            $error_message = "Error updating profile: " . $conn->error;
        }
        $stmt_update->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Edit Your Profile</h2>
        <p><a href="dashboard.php">&laquo; Back to Dashboard</a></p>
        <p><a href="medical_info.php">Manage My Medical Information</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if ($patient_info): ?>
            <form action="edit_profile.php" method="POST">
                <div class="input-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($patient_info['full_name'] ?? ''); ?>" required>
                </div>
                <div class="input-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo htmlspecialchars($patient_info['date_of_birth'] ?? ''); ?>">
                </div>
                <div class="input-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="text" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($patient_info['phone_number'] ?? ''); ?>">
                </div>
                <div class="input-group">
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" rows="4"><?php echo htmlspecialchars($patient_info['address'] ?? ''); ?></textarea>
                </div>
                <button type="submit" name="update_profile">Update Profile</button>
            </form>
        <?php else: ?>
            <p>Unable to load profile information.</p>
        <?php endif; ?>
    </div>
</body>
</html>
