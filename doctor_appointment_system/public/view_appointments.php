<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();

$patient_id = null;
$stmt_patient = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt_patient->bind_param("i", $user_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();
if ($result_patient->num_rows > 0) {
    $patient_row = $result_patient->fetch_assoc();
    $patient_id = $patient_row['id'];
} else {
    echo "<p style=\"color: red;\">No patient record found for your account. Please contact support.</p>";
    $conn->close();
    exit();
}
$stmt_patient->close();

$appointments = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_appointment'])) {
    $appointment_id_to_cancel = $_POST['appointment_id'];

    $stmt_verify = $conn->prepare("SELECT patient_id FROM appointments WHERE id = ?");
    $stmt_verify->bind_param("i", $appointment_id_to_cancel);
    $stmt_verify->execute();
    $result_verify = $stmt_verify->get_result();
    if ($result_verify->num_rows > 0) {
        $row_verify = $result_verify->fetch_assoc();
        if ($row_verify['patient_id'] == $patient_id) {
            $stmt_cancel = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
            $stmt_cancel->bind_param("i", $appointment_id_to_cancel);
            if ($stmt_cancel->execute()) {
                $success_message = "Appointment cancelled successfully.";
            } else {
                $error_message = "Error cancelling appointment: " . $conn->error;
            }
            $stmt_cancel->close();
        } else {
            $error_message = "Unauthorized attempt to cancel appointment.";
        }
    } else {
        $error_message = "Appointment not found.";
    }
    $stmt_verify->close();
}

$stmt_appointments = $conn->prepare("SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, d.full_name as doctor_name FROM appointments a JOIN doctors d ON a.doctor_id = d.id WHERE a.patient_id = ? ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$stmt_appointments->bind_param("i", $patient_id);
$stmt_appointments->execute();
$result_appointments = $stmt_appointments->get_result();

if ($result_appointments->num_rows > 0) {
    while ($row = $result_appointments->fetch_assoc()) {
        $appointments[] = $row;
    }
}
$stmt_appointments->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>My Appointments</h2>
        <p><a href="dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if (empty($appointments)): ?>
            <p>You have no appointments scheduled.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                            <td>
                                <?php if ($appointment['status'] == 'pending' || $appointment['status'] == 'approved'): ?>
                                    <form action="view_appointments.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                        <button type="submit" name="cancel_appointment" class="cancel-button">Cancel</button>
                                    </form>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
