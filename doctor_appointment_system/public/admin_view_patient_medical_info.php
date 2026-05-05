<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getDbConnection();
$patient_medical_info = null;
$patient_personal_info = null;
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

if ($patient_id > 0) {
    $stmt_patient_personal = $conn->prepare("SELECT full_name, date_of_birth, phone_number, address FROM patients WHERE id = ?");
    $stmt_patient_personal->bind_param("i", $patient_id);
    $stmt_patient_personal->execute();
    $result_personal = $stmt_patient_personal->get_result();
    if ($result_personal->num_rows > 0) {
        $patient_personal_info = $result_personal->fetch_assoc();
    }
    $stmt_patient_personal->close();

    $stmt_medical = $conn->prepare("SELECT * FROM medical_info WHERE patient_id = ?");
    $stmt_medical->bind_param("i", $patient_id);
    $stmt_medical->execute();
    $result_medical = $stmt_medical->get_result();
    if ($result_medical->num_rows > 0) {
        $patient_medical_info = $result_medical->fetch_assoc();
    } else {
        $message = "No medical information available for this patient.";
    }
    $stmt_medical->close();
} else {
    $message = "Invalid patient ID.";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Medical Info - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .info-group {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: left;
            border: 1px solid #eceff1;
        }
        .info-group h3 {
            margin-top: 0;
            color: #263238;
            border-bottom: 1px solid #cfd8dc;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .info-item p {
            margin: 5px 0;
            color: #546e7a;
        }
        .info-item span {
            font-weight: bold;
            color: #37474f;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Patient Medical Information</h2>
        <p><a href="admin_manage_patients.php">&laquo; Back to Manage Patients</a></p>

        <?php if (isset($message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
        <?php else: ?>
            <?php if ($patient_personal_info): ?>
                <div class="info-group">
                    <h3>Personal Details: <?php echo htmlspecialchars($patient_personal_info['full_name']); ?></h3>
                    <p><span>Date of Birth:</span> <?php echo htmlspecialchars($patient_personal_info['date_of_birth'] ?? 'N/A'); ?></p>
                    <p><span>Phone Number:</span> <?php echo htmlspecialchars($patient_personal_info['phone_number'] ?? 'N/A'); ?></p>
                    <p><span>Address:</span> <?php echo htmlspecialchars($patient_personal_info['address'] ?? 'N/A'); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($patient_medical_info): ?>
                <div class="info-group">
                    <h3>Medical Information</h3>
                    <p><span>Blood Group:</span> <?php echo htmlspecialchars($patient_medical_info['blood_group'] ?? 'N/A'); ?></p>
                    <p><span>Height:</span> <?php echo htmlspecialchars($patient_medical_info['height'] ?? 'N/A'); ?> cm</p>
                    <p><span>Weight:</span> <?php echo htmlspecialchars($patient_medical_info['weight'] ?? 'N/A'); ?> kg</p>
                    <p><span>Previously Diagnosed Conditions:</span> <?php echo nl2br(htmlspecialchars($patient_medical_info['previously_diagnosed_conditions'] ?? 'N/A')); ?></p>
                    <p><span>Allergies:</span> <?php echo nl2br(htmlspecialchars($patient_medical_info['allergies'] ?? 'N/A')); ?></p>
                    <p><span>Past Illnesses:</span> <?php echo nl2br(htmlspecialchars($patient_medical_info['past_illnesses'] ?? 'N/A')); ?></p>
                    <p><span>Current Medications:</span> <?php echo nl2br(htmlspecialchars($patient_medical_info['current_medications'] ?? 'N/A')); ?></p>
                </div>
            <?php else: ?>
                <p>No medical information available for this patient.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
