<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['approve']) || isset($_POST['decline']))) {
    $appointment_id = $_POST['appointment_id'];
    $new_status = isset($_POST['approve']) ? 'approved' : 'declined';

    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $appointment_id);

    if ($stmt->execute()) {
        $success_message = "Appointment status updated to '" . $new_status . "' successfully.";
    } else {
        $error_message = "Error updating appointment status: " . $conn->error;
    }
    $stmt->close();
}

$appointments = [];

$sql_appointments = "
    SELECT 
        a.id, 
        a.appointment_date, 
        a.appointment_time, 
        a.reason, 
        a.status, 
        p.full_name as patient_name, 
        d.full_name as doctor_name
    FROM 
        appointments a
    JOIN 
        patients p ON a.patient_id = p.id
    JOIN 
        doctors d ON a.doctor_id = d.id
    ORDER BY 
        a.appointment_date DESC, a.appointment_time DESC
";
$result_appointments = $conn->query($sql_appointments);

if ($result_appointments->num_rows > 0) {
    while ($row = $result_appointments->fetch_assoc()) {
        $appointments[] = $row;
    }
}

$conn->close();
$page_title = 'Manage All Appointments - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Manage All Appointments</h2>
        <p><a href="admin_dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if (empty($appointments)): ?>
            <p>No appointments to display.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appointment['id']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                            <td class="action-buttons">
                                <?php if ($appointment['status'] == 'pending'): ?>
                                    <form action="admin_view_appointments.php" method="POST" style="display: inline-block;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                        <button type="submit" name="approve" class="approve-button">Approve</button>
                                    </form>
                                    <form action="admin_view_appointments.php" method="POST" style="display: inline-block;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                        <button type="submit" name="decline" class="decline-button">Decline</button>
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
<?php require_once 'includes/footer.php'; ?>
