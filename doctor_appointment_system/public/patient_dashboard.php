<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();

$patient_id = null;
$stmt_patient = $conn->prepare("SELECT id, full_name FROM patients WHERE user_id = ?");
$stmt_patient->bind_param("i", $user_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();
if ($result_patient->num_rows > 0) {
    $patient_row = $result_patient->fetch_assoc();
    $patient_id = $patient_row['id'];
    $patient_name = $patient_row['full_name'];
} else {
    echo "<p style=\"color: red;\">No patient record found for your account. Please contact support.</p>";
    $stmt_patient->close();
    $conn->close();
    exit();
}
$stmt_patient->close();

$appointments = [];

$sql_appointments = "
    SELECT 
        a.id,
        a.appointment_date,
        a.appointment_time,
        a.reason,
        a.status,
        d.full_name AS doctor_name
    FROM
        appointments a
    JOIN
        doctors d ON a.doctor_id = d.id
    WHERE
        a.patient_id = ?
    ORDER BY
        a.appointment_date ASC, a.appointment_time ASC
";
$stmt_appointments = $conn->prepare($sql_appointments);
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

$page_title = 'Patient Dashboard - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo htmlspecialchars($patient_name); ?>!</h2>
        <p>This is your dashboard. Here are your appointments:</p>
        <p><a href="logout.php">Logout</a></p>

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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php require_once 'includes/footer.php'; ?>

