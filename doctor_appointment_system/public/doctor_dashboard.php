<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDbConnection();

$doctor_id = null;
$stmt_doctor = $conn->prepare("SELECT id FROM doctors WHERE user_id = ?");
$stmt_doctor->bind_param("i", $user_id);
$stmt_doctor->execute();
$result_doctor = $stmt_doctor->get_result();
if ($result_doctor->num_rows > 0) {
    $doctor_row = $result_doctor->fetch_assoc();
    $doctor_id = $doctor_row['id'];
} else {
    echo "<p style=\"color: red;\">No doctor record found for your account. Please contact support.</p>";
    $conn->close();
    exit();
}
$stmt_doctor->close();

$appointments = [];

$sql_appointments = "
    SELECT 
        a.id, 
        a.appointment_date, 
        a.appointment_time, 
        a.reason, 
        a.status, 
        p.full_name as patient_name,
        p.id as patient_id
    FROM 
        appointments a
    JOIN 
        patients p ON a.patient_id = p.id
    WHERE 
        a.doctor_id = ?
    ORDER BY 
        a.appointment_date ASC, a.appointment_time ASC
";
$stmt_appointments = $conn->prepare($sql_appointments);
$stmt_appointments->bind_param("i", $doctor_id);
$stmt_appointments->execute();
$result_appointments = $stmt_appointments->get_result();

if ($result_appointments->num_rows > 0) {
    while ($row = $result_appointments->fetch_assoc()) {
        $appointments[] = $row;
    }
}
$stmt_appointments->close();

$conn->close();
$page_title = 'Doctor Dashboard - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Welcome Doctor, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>This is your dashboard. Here are your upcoming appointments:</p>
        <p><a href="logout.php">Logout</a></p>

        <?php if (empty($appointments)): ?>
            <p>You have no appointments scheduled.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient Name</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Medical Info</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                            <td>
                                <a href="doctor_view_patient_medical_info.php?patient_id=<?php echo $appointment['patient_id']; ?>" class="edit-button" style="background-color: #17a2b8;">View Medical Info</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php require_once 'includes/footer.php'; ?>
