<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$page_title = 'Admin Dashboard - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Welcome Admin, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>This is the admin dashboard. You can manage appointments and users here.</p>
        <nav>
            <ul>
                <li><a href="admin_view_appointments.php">View All Appointments</a></li>
                <li><a href="admin_manage_patients.php">Manage Patients</a></li>
                <li><a href="admin_manage_doctors.php">Manage Doctors</a></li>
                <li><a href="admin_manage_complaints.php">Manage Complaints</a></li>
            </ul>
        </nav>
        <p><a href="logout.php">Logout</a></p>
    </div>
<?php require_once 'includes/footer.php'; ?>
