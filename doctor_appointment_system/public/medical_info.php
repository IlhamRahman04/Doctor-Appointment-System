<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();
$medical_info = null;

$stmt_patient = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt_patient->bind_param("i", $user_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();
$patient_id = null;
if ($result_patient->num_rows > 0) {
    $patient_row = $result_patient->fetch_assoc();
    $patient_id = $patient_row['id'];

    $stmt_medical = $conn->prepare("SELECT * FROM medical_info WHERE patient_id = ?");
    $stmt_medical->bind_param("i", $patient_id);
    $stmt_medical->execute();
    $result_medical = $stmt_medical->get_result();
    if ($result_medical->num_rows > 0) {
        $medical_info = $result_medical->fetch_assoc();
    }
    $stmt_medical->close();
} else {
    $stmt_insert_patient = $conn->prepare("INSERT INTO patients (user_id, full_name) VALUES (?, ?)");
    $stmt_insert_patient->bind_param("is", $user_id, $_SESSION['username']);
    if ($stmt_insert_patient->execute()) {
        $patient_id = $conn->insert_id;
    } else {
        echo "Error creating patient record: " . $conn->error;
    }
    $stmt_insert_patient->close();
}
$stmt_patient->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_medical_info'])) {
    $blood_group = $_POST['blood_group'];
    $allergies = $_POST['allergies'];
    $past_illnesses = $_POST['past_illnesses'];
    $current_medications = $_POST['current_medications'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $previously_diagnosed_conditions = $_POST['previously_diagnosed_conditions'];

    if ($medical_info) {
        $stmt_update = $conn->prepare("UPDATE medical_info SET blood_group = ?, allergies = ?, past_illnesses = ?, current_medications = ?, height = ?, weight = ?, previously_diagnosed_conditions = ? WHERE patient_id = ?");
        $stmt_update->bind_param("ssssddsi", $blood_group, $allergies, $past_illnesses, $current_medications, $height, $weight, $previously_diagnosed_conditions, $patient_id);
        if ($stmt_update->execute()) {
            $success_message = "Medical information updated successfully!";
            $stmt_medical = $conn->prepare("SELECT * FROM medical_info WHERE patient_id = ?");
            $stmt_medical->bind_param("i", $patient_id);
            $stmt_medical->execute();
            $result_medical = $stmt_medical->get_result();
            $medical_info = $result_medical->fetch_assoc();
            $stmt_medical->close();
        } else {
            $error_message = "Error updating medical information: " . $conn->error;
        }
        $stmt_update->close();
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO medical_info (patient_id, blood_group, allergies, past_illnesses, current_medications, height, weight, previously_diagnosed_conditions) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("issssdss", $patient_id, $blood_group, $allergies, $past_illnesses, $current_medications, $height, $weight, $previously_diagnosed_conditions);
        if ($stmt_insert->execute()) {
            $success_message = "Medical information added successfully!";
            $stmt_medical = $conn->prepare("SELECT * FROM medical_info WHERE patient_id = ?");
            $stmt_medical->bind_param("i", $patient_id);
            $stmt_medical->execute();
            $result_medical = $stmt_medical->get_result();
            $medical_info = $result_medical->fetch_assoc();
            $stmt_medical->close();
        } else {
            $error_message = "Error adding medical information: " . $conn->error;
        }
        $stmt_insert->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Medical Information - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>My Medical Information</h2>
        <p><a href="dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo $success_message; ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="medical_info.php" method="POST">
            <div class="input-group">
                <label for="blood_group">Blood Group:</label>
                <input type="text" id="blood_group" name="blood_group" value="<?php echo htmlspecialchars($medical_info['blood_group'] ?? ''); ?>">
            </div>
            <div class="input-group">
                <label for="allergies">Allergies:</label>
                <textarea id="allergies" name="allergies"><?php echo htmlspecialchars($medical_info['allergies'] ?? ''); ?></textarea>
            </div>
            <div class="input-group">
                <label for="past_illnesses">Past Illnesses:</label>
                <textarea id="past_illnesses" name="past_illnesses"><?php echo htmlspecialchars($medical_info['past_illnesses'] ?? ''); ?></textarea>
            </div>
            <div class="input-group">
                <label for="current_medications">Current Medications:</label>
                <textarea id="current_medications" name="current_medications"><?php echo htmlspecialchars($medical_info['current_medications'] ?? ''); ?></textarea>
            </div>
            <div class="input-group">
                <label for="height">Height (cm):</label>
                <input type="number" step="0.01" id="height" name="height" value="<?php echo htmlspecialchars($medical_info['height'] ?? ''); ?>">
            </div>
            <div class="input-group">
                <label for="weight">Weight (kg):</label>
                <input type="number" step="0.01" id="weight" name="weight" value="<?php echo htmlspecialchars($medical_info['weight'] ?? ''); ?>">
            </div>
            <div class="input-group">
                <label for="previously_diagnosed_conditions">Previously Diagnosed Conditions:</label>
                <textarea id="previously_diagnosed_conditions" name="previously_diagnosed_conditions" rows="4"><?php echo htmlspecialchars($medical_info['previously_diagnosed_conditions'] ?? ''); ?></textarea>
            </div>
            <button type="submit" name="update_medical_info">Save Medical Information</button>
        </form>
    </div>
</body>
</html>
