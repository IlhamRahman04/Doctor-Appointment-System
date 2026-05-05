<?php
session_start();
require_once 'includes/db_connect.php';                              // Singleton
require_once 'includes/patterns/BookingStrategy.php';                // Strategy
require_once 'includes/patterns/AppointmentDecorators.php';          // Decorator
require_once 'includes/patterns/AppointmentObserver.php';            // Observer (+ Adapter via EmailObserver)

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn    = getDbConnection();   // SINGLETON

$patient_id    = null;
$patient_email = null;
$stmt_patient  = $conn->prepare(
    "SELECT p.id, u.email FROM patients p JOIN users u ON u.id = p.user_id WHERE p.user_id = ?"
);
$stmt_patient->bind_param("i", $user_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();
if ($result_patient->num_rows > 0) {
    $row           = $result_patient->fetch_assoc();
    $patient_id    = $row['id'];
    $patient_email = $row['email'];
} else {
    echo "<p style=\"color: red;\">No patient record found for your account. Please contact support.</p>";
    exit();
}
$stmt_patient->close();

$doctors        = [];
$result_doctors = $conn->query("SELECT id, full_name, specialization FROM doctors");
if ($result_doctors && $result_doctors->num_rows > 0) {
    while ($row = $result_doctors->fetch_assoc()) {
        $doctors[] = $row;
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['schedule_appointment'])) {
    $doctor_id        = $_POST['doctor'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $reason_input     = $_POST['reason'];
    $booking_type     = isset($_POST['booking_type']) ? $_POST['booking_type'] : 'normal';
    $addons           = isset($_POST['addons']) ? $_POST['addons'] : [];

    if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time) || empty($reason_input)) {
        $error_message = "All fields are required.";
    } else {
        // STRATEGY
        $strategy = BookingStrategyFactory::fromString($booking_type);

        // DECORATOR
        $item = new BasicAppointment();
        if (in_array('sms', $addons))     { $item = new SMSReminder($item); }
        if (in_array('followup', $addons)){ $item = new FollowUpVisit($item); }
        if (in_array('lab', $addons))     { $item = new LabTests($item); }

        $totalCost   = $item->getCost();
        $description = $item->getDescription();

        //strategy + decorator
        $finalReason = $strategy->getPriorityTag()
                     . " [" . $description . "]"
                     . " | Cost: " . $totalCost . " BDT"
                     . " | Reason: " . $reason_input;

        $stmt_insert = $conn->prepare(
            "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt_insert->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $finalReason);

        if ($stmt_insert->execute()) {
            // OBSERVER
            $subject = new AppointmentSubject();
            $subject->attach(new EmailObserver($patient_email ?: 'patient@example.com'));
            $subject->attach(new SMSObserver());
            $subject->attach(new AdminLogObserver());

            $eventDetails = "Appointment for patient #$patient_id with doctor #$doctor_id on "
                          . "$appointment_date $appointment_time | $finalReason";
            $subject->bookingCompleted($eventDetails);

            $success_message = "Appointment scheduled (" . $strategy->getLabel() . ").<br>"
                             . "Package: " . htmlspecialchars($description) . "<br>"
                             . "Total cost: " . $totalCost . " BDT<br>"
                             . "Notifications sent (see <code>notifications.log</code>).";
            $_POST = [];
        } else {
            $error_message = "Error scheduling appointment: " . $conn->error;
        }
        $stmt_insert->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Appointment - Doctor Appointment System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Create New Appointment</h2>
        <p><a href="dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo $success_message; ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <form action="create_appointment.php" method="POST">
            <div class="input-group">
                <label for="doctor">Select Doctor:</label>
                <select id="doctor" name="doctor" required>
                    <option value="">-- Select a Doctor --</option>
                    <?php foreach ($doctors as $doctor): ?>
                        <option value="<?php echo htmlspecialchars($doctor['id']); ?>">
                            <?php echo htmlspecialchars($doctor['full_name']) . " (" . htmlspecialchars($doctor['specialization']) . ")"; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="input-group">
                <label for="appointment_date">Appointment Date:</label>
                <input type="date" id="appointment_date" name="appointment_date" required>
            </div>
            <div class="input-group">
                <label for="appointment_time">Appointment Time:</label>
                <input type="time" id="appointment_time" name="appointment_time" required>
            </div>

            <!-- STRATEGY pattern -->
            <div class="input-group">
                <label for="booking_type">Booking Type:</label>
                <select id="booking_type" name="booking_type">
                    <option value="normal">Normal queue (regular slot)</option>
                    <option value="emergency">Emergency (priority)</option>
                    <option value="senior">Senior citizen priority</option>
                </select>
            </div>

            <!-- DECORATOR pattern-->
            <div class="input-group">
                <label>Add-on Services:</label>
                <label><input type="checkbox" name="addons[]" value="sms"> SMS reminder (+50 BDT)</label><br>
                <label><input type="checkbox" name="addons[]" value="followup"> Follow-up visit (+200 BDT)</label><br>
                <label><input type="checkbox" name="addons[]" value="lab"> Lab tests (+800 BDT)</label>
            </div>

            <div class="input-group">
                <label for="reason">Reason for Appointment:</label>
                <textarea id="reason" name="reason" rows="4" required></textarea>
            </div>
            <button type="submit" name="schedule_appointment">Schedule Appointment</button>
        </form>
    </div>
</body>
</html>
