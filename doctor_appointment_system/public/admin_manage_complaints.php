<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $complaint_id = $_POST['complaint_id'];
    $new_status = $_POST['new_status'];

    $allowed_statuses = ['open', 'resolved', 'closed'];
    if (!in_array($new_status, $allowed_statuses)) {
        $error_message = "Invalid status provided.";
    } else {
        $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $complaint_id);

        if ($stmt->execute()) {
            $success_message = "Complaint status updated successfully.";
        } else {
            $error_message = "Error updating complaint status: " . $conn->error;
        }
        $stmt->close();
    }
}

$complaints = [];

$sql_complaints = "
    SELECT 
        c.id, 
        c.subject, 
        c.message, 
        c.status, 
        c.created_at,
        u.username
    FROM 
        complaints c
    JOIN 
        users u ON c.user_id = u.id
    ORDER BY 
        c.created_at DESC
";
$result_complaints = $conn->query($sql_complaints);

if ($result_complaints->num_rows > 0) {
    while ($row = $result_complaints->fetch_assoc()) {
        $complaints[] = $row;
    }
}

$conn->close();

$page_title = 'Manage Complaints - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Manage Complaints</h2>
        <p><a href="admin_dashboard.php">&laquo; Back to Dashboard</a></p>

        <?php if (isset($success_message)): ?>
            <p style="color: green;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <?php if (empty($complaints)): ?>
            <p>No complaints to display.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Submitted By</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['username']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['subject']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($complaint['message'])); ?></td>
                            <td><?php echo htmlspecialchars($complaint['status']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['created_at']); ?></td>
                            <td>
                                <form action="admin_manage_complaints.php" method="POST" class="status-form">
                                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                    <select name="new_status">
                                        <option value="open" <?php echo ($complaint['status'] == 'open') ? 'selected' : ''; ?>>Open</option>
                                        <option value="resolved" <?php echo ($complaint['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
                                        <option value="closed" <?php echo ($complaint['status'] == 'closed') ? 'selected' : ''; ?>>Closed</option>
                                    </select>
                                    <button type="submit" name="update_status">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php require_once 'includes/footer.php'; ?>
