<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = getDbConnection();

$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'full_name';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'ASC';
$search_username = isset($_GET['search_username']) ? $_GET['search_username'] : '';

$allowed_sort_columns = ['full_name', 'date_of_birth', 'phone_number', 'address', 'created_at', 'username'];
if (!in_array($sort_by, $allowed_sort_columns)) {
    $sort_by = 'full_name';
}

if (!in_array(strtoupper($sort_order), ['ASC', 'DESC'])) {
    $sort_order = 'ASC';
}

$patients = [];

$sql_patients = "
    SELECT 
        p.id, 
        p.full_name, 
        p.date_of_birth, 
        p.phone_number, 
        p.address, 
        p.created_at,
        u.username
    FROM 
        patients p
    JOIN 
        users u ON p.user_id = u.id
";

$where_clauses = [];
$bind_params = '';
$bind_values = [];

if (!empty($search_username)) {
    $where_clauses[] = "u.username LIKE ?";
    $bind_params .= 's';
    $bind_values[] = '%' . $search_username . '%';
}

if (!empty($where_clauses)) {
    $sql_patients .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql_patients .= " ORDER BY ". $sort_by . " " . $sort_order;

$stmt_patients = $conn->prepare($sql_patients);

if (!empty($bind_values)) {
    $stmt_patients->bind_param($bind_params, ...$bind_values);
}

$stmt_patients->execute();
$result_patients = $stmt_patients->get_result();

if ($result_patients->num_rows > 0) {
    while ($row = $result_patients->fetch_assoc()) {
        $patients[] = $row;
    }
}

$stmt_patients->close();
$conn->close();

$page_title = 'Manage Patients - Doctor Appointment System';
require_once 'includes/header.php';
?>
    <div class="dashboard-container">
        <h2>Manage Patients</h2>
        <p><a href="admin_dashboard.php">&laquo; Back to Dashboard</a></p>

        <div class="search-form">
            <form action="admin_manage_patients.php" method="GET">
                <input type="text" name="search_username" placeholder="Search by Username..." value="<?php echo htmlspecialchars($search_username); ?>">
                <button type="submit">Search</button>
                <?php if (!empty($search_username)): ?>
                    <a href="admin_manage_patients.php" style="margin-left: 10px; text-decoration: none; color: #dc3545;">Clear Search</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($patients)): ?>
            <p>No patients to display.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th><a href="?sort_by=full_name&sort_order=<?php echo ($sort_by == 'full_name' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; echo !empty($search_username) ? '&search_username=' . urlencode($search_username) : ''; ?>">Full Name</a></th>
                        <th><a href="?sort_by=username&sort_order=<?php echo ($sort_by == 'username' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; echo !empty($search_username) ? '&search_username=' . urlencode($search_username) : ''; ?>">Username</a></th>
                        <th><a href="?sort_by=date_of_birth&sort_order=<?php echo ($sort_by == 'date_of_birth' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; echo !empty($search_username) ? '&search_username=' . urlencode($search_username) : ''; ?>">Date of Birth</a></th>
                        <th><a href="?sort_by=phone_number&sort_order=<?php echo ($sort_by == 'phone_number' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; echo !empty($search_username) ? '&search_username=' . urlencode($search_username) : ''; ?>">Phone Number</a></th>
                        <th><a href="?sort_by=address&sort_order=<?php echo ($sort_by == 'address' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; echo !empty($search_username) ? '&search_username=' . urlencode($search_username) : ''; ?>">Address</a></th>
                        <th><a href="?sort_by=created_at&sort_order=<?php echo ($sort_by == 'created_at' && $sort_order == 'ASC') ? 'DESC' : 'ASC'; echo !empty($search_username) ? '&search_username=' . urlencode($search_username) : ''; ?>">Registered At</a></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($patient['username']); ?></td>
                            <td><?php echo htmlspecialchars($patient['date_of_birth'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($patient['phone_number'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($patient['address'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($patient['created_at']); ?></td>
                            <td>
                                <a href="admin_view_patient_medical_info.php?patient_id=<?php echo $patient['id']; ?>" class="edit-button" style="background-color: #17a2b8;">View Medical Info</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php require_once 'includes/footer.php'; ?>
