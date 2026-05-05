<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getDbConnection();
$doctors = [];
$edit_doctor = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_doctor']) || isset($_POST['edit_doctor_submit'])) {
        $full_name = $_POST['full_name'];
        $specialization = $_POST['specialization'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];

        if (empty($full_name) || empty($specialization) || empty($phone_number) || empty($email)) {
            $error_message = "All fields are required.";
        } else {
            if (isset($_POST['add_doctor'])) {
                $username = strtolower(str_replace(' ', '', $full_name)) . rand(100, 999);
                $password_plain = 'doctorpass';
                $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
                $role = 'doctor';

                $stmt_user = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt_user->bind_param("sss", $username, $password_hashed, $role);

                if ($stmt_user->execute()) {
                    $user_id = $conn->insert_id;
                    $stmt_user->close();

                    $stmt_doctor = $conn->prepare("INSERT INTO doctors (user_id, full_name, specialization, phone_number, email) VALUES (?, ?, ?, ?, ?)");
                    $stmt_doctor->bind_param("issss", $user_id, $full_name, $specialization, $phone_number, $email);
                    if ($stmt_doctor->execute()) {
                        $success_message = "Doctor added successfully!";
                    } else {
                        $error_message = "Error adding doctor: " . $conn->error;
                        $conn->query("DELETE FROM users WHERE id = " . $user_id);
                    }
                    $stmt_doctor->close();
                } else {
                    $error_message = "Error creating user for doctor: " . $conn->error;
                }
            } else if (isset($_POST['edit_doctor_submit'])) {
                $doctor_id = $_POST['doctor_id'];
                $stmt_update = $conn->prepare("UPDATE doctors SET full_name = ?, specialization = ?, phone_number = ?, email = ? WHERE id = ?");
                $stmt_update->bind_param("ssssi", $full_name, $specialization, $phone_number, $email, $doctor_id);
                if ($stmt_update->execute()) {
                    $success_message = "Doctor updated successfully!";
                } else {
                    $error_message = "Error updating doctor: " . $conn->error;
                }
                $stmt_update->close();
            }
        }
    }

    if (isset($_POST['delete_doctor'])) {
        $doctor_id = $_POST['doctor_id'];

        $stmt_get_user_id = $conn->prepare("SELECT user_id FROM doctors WHERE id = ?");
        $stmt_get_user_id->bind_param("i", $doctor_id);
        $stmt_get_user_id->execute();
        $result_user_id = $stmt_get_user_id->get_result();
        $user_id_to_delete = null;
        if ($result_user_id->num_rows > 0) {
            $user_row = $result_user_id->fetch_assoc();
            $user_id_to_delete = $user_row['user_id'];
        }
        $stmt_get_user_id->close();

        $stmt_delete_doctor = $conn->prepare("DELETE FROM doctors WHERE id = ?");
        $stmt_delete_doctor->bind_param("i", $doctor_id);
        if ($stmt_delete_doctor->execute()) {
            $success_message = "Doctor deleted successfully!";
            if ($user_id_to_delete) {
                $stmt_delete_user = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt_delete_user->bind_param("i", $user_id_to_delete);
                $stmt_delete_user->execute();
                $stmt_delete_user->close();
            }
        } else {
            $error_message = "Error deleting doctor: " . $conn->error;
        }
        $stmt_delete_doctor->close();
    }
}

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt_edit = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt_edit->bind_param("i", $edit_id);
    $stmt_edit->execute();
    $result_edit = $stmt_edit->get_result();
    if ($result_edit->num_rows == 1) {
        $edit_doctor = $result_edit->fetch_assoc();
    }
    $stmt_edit->close();
}

$sql_doctors = "SELECT d.*, u.username FROM doctors d JOIN users u ON d.user_id = u.id ORDER BY d.full_name ASC";
$result_doctors = $conn->query($sql_doctors);

if ($result_doctors->num_rows > 0) {
    while ($row = $result_doctors->fetch_assoc()) {
        $doctors[] = $row;
    }
}

$conn->close();

$page_title = 'Manage Doctors - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Manage Doctors</h2>
        <p><a href="admin_dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <div class="form-section">
            <h3><?php echo $edit_doctor ? 'Edit Doctor' : 'Add New Doctor'; ?></h3>
            <form action="admin_manage_doctors.php" method="POST">
                <?php if ($edit_doctor): ?>
                    <input type="hidden" name="doctor_id" value="<?php echo htmlspecialchars($edit_doctor['id']); ?>">
                <?php endif; ?>
                <div class="input-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($edit_doctor['full_name'] ?? ''); ?>" required>
                </div>
                <div class="input-group">
                    <label for="specialization">Specialization:</label>
                    <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($edit_doctor['specialization'] ?? ''); ?>" required>
                </div>
                <div class="input-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="text" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($edit_doctor['phone_number'] ?? ''); ?>" required>
                </div>
                <div class="input-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($edit_doctor['email'] ?? ''); ?>" required>
                </div>
                <button type="submit" name="<?php echo $edit_doctor ? 'edit_doctor_submit' : 'add_doctor'; ?>">
                    <?php echo $edit_doctor ? 'Update Doctor' : 'Add Doctor'; ?>
                </button>
                <?php if ($edit_doctor): ?>
                    <a href="admin_manage_doctors.php" class="cancel-button" style="background-color: #6c757d;">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <h3>Existing Doctors</h3>
        <?php if (empty($doctors)): ?>
            <p>No doctors to display.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Specialization</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $doctor): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($doctor['id']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['username']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['phone_number']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['email']); ?></td>
                            <td class="action-buttons">
                                <a href="admin_manage_doctors.php?edit_id=<?php echo $doctor['id']; ?>" class="edit-button">Edit</a>
                                <form action="admin_manage_doctors.php" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this doctor? This will also delete their associated user account and any appointments!');">
                                    <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                                    <button type="submit" name="delete_doctor" class="delete-button">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php require_once 'includes/footer.php'; ?>
