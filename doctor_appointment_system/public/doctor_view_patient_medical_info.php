<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();

$patient_medical_info = null;
$patient_personal_info = null;
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
$message = '';

if ($patient_id > 0) {
    $doctor_id = null;
    $stmt_get_doctor_id = $conn->prepare("SELECT id FROM doctors WHERE user_id = ?");
    $stmt_get_doctor_id->bind_param("i", $user_id);
    $stmt_get_doctor_id->execute();
    $result_doctor_id = $stmt_get_doctor_id->get_result();
    if ($result_doctor_id->num_rows > 0) {
        $doctor_row = $result_doctor_id->fetch_assoc();
        $doctor_id = $doctor_row['id'];
    }
    $stmt_get_doctor_id->close();

    if ($doctor_id) {
        $stmt_verify_appointment = $conn->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND patient_id = ? LIMIT 1");
        $stmt_verify_appointment->bind_param("ii", $doctor_id, $patient_id);
        $stmt_verify_appointment->execute();
        $result_verify_appointment = $stmt_verify_appointment->get_result();

        if ($result_verify_appointment->num_rows == 0) {
            $message = "Unauthorized access: This patient does not have an appointment with you.";
            $patient_id = 0;
        }
        $stmt_verify_appointment->close();
    } else {
        $message = "Doctor profile not found.";
        $patient_id = 0;
    }
}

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
} else if (!isset($_GET['patient_id'])) {
    $message = "Invalid patient ID.";
}

$conn->close();

$page_title = 'Patient Medical Info - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Patient Medical Information</h2>
        <p><a href="doctor_dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($message) && $message): ?>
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
<?php require_once 'includes/footer.php'; ?>
